<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanGuru;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminModuleTest extends TestCase
{
    use DatabaseTransactions;

    private function actingAsAdmin(): User
    {
        return User::factory()->create([
            'username' => 'admin_tester_'.uniqid(),
            'role' => 'admin',
            'status_aktif' => true,
        ]);
    }

    public function test_dashboard_displays_real_database_statistics_and_active_period(): void
    {
        $admin = $this->actingAsAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Guru Aktif')
            ->assertSee('Total Siswa Aktif')
            ->assertSee('2026/2027')
            ->assertSee('Ganjil');
    }

    public function test_admin_can_crud_search_and_toggle_status_guru(): void
    {
        $admin = $this->actingAsAdmin();

        $this->actingAs($admin)->post(route('admin.guru.store'), [
            'nama' => 'Siti Aminah, S.Pd',
            'nip_nuptk' => '199001012015012009',
            'jenis_kelamin' => 'Perempuan',
            'no_telepon' => '081234567899',
            'status' => 'Aktif',
            'alamat' => 'Jl. Anggrek No. 1',
        ])->assertRedirect(route('admin.guru.index'))->assertSessionHas('success');

        $guru = Guru::where('nip_nuptk', '199001012015012009')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.guru.index', ['q' => 'Aminah']))
            ->assertOk()
            ->assertSee('Siti Aminah, S.Pd');

        $this->actingAs($admin)->put(route('admin.guru.update', $guru), [
            'nama' => 'Siti Aminah, M.Pd',
            'nip_nuptk' => '199001012015012009',
            'jenis_kelamin' => 'Perempuan',
            'no_telepon' => '081234567899',
            'status' => 'Aktif',
            'alamat' => 'Jl. Anggrek No. 2',
        ])->assertRedirect(route('admin.guru.index'));

        $this->assertSame('Siti Aminah, M.Pd', $guru->fresh()->nama);

        $this->actingAs($admin)
            ->patch(route('admin.guru.toggle-status', $guru))
            ->assertSessionHas('success');

        $this->assertSame('Nonaktif', $guru->fresh()->status);
    }

    public function test_admin_can_crud_filter_move_class_and_toggle_status_siswa(): void
    {
        $admin = $this->actingAsAdmin();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();
        $kelas5A = Kelas::create(['nama_kelas' => 'Kelas 5A', 'tingkat' => 5]);

        $this->actingAs($admin)->post(route('admin.siswa.store'), [
            'nis' => '2026999',
            'nisn' => '0999888777',
            'nama' => 'Citra Lestari',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2016-03-10',
            'id_kelas' => $kelas4A->id,
            'status' => 'Aktif',
            'alamat' => 'Jl. Kenanga No. 9',
        ])->assertRedirect(route('admin.siswa.index'))->assertSessionHas('success');

        $siswa = Siswa::where('nis', '2026999')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.siswa.index', ['q' => '2026999', 'id_kelas' => $kelas4A->id]))
            ->assertOk()
            ->assertSee('Citra Lestari');

        // Pindah kelas ke 5A
        $this->actingAs($admin)->put(route('admin.siswa.update', $siswa), [
            'nis' => '2026999',
            'nisn' => '0999888777',
            'nama' => 'Citra Lestari',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2016-03-10',
            'id_kelas' => $kelas5A->id,
            'status' => 'Aktif',
            'alamat' => 'Jl. Kenanga No. 9',
        ])->assertRedirect(route('admin.siswa.index'));

        $this->assertSame($kelas5A->id, $siswa->fresh()->id_kelas);

        $this->actingAs($admin)->patch(route('admin.siswa.toggle-status', $siswa));
        $this->assertSame('Nonaktif', $siswa->fresh()->status);
    }

    public function test_admin_cannot_delete_kelas_with_active_siswa_but_can_delete_empty_kelas(): void
    {
        $admin = $this->actingAsAdmin();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.kelas.destroy', $kelas4A))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kelas', ['id' => $kelas4A->id]);

        $this->actingAs($admin)->post(route('admin.kelas.store'), [
            'tingkat' => 3,
            'nama_kelas' => 'Kelas 3Z',
        ])->assertRedirect(route('admin.kelas.index'));

        $kelas3Z = Kelas::where('nama_kelas', 'Kelas 3Z')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.kelas.update', $kelas3Z), [
            'tingkat' => 3,
            'nama_kelas' => 'Kelas 3B',
        ])->assertRedirect(route('admin.kelas.index'));

        $this->actingAs($admin)
            ->delete(route('admin.kelas.destroy', $kelas3Z))
            ->assertRedirect(route('admin.kelas.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('kelas', ['id' => $kelas3Z->id]);
    }

    public function test_admin_can_crud_mapel_with_is_pjok_and_toggle_status(): void
    {
        $admin = $this->actingAsAdmin();

        $this->actingAs($admin)->post(route('admin.mapel.store'), [
            'kode_mapel' => 'bin',
            'nama_mapel' => 'Bahasa Indonesia',
            'is_pjok' => '0',
            'status' => 'Aktif',
        ])->assertRedirect(route('admin.mapel.index'));

        $mapel = MataPelajaran::where('kode_mapel', 'BIN')->firstOrFail();
        $this->assertFalse($mapel->is_pjok);

        $this->actingAs($admin)->put(route('admin.mapel.update', $mapel), [
            'kode_mapel' => 'BIN',
            'nama_mapel' => 'Bahasa Indonesia Terpadu',
            'is_pjok' => '1',
            'status' => 'Aktif',
        ])->assertRedirect(route('admin.mapel.index'));

        $this->assertTrue($mapel->fresh()->is_pjok);

        $this->actingAs($admin)->patch(route('admin.mapel.toggle-status', $mapel));
        $this->assertSame('Nonaktif', $mapel->fresh()->status);
    }

    public function test_admin_can_activate_tahun_ajaran_and_semester_exclusively(): void
    {
        $admin = $this->actingAsAdmin();

        $this->actingAs($admin)->post(route('admin.tahun-ajaran.store'), [
            'nama_tahun_ajaran' => '2027/2028',
            'set_aktif' => '1',
        ])->assertRedirect(route('admin.tahun-ajaran.index'))->assertSessionHas('success');

        $this->assertSame(1, TahunAjaran::where('status_aktif', true)->count());
        $this->assertTrue(TahunAjaran::where('nama_tahun_ajaran', '2027/2028')->firstOrFail()->status_aktif);

        $ta2026 = TahunAjaran::where('nama_tahun_ajaran', '2026/2027')->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.tahun-ajaran.activate', $ta2026));
        $this->assertSame(1, TahunAjaran::where('status_aktif', true)->count());
        $this->assertTrue($ta2026->fresh()->status_aktif);

        $genap = Semester::where('nama_semester', 'Genap')->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.semester.activate', $genap));
        $this->assertSame(1, Semester::where('status_aktif', true)->count());
        $this->assertTrue($genap->fresh()->status_aktif);
    }

    public function test_admin_can_create_guru_account_toggle_status_and_reset_password(): void
    {
        $admin = $this->actingAsAdmin();

        $guruBaru = Guru::create([
            'nama' => 'Eko Prasetyo, S.Pd',
            'nip_nuptk' => '199208142018011099',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Dahlia No. 8',
            'no_telepon' => '081377219044',
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin)->post(route('admin.akun-guru.store'), [
            'id_guru' => $guruBaru->id,
            'username' => 'eko_prasetyo',
            'password' => 'rahasia123',
            'status_aktif' => '1',
        ])->assertRedirect(route('admin.akun-guru.index'))->assertSessionHas('success');

        $akun = User::where('username', 'eko_prasetyo')->firstOrFail();
        $this->assertSame('guru', $akun->role);
        $this->assertTrue($akun->status_aktif);

        $this->actingAs($admin)->patch(route('admin.akun-guru.toggle-status', $akun));
        $this->assertFalse($akun->fresh()->status_aktif);

        $this->actingAs($admin)
            ->patch(route('admin.akun-guru.reset-password', $akun))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('password', $akun->fresh()->password));
    }

    public function test_admin_can_assign_guru_prevent_duplicates_and_delete_assignment(): void
    {
        $admin = $this->actingAsAdmin();
        $guru = Guru::where('nip_nuptk', '198504122010011003')->firstOrFail();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();
        $mtk = MataPelajaran::where('kode_mapel', 'MTK')->firstOrFail();

        // Kombinasi Budi + 4A + MTK sudah ada di seeder => harus ditolak
        $this->actingAs($admin)->post(route('admin.penugasan-guru.store'), [
            'id_guru' => $guru->id,
            'id_kelas' => $kelas4A->id,
            'id_mapel' => $mtk->id,
            'is_guru_kelas' => '1',
        ])->assertSessionHas('error');

        $mapelBaru = MataPelajaran::create([
            'kode_mapel' => 'IPAS',
            'nama_mapel' => 'Ilmu Pengetahuan Alam dan Sosial',
            'is_pjok' => false,
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin)->post(route('admin.penugasan-guru.store'), [
            'id_guru' => $guru->id,
            'id_kelas' => $kelas4A->id,
            'id_mapel' => $mapelBaru->id,
            'is_guru_kelas' => '1',
        ])->assertRedirect(route('admin.penugasan-guru.index'))->assertSessionHas('success');

        $penugasan = PenugasanGuru::where('id_guru', $guru->id)
            ->where('id_kelas', $kelas4A->id)
            ->where('id_mapel', $mapelBaru->id)
            ->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.penugasan-guru.destroy', $penugasan))
            ->assertRedirect(route('admin.penugasan-guru.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('penugasan_gurus', ['id' => $penugasan->id]);
    }
}
