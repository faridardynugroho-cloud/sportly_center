<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Carbon\Carbon;

class PelangganController extends Controller
{
    public function index()
    {
        // Just-in-time: rapikan status_bermain & status_kehadiran sebelum data
        // ditampilkan (pola sama kayak GenerateAlphaAbsensi di Artindo).
        Reservasi::syncSemuaStatusWaktu();

        $jadwalHariIni = Reservasi::queryAktif()
            ->with('lapangan')
            ->whereDate('tanggal', Carbon::today())
            ->orderBy('jam_mulai')
            ->get();

        return view('pelanggan.index', [
            'jadwalHariIni' => $jadwalHariIni,
        ]);
    }
}