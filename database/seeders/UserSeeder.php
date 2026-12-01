<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Admin TU
        User::create([
            'name' => 'Admin TU',
            'username' => 'admin',
            'email' => 'admin@unej.ac.id',
            'password' => bcrypt('admin321'),
            'role' => 'admin',
        ]);

        // Akun Mahasiswa
        User::create([
            'name' => 'Aji Pangestu',
            'username' => 'aji',
            'email' => '252410103104@unej.ac.id',
            'nim' => '252410103104',
            'organisasi' => 'BEM',
            'password' => bcrypt('mhs321'),
            'role' => 'mahasiswa',
        ]);

        User::create([
            'name' => 'Rizky Maulana Hidayat',
            'username' => 'oris',
            'email' => '252410103091@unej.ac.id',
            'nim' => '252410103091',
            'organisasi' => 'Astanawidya',
            'password' => bcrypt('mhs321'),
            'role' => 'mahasiswa',
        ]);
    }
}
