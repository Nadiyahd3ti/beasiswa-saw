<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SAWExport implements FromArray, WithHeadings
{
    protected $data;

    public function __construct(array $ranking)
    {
        $this->data = $ranking;
    }

    public function array(): array
    {
        return array_map(function ($item) {
            return [
                $item['peringkat'],
                $item['nama'],
                $item['jalur'],
                $item['nilai'],
                $item['status'],
            ];
        }, $this->data);
    }

    public function headings(): array
    {
        return ['Peringkat', 'Nama', 'Jalur', 'Nilai', 'Status'];
    }
}
