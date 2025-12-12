<?php

namespace App\Exports;

use App\Models\beasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BeasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return beasiswa::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Deskripsi',
            'Dibuat',
        ];
    }

    public function map($beasiswa): array
    {
        return [
            $beasiswa->id,
            $beasiswa->nama,
            $beasiswa->deskripsi,
            optional($beasiswa->created_at)->format('d M Y H:i'),
        ];
    }
}
