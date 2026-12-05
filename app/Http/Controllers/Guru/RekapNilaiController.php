<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\PenugasanGuru;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Services\PenilaianReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RekapNilaiController extends Controller
{
    public function __construct(private readonly PenilaianReportService $reportService)
    {
    }

    public function index(Request $request): View
    {
        $guru = $request->user()->guru;

        $penugasans = $guru
            ? PenugasanGuru::with(['kelas', 'mataPelajaran'])->where('id_guru', $guru->id)->get()
            : collect();

        $kelasList = $penugasans->pluck('kelas')->filter()->unique('id')->sortBy(['tingkat', 'nama_kelas'])->values();
        $hasGuruKelas = $penugasans->contains('is_guru_kelas', true);
        $explicitMapelIds = $penugasans->pluck('id_mapel')->unique();

        $mapelList = MataPelajaran::where('status', 'Aktif')
            ->where(function ($query) use ($hasGuruKelas, $explicitMapelIds) {
                $query->whereIn('id', $explicitMapelIds);
                if ($hasGuruKelas) {
                    $query->orWhere('is_pjok', false);
                }
            })
            ->orderBy('nama_mapel')
            ->get();

        $tahunAjarans = TahunAjaran::orderByDesc('status_aktif')->orderByDesc('nama_tahun_ajaran')->get();
        $semesters = Semester::orderByDesc('status_aktif')->orderBy('id')->get();

        $selectedKelasId = $request->filled('id_kelas')
            ? $request->integer('id_kelas')
            : $kelasList->first()?->id;

        $selectedMapelId = $request->filled('id_mapel')
            ? $request->integer('id_mapel')
            : ($guru && $selectedKelasId
                ? ($mapelList->first(fn ($m) => PenugasanGuru::cekHakAkses($guru->id, $selectedKelasId, $m->id))?->id ?? $mapelList->first()?->id)
                : $mapelList->first()?->id);

        $selectedTaId = $request->filled('id_tahun_ajaran')
            ? $request->integer('id_tahun_ajaran')
            : ($tahunAjarans->firstWhere('status_aktif', true)?->id ?? $tahunAjarans->first()?->id);

        $selectedSemesterId = $request->filled('id_semester')
            ? $request->integer('id_semester')
            : ($semesters->firstWhere('status_aktif', true)?->id ?? $semesters->first()?->id);

        $selectedKelas = $kelasList->firstWhere('id', $selectedKelasId);
        $selectedMapel = MataPelajaran::find($selectedMapelId);
        $selectedTa = $tahunAjarans->firstWhere('id', $selectedTaId);
        $selectedSemester = $semesters->firstWhere('id', $selectedSemesterId);

        $aksesDitolak = false;
        $rows = collect();
        $summary = [
            'avg_harian' => null,
            'avg_uts' => null,
            'avg_uas' => null,
            'avg_akhir' => null,
            'total_rows' => 0,
            'total_tuntas' => 0,
        ];

        if ($selectedKelasId && $selectedMapelId && $selectedTaId && $selectedSemesterId) {
            if (! Gate::allows('akses-penilaian', [$selectedKelasId, $selectedMapelId])) {
                $aksesDitolak = true;
            } else {
                $rekap = $this->reportService->buildRekapRows(
                    $selectedKelasId,
                    $selectedMapelId,
                    $selectedTaId,
                    $selectedSemesterId
                );
                $rows = $rekap['rows'];
                $summary = $rekap['summary'];
            }
        }

        return view('guru.rekap-nilai', compact(
            'kelasList',
            'mapelList',
            'tahunAjarans',
            'semesters',
            'selectedKelasId',
            'selectedMapelId',
            'selectedTaId',
            'selectedSemesterId',
            'selectedKelas',
            'selectedMapel',
            'selectedTa',
            'selectedSemester',
            'aksesDitolak',
            'rows',
            'summary'
        ));
    }
}
