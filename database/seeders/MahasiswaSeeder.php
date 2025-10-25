<?php

namespace Database\Seeders;

use App\Models\MahasiswaModel;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MahasiswaModel::insert([
            [
                'nim' => 23110018,
                'name' => "Fernando Jocevine",
                'tempat_lahir' => "Ketapang",
                'jurusan' => "Sistem dan Teknologi Informasi",
                'tanggal_lahir' => date('2006-01-21'),
                'angkatan' => '24/25'
            ],
            [
                'nim' => 23110019,
                'name' => "Fernando Jocevine",
                'tempat_lahir' => "Ketapang",
                'jurusan' => "Sistem dan Teknologi Informasi",
                'tanggal_lahir' => date('2006-01-21'),
                'angkatan' => '24/25'
            ],
            [
                'nim' => 23110020,
                'name' => "Fernando Jocevine",
                'tempat_lahir' => "Ketapang",
                'jurusan' => "Sistem dan Teknologi Informasi",
                'tanggal_lahir' => date('2006-01-21'),
                'angkatan' => '24/25'
            ],
        ]);
    }
}
