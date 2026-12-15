<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $now = now();

        $lapangans = Lapangan::query()
            ->orderBy('jenis')
            ->orderBy('nama_lapangan')
            ->get()
            ->map(function (Lapangan $lapangan) use ($now) {
                if ($lapangan->status !== 'Aktif') {
                    $lapangan->status_papan = 'nonaktif';
                    return $lapangan;
                }

                $sedangDipakai = Reservasi::isBentrok(
                    $lapangan->id,
                    $now->toDateString(),
                    $now->toTimeString(),
                    $now->copy()->addMinute()->toTimeString(),
                );

                $lapangan->status_papan = $sedangDipakai ? 'terisi' : 'tersedia';

                return $lapangan;
            });

        return view('home', [
            'lapangans' => $lapangans,
        ]);
    }
}