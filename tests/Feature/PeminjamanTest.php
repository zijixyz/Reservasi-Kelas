<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private function buatKelas(): Kelas
    {
        return Kelas::create([
            'nama_kelas' => 'A3.1',
            'kapasitas' => 40,
            'fasilitas' => 'AC, Proyektor, Whiteboard',
            'status' => 'tersedia',
        ]);
    }

    private function buatMahasiswa(): User
    {
        return User::factory()->create([
            'name' => 'Aji Pangestu',
            'nim' => '252410103104',
            'role' => 'mahasiswa',
        ]);
    }

    public function test_guest_diarahkan_ke_login_saat_membuka_form_reservasi(): void
    {
        $kelas = $this->buatKelas();

        $this->get(route('peminjaman.create', $kelas))
            ->assertRedirect(route('login'));
    }

    public function test_admin_tidak_bisa_membuka_form_reservasi(): void
    {
        $kelas = $this->buatKelas();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('peminjaman.create', $kelas))
            ->assertForbidden();
    }

    public function test_mahasiswa_dapat_membuka_form_dengan_nama_terisi_dan_nim_kosong(): void
    {
        $kelas = $this->buatKelas();
        $mahasiswa = $this->buatMahasiswa();

        $this->actingAs($mahasiswa)
            ->get(route('peminjaman.create', $kelas))
            ->assertOk()
            ->assertSee('Buat Laporan Reservasi')
            ->assertSee('A3.1')
            ->assertSee('Aji Pangestu')
            ->assertSee('NIM')
            ->assertDontSee('252410103104');
    }

    public function test_mahasiswa_dapat_mengirim_laporan_reservasi(): void
    {
        $kelas = $this->buatKelas();
        $mahasiswa = $this->buatMahasiswa();

        $response = $this->actingAs($mahasiswa)->post(route('peminjaman.store', $kelas), [
            'nama' => 'Aji Pangestu',
            'nim' => '252410103104',
            'tujuan' => 'Rapat organisasi HIMATIF',
        ]);

        $response->assertRedirect(route('user.dashboard'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('peminjaman', [
            'id_user' => $mahasiswa->id,
            'id_kelas' => $kelas->id_kelas,
            'nama_peminjam' => 'Aji Pangestu',
            'nim' => '252410103104',
            'keperluan' => 'Rapat organisasi HIMATIF',
            'status' => 'pending',
        ]);
    }

    public function test_laporan_reservasi_wajib_mengisi_nama_nim_dan_tujuan(): void
    {
        $kelas = $this->buatKelas();
        $mahasiswa = $this->buatMahasiswa();

        $this->actingAs($mahasiswa)
            ->from(route('peminjaman.create', $kelas))
            ->post(route('peminjaman.store', $kelas), [])
            ->assertRedirect(route('peminjaman.create', $kelas))
            ->assertSessionHasErrors(['nama', 'nim', 'tujuan']);

        $this->assertDatabaseCount('peminjaman', 0);
    }

    public function test_mahasiswa_tidak_bisa_reservasi_ruangan_yang_tidak_tersedia(): void
    {
        $kelas = $this->buatKelas();
        $kelas->update(['status' => 'tidak tersedia']);

        $mahasiswa = $this->buatMahasiswa();

        $this->actingAs($mahasiswa)
            ->post(route('peminjaman.store', $kelas), [
                'nama' => 'Aji Pangestu',
                'nim' => '252410103104',
                'tujuan' => 'Rapat organisasi HIMATIF',
            ])
            ->assertRedirect(route('user.dashboard'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('peminjaman', 0);
    }
}
