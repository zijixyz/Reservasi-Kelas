<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_kelas' => 'Lab Jaringan', 'kapasitas' => 30, 'fasilitas' => 'AC, Proyektor, Komputer', 'status' => 'tersedia'],
            ['nama_kelas' => 'Ruang A101', 'kapasitas' => 40, 'fasilitas' => 'AC, Proyektor, Whiteboard', 'status' => 'tersedia'],
            ['nama_kelas' => 'Ruang B202', 'kapasitas' => 25, 'fasilitas' => 'Kipas, Whiteboard', 'status' => 'tersedia'],
            ['nama_kelas' => 'A3.1', 'kapasitas' => 40, 'fasilitas' => 'AC, Proyektor, Whiteboard', 'status' => 'tersedia'],
            ['nama_kelas' => 'A3.2', 'kapasitas' => 40, 'fasilitas' => 'AC, Proyektor, Whiteboard', 'status' => 'tersedia'],
            ['nama_kelas' => 'A3.3', 'kapasitas' => 30, 'fasilitas' => 'AC, Proyektor, Whiteboard', 'status' => 'tersedia'],
            ['nama_kelas' => 'A3.4', 'kapasitas' => 30, 'fasilitas' => 'AC, Proyektor, Whiteboard', 'status' => 'tersedia'],
        ];

        foreach ($data as $d) {
            // updateOrCreate agar seeder aman dijalankan berulang tanpa duplikasi.
            Kelas::updateOrCreate(['nama_kelas' => $d['nama_kelas']], $d);
        }
    }
}
