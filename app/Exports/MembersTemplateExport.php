<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MembersTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            "Nama Lengkap",
            "Akun Instagram",
            "Usia",
            "Paket",
            "Kunjungan",
            "Perpanjangan",
            "Masa Aktif",
        ];
    }

    public function array(): array
    {
        return [
            ["Clara Angelica", "clara_angel", "24", "UMUM", "12", "0", "2026-07-24"],
            ["Diana Putri", "diana_putri", "21", "PELAJAR & LANSIA", "5", "1", "2026-07-15"],
        ];
    }
}
