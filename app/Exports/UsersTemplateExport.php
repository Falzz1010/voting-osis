<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersTemplateExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            ['Ahmad Rizki', 'ahmad.rizki@example.com', '00001', 'X-1', 'password'],
            ['Siti Nurhaliza', 'siti.nur@example.com', '00002', 'X-2', 'password'],
            ['Budi Santoso', 'budi.santoso@example.com', '00003', 'XI-1', 'password'],
        ];
    }

    public function headings(): array
    {
        return ['nama', 'email', 'nis', 'kelas', 'password'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
