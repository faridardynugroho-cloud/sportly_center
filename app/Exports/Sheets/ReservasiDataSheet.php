<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReservasiDataSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private Collection $reservasis) {}

    public function collection()
    {
        return $this->reservasis;
    }

    public function title(): string
    {
        return 'Reservasi';
    }

    public function headings(): array
    {
        return [
            'Kode Reservasi',
            'Pelanggan',
            'No. WhatsApp',
            'Lapangan',
            'Jenis',
            'Tanggal',
            'Jam Mulai',
            'Jam Selesai',
            'Total Harga',
            'Status Bermain',
            'Status Pembayaran',
            'Status Kehadiran',
        ];
    }

    public function map($reservasi): array
    {
        return [
            $reservasi->kode_reservasi,
            $reservasi->pelanggan->nama ?? '-',
            $reservasi->pelanggan->no_whatsapp ?? '-',
            $reservasi->lapangan->nama_lapangan ?? '-',
            $reservasi->lapangan->jenis ?? '-',
            $reservasi->tanggal->format('d-m-Y'),
            substr($reservasi->jam_mulai, 0, 5),
            substr($reservasi->jam_selesai, 0, 5),
            (float) $reservasi->total_harga,
            $reservasi->status_bermain,
            $reservasi->pembayaran->status ?? '-',
            $reservasi->status_kehadiran,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
