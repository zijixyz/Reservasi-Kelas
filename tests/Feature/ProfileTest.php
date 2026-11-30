<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_bisa_membuka_halaman_edit_profil(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('profile.update'), [
            'name' => 'Budi',
            'deskripsi' => 'Test',
        ])->assertRedirect(route('login'));
    }

    public function test_pengguna_dapat_membuka_form_edit_profil(): void
    {
        $user = User::factory()->create([
            'name' => 'Aji Pangestu',
            'deskripsi' => 'Anggota HIMATIF.',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Edit Profil')
            ->assertSee('Aji Pangestu')
            ->assertSee('Anggota HIMATIF.');
    }

    public function test_pengguna_dapat_mengubah_nama_dan_deskripsi(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'deskripsi' => 'Deskripsi lama.',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Baru',
                'deskripsi' => 'Deskripsi baru.',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'deskripsi' => 'Deskripsi baru.',
        ]);
    }

    public function test_nama_wajib_diisi_dan_deskripsi_boleh_kosong(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Awal',
            'deskripsi' => 'Deskripsi awal.',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => '',
                'deskripsi' => 'Deskripsi.',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('name');

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Aja',
                'deskripsi' => '',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Aja',
            'deskripsi' => null,
        ]);
    }

    public function test_admin_juga_dapat_mengubah_profil(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin TU',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Edit Profil');

        $this->actingAs($admin)
            ->put(route('profile.update'), [
                'name' => 'Admin TU Update',
                'deskripsi' => 'Bagus.',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Admin TU Update',
            'deskripsi' => 'Bagus.',
        ]);
    }
}
