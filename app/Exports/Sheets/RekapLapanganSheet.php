<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapLapanganSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private Collection $rekapLapangan)
    {
    }

    public function collection()
    {
        return $this->rekapLapangan;
    }

    public function title(): string
    {
        return 'Rekap Lapangan';
    }

    public function headings(): array
    {
        return ['Lapangan', 'Jenis', 'Total Reservasi'];
    }

    public function map($rekap): array
    {
        return [
            $rekap['nama_lapangan'],
            $rekap['jenis'],
            $rekap['total'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}