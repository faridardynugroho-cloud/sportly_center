<?php

namespace App\Exports;

use App\Exports\Sheets\PembayaranDataSheet;
use App\Exports\Sheets\RekapPembayaranSheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PembayaranExport implements WithMultipleSheets
{
    public function __construct(
        private Collection $pembayarans,
        private array $rekap
    ) {
    }

    public function sheets(): array
    {
        return [
            new PembayaranDataSheet($this->pembayarans),
            new RekapPembayaranSheet($this->rekap),
        ];
    }
}