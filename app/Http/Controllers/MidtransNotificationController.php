<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');

        $notif = new Notification();

        $orderId = $notif->order_id;
        $transactionStatus = $notif->transaction_status;
        $fraudStatus = $notif->fraud_status ?? null;

        $pembayaran = Pembayaran::where('order_id', $orderId)->first();

        if (!$pembayaran) {
            Log::warning('Midtrans notification: order_id tidak ditemukan', ['order_id' => $orderId]);
            return response()->json(['message' => 'order not found'], 404);
        }

        $statusBaru = match (true) {
            $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'Paid',
            $transactionStatus === 'settlement' => 'Paid',
            $transactionStatus === 'pending' => 'Pending',
            in_array($transactionStatus, ['deny', 'cancel']) => 'Failed',
            $transactionStatus === 'expire' => 'Expired',
            default => $pembayaran->status,
        };

        $pembayaran->update([
            'status' => $statusBaru,
            'paid_at' => $statusBaru === 'Paid' ? now() : $pembayaran->paid_at,
        ]);

        return response()->json(['message' => 'ok']);
    }
}