<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PembayaranDataSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private Collection $pembayarans)
    {
    }

    public function collection()
    {
        return $this->pembayarans;
    }

    public function title(): string
    {
        return 'Pembayaran';
    }

    public function headings(): array
    {
        return [
            'Order ID',
            'Kode Reservasi',
            'Pelanggan',
            'Jenis Pembayaran',
            'Total Harga',
            'Nominal Dibayar',
            'Sisa Pembayaran',
            'Status',
            'Pelunasan',
            'Dibayar Pada',
        ];
    }

    public function map($pembayaran): array
    {
        return [
            $pembayaran->order_id ?? '-',
            $pembayaran->reservasi->kode_reservasi ?? '-',
            $pembayaran->reservasi->pelanggan->nama ?? '-',
            $pembayaran->jenis_pembayaran,
            $pembayaran->reservasi ? (float) $pembayaran->reservasi->total_harga : 0,
            (float) $pembayaran->nominal,
            $pembayaran->sisa_pembayaran !== null ? (float) $pembayaran->sisa_pembayaran : 0,
            $pembayaran->status,
            $pembayaran->status_pelunasan,
            optional($pembayaran->paid_at)->format('d-m-Y H:i') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}