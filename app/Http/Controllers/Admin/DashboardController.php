<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalGuruAktif = Guru::where('status', 'Aktif')->count();
        $totalKelas = Kelas::count();
        $totalSiswaAktif = Siswa::where('status', 'Aktif')->count();
        $totalMapelAktif = MataPelajaran::where('status', 'Aktif')->count();

        $tahunAjaranAktif = TahunAjaran::where('status_aktif', true)->first();
        $semesterAktif = Semester::where('status_aktif', true)->first();

        $kelasList = Kelas::withCount([
            'siswas as siswa_aktif_count' => fn ($query) => $query->where('status', 'Aktif'),
        ])->orderBy('tingkat')->orderBy('nama_kelas')->get();

        $progressPerKelas = $kelasList->map(function (Kelas $kelas) use ($totalMapelAktif, $tahunAjaranAktif, $semesterAktif) {
            $persen = 0;

            if ($tahunAjaranAktif && $semesterAktif && $kelas->siswa_aktif_count > 0 && $totalMapelAktif > 0) {
                $targetPenilaian = $kelas->siswa_aktif_count * $totalMapelAktif;
                $terisi = Penilaian::where('id_kelas', $kelas->id)
                    ->where('id_tahun_ajaran', $tahunAjaranAktif->id)
                    ->where('id_semester', $semesterAktif->id)
                    ->whereNotNull('nilai_akhir')
                    ->count();

                $persen = (int) min(100, round(($terisi / $targetPenilaian) * 100));
            }

            return [
                'nama_kelas' => $kelas->nama_kelas,
                'siswa_aktif' => $kelas->siswa_aktif_count,
                'persen' => $persen,
            ];
        });

        $aktivitasTerbaru = AuditLog::with('user.guru')
            ->latest('waktu')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalGuruAktif',
            'totalKelas',
            'totalSiswaAktif',
            'totalMapelAktif',
            'tahunAjaranAktif',
            'semesterAktif',
            'progressPerKelas',
            'aktivitasTerbaru'
        ));
    }
}
