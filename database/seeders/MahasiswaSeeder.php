<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nim'=>'220101001','nama'=>'Ahmad Fadli','prodi'=>'Teknik Informatika','tanggal_lahir'=>'2002-01-15','alamat'=>'Jl. Merdeka No.1'],
            ['nim'=>'220101002','nama'=>'Budi Santoso','prodi'=>'Sistem Informasi','tanggal_lahir'=>'2002-02-20','alamat'=>'Jl. Mawar No.2'],
            ['nim'=>'220101003','nama'=>'Citra Lestari','prodi'=>'Teknik Komputer','tanggal_lahir'=>'2002-03-10','alamat'=>'Jl. Melati No.3'],
            ['nim'=>'220101004','nama'=>'Dewi Anggraini','prodi'=>'Manajemen Informatika','tanggal_lahir'=>'2001-12-05','alamat'=>'Jl. Angkasa No.4'],
            ['nim'=>'220101005','nama'=>'Eko Pratama','prodi'=>'Teknik Elektro','tanggal_lahir'=>'2001-11-11','alamat'=>'Jl. Kenanga No.5']
        ];

        foreach ($data as $d) {
            Mahasiswa::create($d);
        }
    }
}
