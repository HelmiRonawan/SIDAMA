<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswas = [
            [
                'nim'           => 'C030324001',
                'nama'          => 'Ahmad Fauzi',
                'jenis_kelamin' => 'Laki-Laki',
                'tanggal_lahir' => '2002-05-15',
                'tempat_lahir'  => 'Banjarmasin',
                'jurusan'       => 'Teknik Informatika',
                'tahun_masuk'   => 2024,
            ],
            [
                'nim'           => 'C030324002',
                'nama'          => 'Hel',
                'jenis_kelamin' => 'Laki-Laki',
                'tanggal_lahir' => '2002-01-01',
                'tempat_lahir'  => 'Banjarmasin',
                'jurusan'       => 'Teknik Informatika',
                'tahun_masuk'   => 2024,
            ],
            [
                'nim'           => 'C030324003',
                'nama'          => 'Siti Rahmawati',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2003-08-20',
                'tempat_lahir'  => 'Martapura',
                'jurusan'       => 'Teknik Informatika',
                'tahun_masuk'   => 2024,
            ],
            [
                'nim'           => 'C030324004',
                'nama'          => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-Laki',
                'tanggal_lahir' => '2002-11-03',
                'tempat_lahir'  => 'Banjarbaru',
                'jurusan'       => 'Teknik Informatika',
                'tahun_masuk'   => 2023,
            ],
            [
                'nim'           => 'C030324005',
                'nama'          => 'Dewi Lestari',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2003-03-12',
                'tempat_lahir'  => 'Banjarmasin',
                'jurusan'       => 'Teknik Informatika',
                'tahun_masuk'   => 2024,
            ],
        ];

        foreach ($mahasiswas as $data) {
            Mahasiswa::updateOrCreate(
                ['nim' => $data['nim']],
                $data
            );
        }
    }
}
