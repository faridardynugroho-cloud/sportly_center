<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::orderBy('nama_lapangan')->get();

        return view('admin.lapangan.index', compact('lapangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => ['required', 'string', 'max:100'],
            'jenis'         => ['required', 'string', 'max:50'],
            'harga_per_jam' => ['required', 'numeric', 'min:0'],
            'status'        => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ]);

        Lapangan::create($validated);

        return back()->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'nama_lapangan' => ['required', 'string', 'max:100'],
            'jenis'         => ['required', 'string', 'max:50'],
            'harga_per_jam' => ['required', 'numeric', 'min:0'],
            'status'        => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ]);

        $lapangan->update($validated);

        return back()->with('success', 'Data lapangan berhasil diperbarui.');
    }

    /**
     * Toggle cepat aktif/nonaktif tanpa buka form edit penuh.
     */
    public function toggleStatus(Lapangan $lapangan)
    {
        $lapangan->update([
            'status' => $lapangan->status === 'Aktif' ? 'Nonaktif' : 'Aktif',
        ]);

        return back()->with('success', "Status {$lapangan->nama_lapangan} diubah menjadi {$lapangan->status}.");
    }

    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->reservasi()->exists()) {
            return back()->with('error', 'Lapangan tidak bisa dihapus karena masih punya riwayat reservasi. Nonaktifkan saja.');
        }

        $lapangan->delete();

        return back()->with('success', 'Lapangan berhasil dihapus.');
    }
}