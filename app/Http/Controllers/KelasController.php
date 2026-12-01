<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // 1. Menampilkan daftar semua kelas
    public function index()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    // 2. Menampilkan form tambah kelas
    public function create()
    {
        return view('admin.kelas.create');
    }

    // 3. Menyimpan kelas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        Kelas::create($validated);

        return redirect()->route('admin.kelas.index')
            ->with('status', 'Kelas berhasil ditambahkan.');
    }

    // 4. Menampilkan form edit kelas
    public function edit(Kelas $kelas)
    {
        return view('admin.kelas.edit', compact('kelas'));
    }

    // 5. Menyimpan perubahan kelas
    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:tersedia,tidak tersedia',
        ]);

        $kelas->update($validated);

        return redirect()->route('admin.kelas.index')
            ->with('status', 'Kelas berhasil diperbarui.');
    }

    // 6. Menghapus kelas
    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('status', 'Kelas berhasil dihapus.');
    }
}
