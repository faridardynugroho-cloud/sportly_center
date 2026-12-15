<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KelolaPelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggans = Pelanggan::query()
            ->with('reservasi')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_whatsapp', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('reservasi', fn($r) => $r->where('kode_reservasi', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['reservasi.lapangan', 'reservasi.pembayaran']);

        return view('admin.pelanggan.show', compact('pelanggan'));
    }
}
