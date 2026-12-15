<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapPembayaranSheet implements FromArray, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private array $rekap)
    {
    }

    public function title(): string
    {
        return 'Rekap Pembayaran';
    }

    public function headings(): array
    {
        return ['Keterangan', 'Jumlah'];
    }

    public function array(): array
    {
        return [
            ['Total Transaksi', $this->rekap['total_transaksi']],
            ['Total Paid', $this->rekap['total_paid']],
            ['Total Pending', $this->rekap['total_pending']],
            ['Total Expired', $this->rekap['total_expired']],
            ['Total Failed', $this->rekap['total_failed']],
            ['Total Pendapatan', $this->rekap['total_pendapatan']],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}