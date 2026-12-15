<?php

namespace App\Exports;

use App\Exports\Sheets\RekapLapanganSheet;
use App\Exports\Sheets\ReservasiDataSheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReservasiExport implements WithMultipleSheets
{
    public function __construct(
        private Collection $reservasis,
        private Collection $rekapLapangan
    ) {
    }

    public function sheets(): array
    {
        return [
            new ReservasiDataSheet($this->reservasis),
            new RekapLapanganSheet($this->rekapLapangan),
        ];
    }
}