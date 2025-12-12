<?php

namespace App\Exports;

use App\Models\pendaftaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PendaftaranExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return pendaftaran::with('user', 'beasiswa')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID Pendaftaran',
            'Nama Siswa',
            'Email',
            'Jenis Beasiswa',
            'Status',
            'Tanggal Pendaftaran',
        ];
    }

    /**
     * @param mixed $pendaftaran
     * @return array
     */
    public function map($pendaftaran): array
    {
        return [
            $pendaftaran->id,
            $pendaftaran->user->name ?? 'N/A',
            $pendaftaran->user->email ?? 'N/A',
            $pendaftaran->beasiswa->nama ?? 'N/A',
            ucfirst($pendaftaran->status),
            $pendaftaran->created_at->format('d M Y H:i'),
        ];
    }
}
