<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();

        $totalLapangan = Lapangan::count();

        $reservasiHariIni = Reservasi::whereDate('tanggal', $today)->count();

        $reservasiBulanIni = Reservasi::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        $totalPembayaran = Pembayaran::where('status', 'Paid')->sum('nominal');

        Reservasi::syncSemuaStatusWaktu();

        $reservasiHariIniList = Reservasi::with(['pelanggan', 'lapangan', 'pembayaran'])
            ->whereDate('tanggal', $today)
            ->whereHas('pembayaran', fn($q) => $q->where('status', 'Paid'))
            ->orderBy('jam_mulai')
            ->paginate(10, ['*'], 'hari_ini_page');

        $reservasiTerbaru = Reservasi::with(['pelanggan', 'lapangan', 'pembayaran'])
            ->whereDate('created_at', $today)
            ->latest()
            ->paginate(10, ['*'], 'terbaru_page');

        return view('admin.dashboard', [
            'totalLapangan'         => $totalLapangan,
            'reservasiHariIni'      => $reservasiHariIni,
            'reservasiBulanIni'     => $reservasiBulanIni,
            'totalPembayaran'       => $totalPembayaran,
            'reservasiHariIniList'  => $reservasiHariIniList,
            'reservasiTerbaru'      => $reservasiTerbaru,
        ]);
    }
}
