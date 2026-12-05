<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanGuru;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/guru/kelas-siswa')->assertRedirect(route('login'));
        $this->get('/kepsek/rekap-nilai')->assertRedirect(route('login'));
    }

    public function test_login_page_renders_successfully(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('SISTEM INFORMASI NILAI SISWA');
    }

    public function test_users_are_redirected_to_home_route_based_on_role_after_login(): void
    {
        $admin = User::factory()->create([
            'username' => 'test_admin_login',
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        $this->post(route('login'), [
            'username' => $admin->username,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $guru = Guru::create([
            'nama' => 'Guru Uji, S.Pd',
            'nip_nuptk' => '199901012025011001',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Uji No. 1',
            'no_telepon' => '081234567890',
            'status' => 'Aktif',
        ]);

        $userGuru = User::factory()->create([
            'id_guru' => $guru->id,
            'username' => 'test_guru_login',
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        $this->post(route('login'), [
            'username' => $userGuru->username,
            'password' => 'password',
        ])->assertRedirect(route('guru.kelas.index'));

        $this->get(route('guru.kelas.index'))
            ->assertOk()
            ->assertSee('Guru Uji, S.Pd')
            ->assertSee('Ganti Password');

        $this->post(route('logout'))->assertRedirect(route('login'));

        $kepsek = User::factory()->create([
            'username' => 'test_kepsek_login',
            'role' => 'kepsek',
            'status_aktif' => true,
        ]);

        $this->post(route('login'), [
            'username' => $kepsek->username,
            'password' => 'password',
        ])->assertRedirect(route('kepsek.rekap.index'));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $inactive = User::factory()->create([
            'username' => 'test_inactive_user',
            'role' => 'guru',
            'status_aktif' => false,
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'username' => $inactive->username,
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_authenticated_user_cannot_access_other_role_routes(): void
    {
        $guru = User::factory()->create([
            'username' => 'test_guru_forbidden',
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        $this->actingAs($guru)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($guru)->get(route('kepsek.rekap.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('guru.kelas.index'))->assertOk();
    }

    public function test_guru_can_update_password_when_current_password_matches(): void
    {
        $user = User::factory()->create([
            'username' => 'test_guru_password',
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        $this->actingAs($user)
            ->from(route('guru.kelas.index'))
            ->put(route('guru.password.update'), [
                'current_password' => 'wrong-password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('guru.kelas.index'))
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->from(route('guru.kelas.index'))
            ->put(route('guru.password.update'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('guru.kelas.index'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_gate_akses_penilaian_enforces_pjok_and_guru_kelas_rules(): void
    {
        $guruKelas = Guru::create([
            'nama' => 'Wali Kelas Uji',
            'nip_nuptk' => '199901012025011002',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Uji No. 2',
            'no_telepon' => '081234567891',
            'status' => 'Aktif',
        ]);

        $guruPjok = Guru::create([
            'nama' => 'Guru PJOK Uji',
            'nip_nuptk' => '199901012025011003',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Uji No. 3',
            'no_telepon' => '081234567892',
            'status' => 'Aktif',
        ]);

        $userWali = User::factory()->create([
            'id_guru' => $guruKelas->id,
            'username' => 'test_wali_gate',
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        $userPjok = User::factory()->create([
            'id_guru' => $guruPjok->id,
            'username' => 'test_pjok_gate',
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        $kelas = Kelas::create(['nama_kelas' => 'Kelas 4Z', 'tingkat' => 4]);
        $mapelUmum = MataPelajaran::create(['kode_mapel' => 'UJI-IPA', 'nama_mapel' => 'IPA Uji', 'is_pjok' => false, 'status' => 'Aktif']);
        $mapelPjok = MataPelajaran::create(['kode_mapel' => 'UJI-PJOK', 'nama_mapel' => 'PJOK Uji', 'is_pjok' => true, 'status' => 'Aktif']);

        PenugasanGuru::create([
            'id_guru' => $guruKelas->id,
            'id_kelas' => $kelas->id,
            'id_mapel' => $mapelUmum->id,
            'is_guru_kelas' => true,
        ]);

        PenugasanGuru::create([
            'id_guru' => $guruPjok->id,
            'id_kelas' => $kelas->id,
            'id_mapel' => $mapelPjok->id,
            'is_guru_kelas' => false,
        ]);

        $this->assertTrue(Gate::forUser($userWali)->allows('akses-penilaian', [$kelas->id, $mapelUmum->id]));
        $this->assertFalse(Gate::forUser($userWali)->allows('akses-penilaian', [$kelas->id, $mapelPjok->id]));
        $this->assertTrue(Gate::forUser($userPjok)->allows('akses-penilaian', [$kelas->id, $mapelPjok->id]));
        $this->assertFalse(Gate::forUser($userPjok)->allows('akses-penilaian', [$kelas->id, $mapelUmum->id]));
    }
}
