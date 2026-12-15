<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReservasiExport;
use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Collection;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        Reservasi::syncSemuaStatusWaktu();

        $reservasis = $this->filteredQuery($request)
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        $lapangans = Lapangan::orderBy('nama_lapangan')->get();

        return view('admin.reservasi.index', compact('reservasis', 'lapangans'));
    }

    public function show(Reservasi $reservasi)
    {
        Reservasi::syncSemuaStatusWaktu();

        $reservasi->refresh()->load(['pelanggan', 'lapangan', 'pembayaran', 'approvedBy']);

        return view('admin.reservasi.show', compact('reservasi'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'status_kehadiran' => ['required', Rule::in(['Belum Hadir', 'Hadir', 'Tidak Hadir'])],
        ]);

        $statusSebelumnya = $reservasi->status_kehadiran;
        $baruDitandaiHadir = $validated['status_kehadiran'] === 'Hadir' && $statusSebelumnya !== 'Hadir';

        $dataUpdate = ['status_kehadiran' => $validated['status_kehadiran']];

        // Cuma dicatat pas transisi ke "Hadir", bukan tiap kali form disubmit —
        // biar approved_by nggak ketiban timpa kalau admin sekadar save ulang.
        if ($baruDitandaiHadir) {
            $dataUpdate['approved_by'] = Auth::id();
            $dataUpdate['approved_at'] = now();
        }

        $reservasi->update($dataUpdate);

        if ($validated['status_kehadiran'] === 'Hadir' && $reservasi->pembayaran) {
            $pembayaran = $reservasi->pembayaran;

            if ($pembayaran->jenis_pembayaran === 'DP' && $pembayaran->status_pelunasan === 'Belum Lunas') {
                $sisa = max($reservasi->total_harga - $pembayaran->nominal, 0);

                $pembayaran->update([
                    'nominal' => $pembayaran->nominal + $sisa,
                    'status_pelunasan' => 'Lunas',
                ]);
            }
        }

        $redirect = redirect()
            ->route('admin.reservasi.index')
            ->with('success', "Reservasi {$reservasi->kode_reservasi} berhasil diperbarui.");

        if ($baruDitandaiHadir) {
            $redirect->with('tampilkan_struk', $reservasi->id);
        }

        return $redirect;
    }

    public function struk(Reservasi $reservasi)
    {
        $reservasi->load(['pelanggan', 'lapangan', 'pembayaran', 'approvedBy']);

        // Jaga-jaga: struk cuma boleh diakses kalau pembayarannya beneran lunas
        abort_unless(
            $reservasi->pembayaran && $reservasi->pembayaran->status_pelunasan === 'Lunas',
            404
        );

        return view('admin.reservasi.struk', compact('reservasi'));
    }

    public function exportPdf(Request $request)
    {
        Reservasi::syncSemuaStatusWaktu();

        $reservasis = $this->filteredQuery($request)->orderBy('tanggal')->get();

        $rekapLapangan = $this->rekapLapangan($reservasis);

        $pdf = Pdf::loadView('admin.reservasi.pdf', [
            'reservasis' => $reservasis,
            'rekapLapangan' => $rekapLapangan,
            'filters' => $request->only(['tanggal_dari', 'tanggal_sampai', 'lapangan_id', 'status_bermain', 'status_pembayaran', 'status_kehadiran', 'search']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-reservasi-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        Reservasi::syncSemuaStatusWaktu();

        $reservasis = $this->filteredQuery($request)->orderBy('tanggal')->get();

        return Excel::download(
            new ReservasiExport($reservasis, $this->rekapLapangan($reservasis)),
            'laporan-reservasi-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    private function rekapLapangan(Collection $reservasis): Collection
    {
        return Lapangan::orderBy('nama_lapangan')->get()->map(function ($lapangan) use ($reservasis) {
            return [
                'nama_lapangan' => $lapangan->nama_lapangan,
                'jenis'         => $lapangan->jenis,
                'total'         => $reservasis->where('lapangan_id', $lapangan->id)->count(),
            ];
        });
    }

    private function filteredQuery(Request $request)
    {
        return Reservasi::query()
            ->with(['pelanggan', 'lapangan', 'pembayaran'])
            ->when($request->filled('tanggal_dari'), fn($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->when($request->filled('lapangan_id'), fn($q) => $q->where('lapangan_id', $request->lapangan_id))
            ->when($request->filled('status_bermain'), fn($q) => $q->where('status_bermain', $request->status_bermain))
            ->when($request->filled('status_kehadiran'), fn($q) => $q->where('status_kehadiran', $request->status_kehadiran))
            ->when($request->filled('status_pembayaran'), function ($q) use ($request) {
                $q->whereHas('pembayaran', fn($p) => $p->where('status', $request->status_pembayaran));
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode_reservasi', 'like', "%{$search}%")
                        ->orWhereHas('pelanggan', fn($p) => $p->where('nama', 'like', "%{$search}%"));
                });
            });
    }
}
