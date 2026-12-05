<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Services\PenilaianReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekapNilaiController extends Controller
{
    public function __construct(private readonly PenilaianReportService $reportService)
    {
    }

    public function index(Request $request): View
    {
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $mapelList = MataPelajaran::where('status', 'Aktif')->orderBy('nama_mapel')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('status_aktif')->orderByDesc('nama_tahun_ajaran')->get();
        $semesters = Semester::orderByDesc('status_aktif')->orderBy('id')->get();

        $selectedKelasId = $request->filled('id_kelas') ? $request->integer('id_kelas') : null;
        $selectedMapelId = $request->filled('id_mapel') ? $request->integer('id_mapel') : null;
        $selectedTaId = $request->filled('id_tahun_ajaran')
            ? $request->integer('id_tahun_ajaran')
            : ($tahunAjarans->firstWhere('status_aktif', true)?->id ?? $tahunAjarans->first()?->id);
        $selectedSemesterId = $request->filled('id_semester')
            ? $request->integer('id_semester')
            : ($semesters->firstWhere('status_aktif', true)?->id ?? $semesters->first()?->id);

        $rows = collect();
        $summary = [
            'avg_harian' => null,
            'avg_uts' => null,
            'avg_uas' => null,
            'avg_akhir' => null,
            'total_rows' => 0,
            'total_tuntas' => 0,
        ];
        $rataRataSekolah = null;

        if ($selectedTaId && $selectedSemesterId) {
            $rekap = $this->reportService->buildRekapRows(
                $selectedKelasId,
                $selectedMapelId,
                $selectedTaId,
                $selectedSemesterId
            );
            $rows = $rekap['rows'];
            $summary = $rekap['summary'];

            $avgSekolahRaw = Penilaian::where('id_tahun_ajaran', $selectedTaId)
                ->where('id_semester', $selectedSemesterId)
                ->whereNotNull('nilai_akhir')
                ->avg('nilai_akhir');

            $rataRataSekolah = $avgSekolahRaw !== null ? round((float) $avgSekolahRaw, 2) : null;
        }

        $selectedTa = $tahunAjarans->firstWhere('id', $selectedTaId);
        $selectedSemester = $semesters->firstWhere('id', $selectedSemesterId);

        return view('kepsek.rekap-nilai', compact(
            'kelasList',
            'mapelList',
            'tahunAjarans',
            'semesters',
            'selectedKelasId',
            'selectedMapelId',
            'selectedTaId',
            'selectedSemesterId',
            'selectedTa',
            'selectedSemester',
            'rows',
            'summary',
            'rataRataSekolah'
        ));
    }
}
