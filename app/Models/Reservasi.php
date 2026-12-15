<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasi';

    /**
     * Status pembayaran yang dianggap masih "menahan" slot lapangan.
     * Failed/Expired otomatis melepas slot, sekaligus jadi pengganti "Dibatalkan".
     */
    private const STATUS_PEMBAYARAN_AKTIF = ['Pending', 'Paid'];

    /**
     * status_bermain SENGAJA tidak dimasukkan ke fillable. Nilainya murni hasil
     * hitungan waktu server lewat syncStatusBermain(), bukan input form admin —
     * kalau bisa di-mass-assign, ada risiko datanya nyimpang dari kenyataan.
     */
    protected $fillable = [
        'kode_reservasi',
        'pelanggan_id',
        'lapangan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'status_kehadiran',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_harga' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

     public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Kunci CSS/snake_case buat status_bermain, dipakai buat class badge di Blade
     * (kolom aslinya nyimpen label manusiawi: "Sedang Berlangsung", dst).
     */
    public function getStatusBermainKeyAttribute(): string
    {
        return match ($this->status_bermain) {
            'Sedang Berlangsung' => 'berlangsung',
            'Selesai' => 'selesai',
            default => 'belum_dimulai',
        };
    }

    /**
     * Cek apakah lapangan sudah dipakai pada tanggal & jam yang sama.
     * Dianggap bentrok kalau ada reservasi lain di jam yang sama DAN
     * pembayarannya masih aktif (Pending/Paid). Reservasi dengan pembayaran
     * Failed/Expired tidak dianggap menahan slot.
     *
     * @param  int  $lapanganId
     * @param  string  $tanggal      format Y-m-d
     * @param  string  $jamMulai     format H:i atau H:i:s
     * @param  string  $jamSelesai   format H:i atau H:i:s
     * @param  int|null  $excludeId  reservasi id yang dikecualikan (untuk kasus update)
     */
    public static function isBentrok(
        int $lapanganId,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $excludeId = null
    ): bool {
        return static::query()
            ->where('lapangan_id', $lapanganId)
            ->where('tanggal', $tanggal)
            ->whereHas('pembayaran', fn ($p) => $p->whereIn('status', self::STATUS_PEMBAYARAN_AKTIF))
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            // overlap kalau: mulai_baru < selesai_lama DAN selesai_baru > mulai_lama
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();
    }

    /**
     * Query dasar buat nampilin reservasi yang "valid" (pembayarannya masih aktif),
     * dipakai di papan jadwal pelanggan maupun daftar admin.
     */
    public static function queryAktif()
    {
        return static::query()->whereHas('pembayaran', fn ($p) => $p->whereIn('status', self::STATUS_PEMBAYARAN_AKTIF));
    }

    /**
     * Sinkronkan kolom status_bermain berdasarkan waktu server. Dipanggil
     * just-in-time di awal controller (pola sama kayak GenerateAlphaAbsensi
     * di Artindo). "Selesai" itu terminal, jadi baris yang udah Selesai
     * gak perlu dicek ulang lagi.
     */
    public static function syncStatusBermain(): void
    {
        $sekarang = Carbon::now()->format('Y-m-d H:i:s');

        // Belum Dimulai -> Sedang Berlangsung
        static::query()
            ->where('status_bermain', 'Belum Dimulai')
            ->whereRaw('TIMESTAMP(tanggal, jam_mulai) <= ?', [$sekarang])
            ->whereRaw('TIMESTAMP(tanggal, jam_selesai) > ?', [$sekarang])
            ->update(['status_bermain' => 'Sedang Berlangsung']);

        // Belum Dimulai / Sedang Berlangsung -> Selesai
        static::query()
            ->whereIn('status_bermain', ['Belum Dimulai', 'Sedang Berlangsung'])
            ->whereRaw('TIMESTAMP(tanggal, jam_selesai) <= ?', [$sekarang])
            ->update(['status_bermain' => 'Selesai']);
    }

    /**
     * Tandai otomatis "Tidak Hadir" buat reservasi yang jam_selesai-nya sudah lewat
     * tapi belum di-check-in admin. Dipanggil just-in-time di awal controller.
     */
    public static function autoTandaiTidakHadir(): void
    {
        static::query()
            ->where('status_kehadiran', 'Belum Hadir')
            ->whereRaw('TIMESTAMP(tanggal, jam_selesai) < ?', [Carbon::now()->format('Y-m-d H:i:s')])
            ->update(['status_kehadiran' => 'Tidak Hadir']);
    }

    /**
     * Jalanin dua sync sekaligus, biar controller cukup panggil satu method.
     */
    public static function syncSemuaStatusWaktu(): void
    {
        static::syncStatusBermain();
        static::autoTandaiTidakHadir();
    }

    public static function generateKodeReservasi(): string
    {
        do {
            $kode = 'RSV-' . strtoupper(Str::random(8));
        } while (static::where('kode_reservasi', $kode)->exists());

        return $kode;
    }
}