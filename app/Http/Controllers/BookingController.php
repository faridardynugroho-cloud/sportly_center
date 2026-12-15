<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\MidtransService;

class BookingController extends Controller
{
    /** Jam operasional Sportly Center, slot per 1 jam. */
    private const JAM_BUKA = 8;
    private const JAM_TUTUP = 23;

    public function create(Request $request)
    {
        $today = Carbon::today();
        $maxDate = $today->copy()->addDays(14);

        $lapanganList = Lapangan::aktif()->orderBy('nama_lapangan')->get();
        $lapanganDipilih = $lapanganList->firstWhere('id', (int) $request->query('lapangan_id'));

        $tanggalRaw = $request->query('tanggal');
        $tanggalDipilih = null;
        $errorTanggal = null;
        $slotList = collect();
        $jamMulaiDipilih = null;
        $jamSelesaiOptions = collect();
        $jamSelesaiDipilih = null;
        $rentangTerpilih = [];

        if (filled($tanggalRaw)) {
            try {
                $tanggalDipilih = Carbon::parse($tanggalRaw)->startOfDay();
            } catch (\Throwable $e) {
                $errorTanggal = 'Format tanggal tidak valid.';
            }

            if ($tanggalDipilih && ($tanggalDipilih->lt($today) || $tanggalDipilih->gt($maxDate))) {
                $errorTanggal = 'Tanggal booking maksimal 15 hari dari hari ini (sampai '
                    . $maxDate->translatedFormat('d F Y') . ').';
                $tanggalDipilih = null;
            }
        }

        if ($lapanganDipilih && $tanggalDipilih) {
            $slotList = $this->generateSlot($lapanganDipilih, $tanggalDipilih);

            $jamMulaiRaw = $request->query('jam_mulai');
            if ($jamMulaiRaw) {
                $slotDipilih = $slotList->firstWhere('jam_mulai', $jamMulaiRaw);

                // Cuma diterima kalau slot itu beneran ada di daftar & masih bisa dipilih.
                if ($slotDipilih && !$slotDipilih['terisi'] && !$slotDipilih['lewat']) {
                    $jamMulaiDipilih = $jamMulaiRaw;
                    $jamSelesaiOptions = $this->hitungOpsiJamSelesai($slotList, $jamMulaiDipilih, $lapanganDipilih->harga_per_jam);

                    $jamSelesaiRaw = $request->query('jam_selesai');
                    if ($jamSelesaiRaw && $jamSelesaiOptions->firstWhere('jam', $jamSelesaiRaw)) {
                        $jamSelesaiDipilih = $jamSelesaiRaw;
                        $rentangTerpilih = $this->rentangJam($jamMulaiDipilih, $jamSelesaiDipilih);
                    }
                }
            }
        }

        return view('pelanggan.booking', [
            'lapanganList' => $lapanganList,
            'lapanganDipilih' => $lapanganDipilih,
            'tanggalDipilih' => $tanggalDipilih,
            'tanggalRaw' => $tanggalRaw,
            'errorTanggal' => $errorTanggal,
            'slotList' => $slotList,
            'jamMulaiDipilih' => $jamMulaiDipilih,
            'jamSelesaiOptions' => $jamSelesaiOptions,
            'jamSelesaiDipilih' => $jamSelesaiDipilih,
            'rentangTerpilih' => $rentangTerpilih,
            'minDate' => $today->toDateString(),
            'maxDate' => $maxDate->toDateString(),
        ]);
    }

    public function store(Request $request, MidtransService $midtrans)
    {
        $jamValid = collect(range(self::JAM_BUKA, self::JAM_TUTUP))
            ->map(fn($j) => sprintf('%02d:00', $j))
            ->all();

        $validated = $request->validate([
            'lapangan_id' => ['required', 'exists:lapangan,id'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', Rule::in($jamValid)],
            'jam_selesai' => ['required', Rule::in($jamValid), 'after:jam_mulai'],
            'nama' => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'jenis_pembayaran' => ['required', Rule::in(['DP', 'Lunas'])],
        ]);

        $today = Carbon::today();
        $maxDate = $today->copy()->addDays(14);
        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();

        if ($tanggal->lt($today) || $tanggal->gt($maxDate)) {
            throw ValidationException::withMessages([
                'tanggal' => 'Tanggal booking di luar jangkauan yang diperbolehkan (maksimal 15 hari dari hari ini).',
            ]);
        }

        $lapangan = Lapangan::aktif()->find($validated['lapangan_id']);

        if (!$lapangan) {
            throw ValidationException::withMessages([
                'lapangan_id' => 'Lapangan tidak tersedia.',
            ]);
        }

        $jamMulai = $validated['jam_mulai'];
        $jamSelesai = $validated['jam_selesai'];

        $reservasi = DB::transaction(function () use ($validated, $lapangan, $tanggal, $jamMulai, $jamSelesai) {
            // Dicek ulang di sini (bukan cuma pas nampilin slot), soalnya slot bisa
            // aja udah dibooking orang lain di antara buka form & submit. Overlap
            // check ini otomatis nolak juga kalau ada slot terisi DI TENGAH rentang
            // jam yang diminta (bukan cuma di ujung awal/akhir).
            if (Reservasi::isBentrok($lapangan->id, $tanggal->toDateString(), $jamMulai, $jamSelesai)) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Slot ini baru saja dibooking orang lain. Silakan pilih jam lain.',
                ]);
            }

            $pelanggan = Pelanggan::updateOrCreate(
                ['no_whatsapp' => $validated['no_whatsapp']],
                ['nama' => $validated['nama'], 'email' => $validated['email'] ?? null]
            );

            $durasiJam = Carbon::parse($jamMulai)->diffInMinutes(Carbon::parse($jamSelesai)) / 60;
            $totalHarga = (float) $lapangan->harga_per_jam * $durasiJam;

            $reservasi = Reservasi::create([
                'kode_reservasi' => Reservasi::generateKodeReservasi(),
                'pelanggan_id' => $pelanggan->id,
                'lapangan_id' => $lapangan->id,
                'tanggal' => $tanggal->toDateString(),
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'total_harga' => $totalHarga,
            ]);

            $nominal = $validated['jenis_pembayaran'] === 'DP'
                ? round($totalHarga * 0.5)
                : $totalHarga;

            Pembayaran::create([
                'reservasi_id' => $reservasi->id,
                'jenis_pembayaran' => $validated['jenis_pembayaran'],
                'nominal' => $nominal,
                'status' => 'Pending',
            ]);

            return $reservasi;
        });

        $midtrans->buatSnapToken($reservasi->pembayaran);

        return redirect()
            ->route('pelanggan.booking.confirmation', $reservasi->kode_reservasi)
            ->with('success', 'Reservasi berhasil dibuat! Simpan kode reservasi kamu.');
    }

    public function confirmation(string $kodeReservasi)
    {
        $reservasi = Reservasi::with(['pelanggan', 'lapangan', 'pembayaran'])
            ->where('kode_reservasi', $kodeReservasi)
            ->firstOrFail();

        return view('pelanggan.booking-confirmation', [
            'reservasi' => $reservasi,
            'midtransClientKey' => config('services.midtrans.client_key'),
            'midtransIsProduction' => (bool) config('services.midtrans.is_production'),
        ]);
    }

    private function generateSlot(Lapangan $lapangan, Carbon $tanggal): Collection
    {
        $sekarang = Carbon::now();

        $reservasiAktif = Reservasi::queryAktif()
            ->where('lapangan_id', $lapangan->id)
            ->whereDate('tanggal', $tanggal)
            ->get(['jam_mulai', 'jam_selesai']);

        $jamTerisi = [];
        foreach ($reservasiAktif as $r) {
            $awal = (int) substr($r->jam_mulai, 0, 2);
            $akhir = (int) substr($r->jam_selesai, 0, 2);
            for ($j = $awal; $j < $akhir; $j++) {
                $jamTerisi[] = sprintf('%02d:00', $j);
            }
        }

        $slots = collect();

        for ($jam = self::JAM_BUKA; $jam < self::JAM_TUTUP; $jam++) {
            $mulai = sprintf('%02d:00', $jam);
            $waktuMulai = Carbon::parse($tanggal->toDateString() . ' ' . $mulai);

            $slots->push([
                'jam_mulai' => $mulai,
                'terisi' => in_array($mulai, $jamTerisi, true),
                'lewat' => $waktuMulai->lt($sekarang),
            ]);
        }

        return $slots;
    }

    /**
     * Dari jam mulai yang dipilih, cari rentang jam selesai yang valid —
     * jalan terus selama slot per-jam berikutnya masih kosong, berhenti begitu
     * ketemu slot yang udah terisi atau jam tutup. Tiap opsi udah dilengkapi
     * durasi & total harga biar pelanggan langsung tau harganya tanpa JS.
     */
    private function hitungOpsiJamSelesai(Collection $slotList, string $jamMulai, float $hargaPerJam): Collection
    {
        $slotByJam = $slotList->keyBy('jam_mulai');
        $jamAwal = (int) substr($jamMulai, 0, 2);
        $opsi = collect();

        for ($jam = $jamAwal; $jam < self::JAM_TUTUP; $jam++) {
            $key = sprintf('%02d:00', $jam);
            $slot = $slotByJam->get($key);

            if (!$slot || $slot['terisi']) {
                break;
            }

            $durasi = $jam - $jamAwal + 1;

            $opsi->push([
                'jam' => sprintf('%02d:00', $jam + 1),
                'durasi' => $durasi,
                'total' => $durasi * $hargaPerJam,
            ]);
        }

        return $opsi;
    }

    /**
     * List jam per-1-jam yang ke-cover dari jam_mulai s/d jam_selesai (eksklusif ujung akhir).
     * Contoh: 08:00 s/d 11:00 -> ['08:00', '09:00', '10:00']. Dipakai buat nge-highlight
     * seluruh rentang di grid "Jam Mulai", bukan cuma titik awalnya doang.
     */
    private function rentangJam(string $jamMulai, string $jamSelesai): array
    {
        $awal = (int) substr($jamMulai, 0, 2);
        $akhir = (int) substr($jamSelesai, 0, 2);
        $rentang = [];

        for ($jam = $awal; $jam < $akhir; $jam++) {
            $rentang[] = sprintf('%02d:00', $jam);
        }

        return $rentang;
    }
}
