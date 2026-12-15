<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'no_whatsapp',
        'email',
    ];

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $nomor = preg_replace('/\D/', '', $this->no_whatsapp);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return "https://wa.me/{$nomor}";
    }
}
