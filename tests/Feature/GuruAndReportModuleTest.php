<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\DetailNilai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\Rapor;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GuruAndReportModuleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guru_kelas_dan_siswa_shows_assigned_classes_and_students(): void
    {
        $budi = User::where('username', 'budi.santoso')->firstOrFail();

        $this->actingAs($budi)
            ->get(route('guru.kelas.index'))
            ->assertOk()
            ->assertSee('Budi Santoso, S.Pd')
            ->assertSee('Kelas 4A')
            ->assertSee('Ahmad Fauzi');
    }

    public function test_guru_nilai_enforces_gate_akses_penilaian_for_guru_kelas_and_pjok(): void
    {
        $budi = User::where('username', 'budi.santoso')->firstOrFail();
        $guruPjok = User::where('username', 'guru.pjok')->firstOrFail();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();
        $mtk = MataPelajaran::where('kode_mapel', 'MTK')->firstOrFail();
        $pjok = MataPelajaran::where('kode_mapel', 'PJOK')->firstOrFail();
        $ta = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $semester = Semester::where('status_aktif', true)->firstOrFail();
        $siswa = Siswa::where('nis', '2026001')->firstOrFail();

        // Guru Kelas (Budi) mencoba akses mapel PJOK via GET => tampil alert Akses ditolak tanpa tabel
        $this->actingAs($budi)
            ->get(route('guru.nilai.index', [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $pjok->id,
                'jenis_penilaian' => 'UTS',
            ]))
            ->assertOk()
            ->assertSee('Akses ditolak')
            ->assertDontSee('Simpan Nilai (Catat Audit Log)');

        // Guru Kelas (Budi) mencoba POST nilai mapel PJOK => 403
        $this->actingAs($budi)
            ->post(route('guru.nilai.store'), [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $pjok->id,
                'jenis_penilaian' => 'UTS',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
                'nilai' => [$siswa->id => 85],
            ])
            ->assertForbidden();

        // Guru PJOK mencoba akses mapel MTK via GET => alert Akses ditolak
        $this->actingAs($guruPjok)
            ->get(route('guru.nilai.index', [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $mtk->id,
                'jenis_penilaian' => 'UTS',
            ]))
            ->assertOk()
            ->assertSee('Akses ditolak');

        // Guru PJOK mencoba POST nilai MTK => 403
        $this->actingAs($guruPjok)
            ->post(route('guru.nilai.store'), [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $mtk->id,
                'jenis_penilaian' => 'UTS',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
                'nilai' => [$siswa->id => 85],
            ])
            ->assertForbidden();
    }

    public function test_guru_can_store_and_update_nilai_record_audit_log_and_recalculate_nilai_akhir(): void
    {
        $budi = User::where('username', 'budi.santoso')->firstOrFail();
        $guruPjok = User::where('username', 'guru.pjok')->firstOrFail();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();
        $mtk = MataPelajaran::where('kode_mapel', 'MTK')->firstOrFail();
        $pjok = MataPelajaran::where('kode_mapel', 'PJOK')->firstOrFail();
        $ta = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $semester = Semester::where('status_aktif', true)->firstOrFail();
        $siswa = Siswa::where('nis', '2026001')->firstOrFail();

        // 1. Validasi rentang nilai 0-100
        $this->actingAs($budi)
            ->from(route('guru.nilai.index'))
            ->post(route('guru.nilai.store'), [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $mtk->id,
                'jenis_penilaian' => 'UTS',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
                'single_siswa_id' => $siswa->id,
                'nilai' => [$siswa->id => 105],
            ])
            ->assertSessionHasErrors("nilai.{$siswa->id}");

        // 2. Ubah nilai UTS Ahmad Fauzi dari 80 menjadi 95 (per baris)
        $this->actingAs($budi)
            ->post(route('guru.nilai.store'), [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $mtk->id,
                'jenis_penilaian' => 'UTS',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
                'single_siswa_id' => $siswa->id,
                'nilai' => [$siswa->id => 95],
            ])
            ->assertRedirect();

        $penilaianMtk = Penilaian::where('id_siswa', $siswa->id)
            ->where('id_mapel', $mtk->id)
            ->firstOrFail();

        $detailUts = DetailNilai::where('id_penilaian', $penilaianMtk->id)
            ->where('jenis_penilaian', 'UTS')
            ->firstOrFail();

        $this->assertEquals(95.0, (float) $detailUts->nilai);
        $this->assertNotNull($detailUts->tanggal_update);
        // (Harian 85 + UTS 95 + UAS 90) / 3 = 90.00
        $this->assertEquals(90.0, (float) $penilaianMtk->fresh()->nilai_akhir);

        $this->assertDatabaseHas('audit_logs', [
            'id_user' => $budi->id,
            'tabel_terkait' => 'detail_nilais',
        ]);

        // 3. Guru PJOK simpan nilai baru (batch) untuk PJOK
        $this->actingAs($guruPjok)
            ->post(route('guru.nilai.store'), [
                'id_kelas' => $kelas4A->id,
                'id_mapel' => $pjok->id,
                'jenis_penilaian' => 'Harian',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
                'nilai' => [$siswa->id => 88],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $penilaianPjok = Penilaian::where('id_siswa', $siswa->id)
            ->where('id_mapel', $pjok->id)
            ->firstOrFail();

        $this->assertEquals(88.0, (float) $penilaianPjok->nilai_akhir);
    }

    public function test_guru_rekap_nilai_renders_and_blocks_unauthorized_mapel(): void
    {
        $budi = User::where('username', 'budi.santoso')->firstOrFail();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();
        $mtk = MataPelajaran::where('kode_mapel', 'MTK')->firstOrFail();
        $pjok = MataPelajaran::where('kode_mapel', 'PJOK')->firstOrFail();

        $this->actingAs($budi)
            ->get(route('guru.rekap.index', ['id_kelas' => $kelas4A->id, 'id_mapel' => $mtk->id]))
            ->assertOk()
            ->assertSee('Ahmad Fauzi')
            ->assertSee('85.00');

        $this->actingAs($budi)
            ->get(route('guru.rekap.index', ['id_kelas' => $kelas4A->id, 'id_mapel' => $pjok->id]))
            ->assertOk()
            ->assertSee('Akses ditolak');
    }

    public function test_admin_laporan_and_cetak_rapor_pdf_work_and_record_rapor_timestamp(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $kelas4A = Kelas::where('nama_kelas', 'Kelas 4A')->firstOrFail();
        $ta = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $semester = Semester::where('status_aktif', true)->firstOrFail();
        $siswa = Siswa::where('nis', '2026001')->firstOrFail();

        // Tab Laporan Nilai preview
        $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'tab' => 'laporan',
                'jenis_laporan' => 'per_kelas',
                'id_kelas' => $kelas4A->id,
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
            ]))
            ->assertOk()
            ->assertSee('Ahmad Fauzi');

        // Export PDF Laporan Nilai Admin
        $pdfRes = $this->actingAs($admin)
            ->get(route('admin.laporan.export-pdf', [
                'jenis_laporan' => 'per_kelas',
                'id_kelas' => $kelas4A->id,
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
            ]));

        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));

        // Tab Pratinjau Rapor Siswa
        $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'tab' => 'rapor',
                'id_kelas' => $kelas4A->id,
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
                'preview_siswa' => $siswa->id,
            ]))
            ->assertOk()
            ->assertSee('Pratinjau Rapor Siswa')
            ->assertSee('Matematika');

        // Cetak Rapor PDF => update/simpan tabel rapors + AuditLog
        Rapor::where('id_siswa', $siswa->id)->delete();

        $raporPdf = $this->actingAs($admin)
            ->get(route('admin.laporan.cetak-rapor', [
                'siswa' => $siswa->id,
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
            ]));

        $raporPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $raporPdf->headers->get('content-type'));

        $this->assertDatabaseHas('rapors', [
            'id_siswa' => $siswa->id,
            'id_tahun_ajaran' => $ta->id,
            'id_semester' => $semester->id,
        ]);

        $this->assertGreaterThan(0, AuditLog::where('tabel_terkait', 'rapors')->count());
    }

    public function test_kepsek_rekap_and_laporan_pdf_work_read_only(): void
    {
        $kepsek = User::where('username', 'kepsek')->firstOrFail();
        $ta = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $semester = Semester::where('status_aktif', true)->firstOrFail();

        $this->actingAs($kepsek)
            ->get(route('kepsek.rekap.index'))
            ->assertOk()
            ->assertSee('Rata-rata Nilai Sekolah')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('85.00');

        $this->actingAs($kepsek)
            ->get(route('kepsek.laporan.index', [
                'jenis_laporan' => 'rekap_sekolah',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
            ]))
            ->assertOk()
            ->assertSee('Ahmad Fauzi');

        $pdfRes = $this->actingAs($kepsek)
            ->get(route('kepsek.laporan.export-pdf', [
                'jenis_laporan' => 'rekap_sekolah',
                'id_tahun_ajaran' => $ta->id,
                'id_semester' => $semester->id,
            ]));

        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
    }
}
