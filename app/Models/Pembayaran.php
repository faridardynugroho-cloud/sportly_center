<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'reservasi_id',
        'order_id',
        'snap_token',
        'jenis_pembayaran',
        'nominal',
        'status',
        'status_pelunasan',
        'paid_at',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pembayaran $pembayaran) {
            if (empty($pembayaran->status_pelunasan)) {
                $pembayaran->status_pelunasan = $pembayaran->jenis_pembayaran === 'Lunas'
                    ? 'Lunas'
                    : 'Belum Lunas';
            }
        });
    }

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function getSisaPembayaranAttribute(): ?float
    {
        if ($this->status_pelunasan === 'Lunas') {
            return null;
        }

        $totalHarga = (float) ($this->reservasi->total_harga ?? 0);

        return max($totalHarga - (float) $this->nominal, 0);
    }
}
