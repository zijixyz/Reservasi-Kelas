<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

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
                'tanggal' => ['required', 'date', 'after_or_equal:today'],
                'jam_mulai' => ['required', 'date_format:H:i'],
                'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
                'tujuan' => ['required', 'string', 'max:1000'],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'nim.required' => 'NIM wajib diisi.',
                'tanggal.required' => 'Tanggal wajib diisi.',
                'tanggal.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
                'jam_mulai.required' => 'Jam mulai wajib diisi.',
                'jam_selesai.required' => 'Jam selesai wajib diisi.',
                'jam_selesai.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
                'tujuan.required' => 'Tujuan reservasi wajib diisi.',
            ],
        );

        $bentrok = Peminjaman::where('id_kelas', $kelas->id_kelas)
            ->where('tanggal', $validated['tanggal'])
            ->whereIn('status', ['pending', 'disetujui'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('jam_mulai', [$validated['jam_mulai'], $validated['jam_selesai']])
                      ->orWhereBetween('jam_selesai', [$validated['jam_mulai'], $validated['jam_selesai']])
                      ->orWhere(function ($q) use ($validated) {
                          $q->where('jam_mulai', '<=', $validated['jam_mulai'])
                            ->where('jam_selesai', '>=', $validated['jam_selesai']);
                      });
            })->exists();

        if ($bentrok) {
            return back()->withErrors([
                'jam_mulai' => 'Maaf, jadwal di ruangan ini sudah dipinjam pada tanggal dan jam tersebut. Silakan pilih waktu lain.'
            ])->withInput();
        }

        Peminjaman::create([
            'id_user' => $request->user()->id,
            'id_kelas' => $kelas->id_kelas,
            'nama_peminjam' => $validated['nama'],
            'nim' => $validated['nim'],
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'keperluan' => $validated['tujuan'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('status', 'Laporan reservasi '.$kelas->nama_kelas.' berhasil dikirim. Mohon tunggu persetujuan admin.');
    }

    /**
     * Update status peminjaman (Setujui / Tolak) oleh Admin.
     */
    public function updateStatus(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak'
        ]);

        $peminjaman->update([
            'status' => $request->status,
        ]);

        return back()->with('status', 'Peminjaman berhasil ' . $request->status . '.');
    }

        /**
     * Batalkan peminjaman oleh mahasiswa (hanya jika status masih pending).
     */
    public function batalkan(Peminjaman $peminjaman): RedirectResponse
    {
        // 1. Pastikan peminjaman ini milik user yang sedang login
        if ($peminjaman->id_user !== auth()->id()) {
            abort(403, 'Anda tidak berhak membatalkan peminjaman ini.');
        }

        // 2. Pastikan statusnya masih pending
        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman dengan status pending yang dapat dibatalkan.');
        }

        // 3. Ubah status menjadi dibatalkan
        $peminjaman->update(['status' => 'dibatalkan']);

        return back()->with('status', 'Peminjaman berhasil dibatalkan.');
    }

    /**
     * Cetak bukti peminjaman dalam format PDF.
     */
    public function cetakPdf(Peminjaman $peminjaman)
    {
        // Pastikan hanya pemilik data atau admin yang bisa mencetak
        if (auth()->user()->role !== 'admin' && $peminjaman->id_user !== auth()->id()) {
            abort(403);
        }

        // Ambil data lengkap peminjaman beserta relasinya (user dan kelas)
        $peminjaman->load(['user', 'kelas']);

        // Arahkan ke view khusus PDF, kirim data peminjaman
        $pdf = Pdf::loadView('pdf.bukti_peminjaman', compact('peminjaman'));

        // Unduh file PDF dengan nama tertentu
        return $pdf->download('Bukti_Peminjaman_' . $peminjaman->id_peminjaman . '.pdf');
    }
}
