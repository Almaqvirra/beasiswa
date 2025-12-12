<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\beasiswa;

class BeasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beasiswaData = [
            [
                'nama' => 'Beasiswa Prestasi Akademik',
                'deskripsi' => 'Diberikan kepada siswa dengan nilai akademik tinggi dan konsisten berprestasi.',
            ],
            [
                'nama' => 'Beasiswa Non-Akademik',
                'deskripsi' => 'Untuk siswa berprestasi di bidang olahraga, seni, atau kegiatan ekstrakurikuler.',
            ],
            [
                'nama' => 'Beasiswa Bantuan Ekonomi',
                'deskripsi' => 'Diberikan kepada siswa dari keluarga kurang mampu.',
            ],
            [
                'nama' => 'Beasiswa Pemerintah / Swasta',
                'deskripsi' => 'Dibiayai oleh lembaga atau perusahaan mitra sekolah.',
            ],
        ];

        foreach ($beasiswaData as $data) {
            beasiswa::create($data);
        }
    }
}
