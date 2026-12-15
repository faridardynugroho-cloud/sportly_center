<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PembayaranExport;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Collection;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $pembayarans = $this->filteredQuery($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['reservasi.pelanggan', 'reservasi.lapangan']);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {

        $validated = $request->validate([
            'status' => ['required', Rule::in(['Pending', 'Paid', 'Failed', 'Expired'])],
        ]);

        $pembayaran->update([
            'status'  => $validated['status'],
            'paid_at' => $validated['status'] === 'Paid' ? ($pembayaran->paid_at ?? now()) : $pembayaran->paid_at,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function exportPdf(Request $request)
    {
        $pembayarans = $this->filteredQuery($request)->orderBy('created_at')->get();

        $rekap = $this->rekapPembayaran($pembayarans);

        $pdf = Pdf::loadView('admin.pembayaran.pdf', [
            'pembayarans' => $pembayarans,
            'rekap'       => $rekap,
            'filters'     => $request->only(['status', 'jenis_pembayaran', 'tanggal_dari', 'tanggal_sampai']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pembayaran-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $pembayarans = $this->filteredQuery($request)->orderBy('created_at')->get();

        return Excel::download(
            new PembayaranExport($pembayarans, $this->rekapPembayaran($pembayarans)),
            'laporan-pembayaran-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    private function rekapPembayaran(Collection $pembayarans): array
    {
        return [
            'total_transaksi'  => $pembayarans->count(),
            'total_paid'       => $pembayarans->where('status', 'Paid')->count(),
            'total_pending'    => $pembayarans->where('status', 'Pending')->count(),
            'total_expired'    => $pembayarans->where('status', 'Expired')->count(),
            'total_failed'     => $pembayarans->where('status', 'Failed')->count(),
            'total_pendapatan' => $pembayarans->where('status', 'Paid')->sum('nominal'),
        ];
    }

    private function filteredQuery(Request $request)
    {
        return Pembayaran::query()
            ->with(['reservasi.pelanggan', 'reservasi.lapangan'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q2) use ($search) {
                    $q2->where('order_id', 'like', "%{$search}%")
                        ->orWhereHas('reservasi', function ($q3) use ($search) {
                            $q3->where('kode_reservasi', 'like', "%{$search}%")
                                ->orWhereHas('pelanggan', function ($q4) use ($search) {
                                    $q4->where('nama', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('jenis_pembayaran'), fn($q) => $q->where('jenis_pembayaran', $request->jenis_pembayaran))
            ->when($request->filled('tanggal_dari'), fn($q) => $q->whereDate('created_at', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn($q) => $q->whereDate('created_at', '<=', $request->tanggal_sampai));
    }
}
