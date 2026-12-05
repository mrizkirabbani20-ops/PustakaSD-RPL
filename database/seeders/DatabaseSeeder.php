<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\DetailNilai;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\PenugasanGuru;
use App\Models\Rapor;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = now();

        // 1. Data Guru
        $guruBudi = Guru::create([
            'nama' => 'Budi Santoso, S.Pd',
            'nip_nuptk' => '198504122010011003',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Melati No. 5, Jakarta',
            'no_telepon' => '087891529951',
            'status' => 'Aktif',
        ]);

        $guruPjok = Guru::create([
            'nama' => 'Hendra Wijaya, S.Pd',
            'nip_nuptk' => '199103052016031002',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Kenanga No. 12, Jakarta',
            'no_telepon' => '081288441029',
            'status' => 'Aktif',
        ]);

        // 2. Akun Pengguna (Users)
        User::create([
            'id_guru' => null,
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        User::create([
            'id_guru' => null,
            'username' => 'kepsek',
            'password' => Hash::make('password'),
            'role' => 'kepsek',
            'status_aktif' => true,
        ]);

        $userBudi = User::create([
            'id_guru' => $guruBudi->id,
            'username' => 'budi.santoso',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        User::create([
            'id_guru' => $guruPjok->id,
            'username' => 'guru.pjok',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        // 3. Kelas
        $kelas4A = Kelas::create([
            'nama_kelas' => 'Kelas 4A',
            'tingkat' => 4,
        ]);

        // 4. Siswa
        $siswaAhmad = Siswa::create([
            'id_kelas' => $kelas4A->id,
            'nis' => '2026001',
            'nisn' => '0123456789',
            'nama' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '2016-05-14',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta',
            'status' => 'Aktif',
        ]);

        // 5. Mata Pelajaran
        $mapelMtk = MataPelajaran::create([
            'kode_mapel' => 'MTK',
            'nama_mapel' => 'Matematika',
            'is_pjok' => false,
            'status' => 'Aktif',
        ]);

        $mapelPjok = MataPelajaran::create([
            'kode_mapel' => 'PJOK',
            'nama_mapel' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan',
            'is_pjok' => true,
            'status' => 'Aktif',
        ]);

        // 6. Penugasan Guru
        PenugasanGuru::create([
            'id_guru' => $guruBudi->id,
            'id_kelas' => $kelas4A->id,
            'id_mapel' => $mapelMtk->id,
            'is_guru_kelas' => true,
        ]);

        PenugasanGuru::create([
            'id_guru' => $guruPjok->id,
            'id_kelas' => $kelas4A->id,
            'id_mapel' => $mapelPjok->id,
            'is_guru_kelas' => false,
        ]);

        // 7. Tahun Ajaran
        $tahunAjaran = TahunAjaran::create([
            'nama_tahun_ajaran' => '2026/2027',
            'status_aktif' => true,
        ]);

        // 8. Semester
        $semesterGanjil = Semester::create([
            'nama_semester' => 'Ganjil',
            'status_aktif' => true,
        ]);

        Semester::create([
            'nama_semester' => 'Genap',
            'status_aktif' => false,
        ]);

        // 9. Penilaian & 10. Detail Nilai
        $penilaian = Penilaian::create([
            'id_siswa' => $siswaAhmad->id,
            'id_kelas' => $kelas4A->id,
            'id_mapel' => $mapelMtk->id,
            'id_semester' => $semesterGanjil->id,
            'id_tahun_ajaran' => $tahunAjaran->id,
            'nilai_akhir' => null,
        ]);

        foreach ([
            ['jenis_penilaian' => 'Harian', 'nilai' => 85],
            ['jenis_penilaian' => 'UTS', 'nilai' => 80],
            ['jenis_penilaian' => 'UAS', 'nilai' => 90],
        ] as $komponen) {
            DetailNilai::create([
                'id_penilaian' => $penilaian->id,
                'id_guru' => $guruBudi->id,
                'jenis_penilaian' => $komponen['jenis_penilaian'],
                'nilai' => $komponen['nilai'],
                'waktu_input' => $now,
                'tanggal_update' => null,
            ]);
        }

        $penilaian->hitungNilaiAkhir();

        // 11. Rapor
        Rapor::create([
            'id_siswa' => $siswaAhmad->id,
            'id_semester' => $semesterGanjil->id,
            'id_tahun_ajaran' => $tahunAjaran->id,
            'tanggal_cetak' => $now,
        ]);

        // 12. Audit Log
        AuditLog::create([
            'id_user' => $userBudi->id,
            'aktivitas' => 'Menginput nilai Harian, UTS, dan UAS Matematika untuk Ahmad Fauzi (Kelas 4A)',
            'tabel_terkait' => 'detail_nilais',
            'waktu' => $now,
        ]);
    }
}
