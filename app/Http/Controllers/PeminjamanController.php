<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan form "buat laporan" reservasi untuk ruangan tertentu.
     */
    public function create(Kelas $kelas): View
    {
        return view('peminjaman.create', [
            'kelas' => $kelas,
        ]);
    }

    /**
     * Simpan laporan reservasi yang dikirim mahasiswa.
     */
    public function store(Request $request, Kelas $kelas): RedirectResponse
    {
        if ($kelas->status !== 'tersedia') {
            return redirect()
                ->route('user.dashboard')
                ->with('error', 'Ruangan '.$kelas->nama_kelas.' sedang tidak tersedia.');
        }

        $validated = $request->validate(
            [
                'nama' => ['required', 'string', 'max:255'],
                'nim' => ['required', 'string', 'max:30'],
                'tujuan' => ['required', 'string', 'max:1000'],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'nim.required' => 'NIM wajib diisi.',
                'tujuan.required' => 'Tujuan reservasi wajib diisi.',
            ],
            [
                'nama' => 'Nama',
                'nim' => 'NIM',
                'tujuan' => 'Tujuan reservasi',
            ],
        );

        Peminjaman::create([
            'id_user' => $request->user()->id,
            'id_kelas' => $kelas->id_kelas,
            'nama_peminjam' => $validated['nama'],
            'nim' => $validated['nim'],
            'tanggal' => now()->toDateString(),
            'keperluan' => $validated['tujuan'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('status', 'Laporan reservasi '.$kelas->nama_kelas.' berhasil dikirim. Mohon tunggu persetujuan admin.');
    }
}
