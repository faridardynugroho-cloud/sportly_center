<?php

namespace App\Services;

use App\Models\Pembayaran;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = (bool) config('services.midtrans.is_3ds');
    }

    public function buatSnapToken(Pembayaran $pembayaran): string
    {
        $pembayaran->loadMissing('reservasi.pelanggan');
        $reservasi = $pembayaran->reservasi;

        $orderId = $reservasi->kode_reservasi . '-' . $pembayaran->id . '-' . now()->format('His');

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round($pembayaran->nominal),
            ],
            'customer_details' => [
                'first_name' => $reservasi->pelanggan->nama ?? 'Pelanggan',
                'phone' => $reservasi->pelanggan->no_whatsapp ?? '',
                'email' => $reservasi->pelanggan->email ?? null,
            ],
            'item_details' => [[
                'id' => $reservasi->lapangan_id,
                'price' => (int) round($pembayaran->nominal),
                'quantity' => 1,
                'name' => 'Booking ' . ($reservasi->lapangan->nama_lapangan ?? 'Lapangan') . ' - ' . $reservasi->kode_reservasi,
            ]],
            // Aktifin semua channel: VA banyak bank, QRIS, e-wallet, kartu, dll.
            'enabled_payments' => [
                'gopay', 'shopeepay', 'qris',
                'bca_va', 'bni_va', 'bri_va', 'permata_va', 'other_va',
                'credit_card',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $pembayaran->update([
            'order_id' => $orderId,
            'snap_token' => $snapToken,
        ]);

        return $snapToken;
    }
}