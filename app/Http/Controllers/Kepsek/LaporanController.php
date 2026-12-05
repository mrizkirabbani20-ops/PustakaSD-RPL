<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Services\PenilaianReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(private readonly PenilaianReportService $reportService)
    {
    }

    public function index(Request $request): View
    {
        $tahunAjarans = TahunAjaran::orderByDesc('status_aktif')->orderByDesc('nama_tahun_ajaran')->get();
        $semesters = Semester::orderByDesc('status_aktif')->orderBy('id')->get();
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $mapelList = MataPelajaran::where('status', 'Aktif')->orderBy('nama_mapel')->get();

        $jenisLaporan = $request->input('jenis_laporan', 'rekap_sekolah');
        if (! in_array($jenisLaporan, ['rekap_sekolah', 'per_kelas', 'per_mapel'], true)) {
            $jenisLaporan = 'rekap_sekolah';
        }

        $selectedTaId = $request->filled('id_tahun_ajaran')
            ? $request->integer('id_tahun_ajaran')
            : ($tahunAjarans->firstWhere('status_aktif', true)?->id ?? $tahunAjarans->first()?->id);

        $selectedSemesterId = $request->filled('id_semester')
            ? $request->integer('id_semester')
            : ($semesters->firstWhere('status_aktif', true)?->id ?? $semesters->first()?->id);

        $selectedKelasId = $request->filled('id_kelas') ? $request->integer('id_kelas') : null;
        $selectedMapelId = $request->filled('id_mapel') ? $request->integer('id_mapel') : null;

        $rows = collect();
        $summary = [
            'avg_harian' => null,
            'avg_uts' => null,
            'avg_uas' => null,
            'avg_akhir' => null,
            'total_rows' => 0,
            'total_tuntas' => 0,
        ];

        if ($selectedTaId && $selectedSemesterId) {
            $filterKelas = $jenisLaporan === 'per_kelas' ? ($selectedKelasId ?? $kelasList->first()?->id) : ($jenisLaporan === 'per_mapel' ? $selectedKelasId : null);
            $filterMapel = $jenisLaporan === 'per_mapel' ? ($selectedMapelId ?? $mapelList->first()?->id) : ($jenisLaporan === 'per_kelas' ? $selectedMapelId : null);

            if ($jenisLaporan === 'per_kelas' && ! $selectedKelasId) {
                $selectedKelasId = $filterKelas;
            }
            if ($jenisLaporan === 'per_mapel' && ! $selectedMapelId) {
                $selectedMapelId = $filterMapel;
            }

            $rekap = $this->reportService->buildRekapRows(
                $filterKelas,
                $filterMapel,
                $selectedTaId,
                $selectedSemesterId
            );
            $rows = $rekap['rows'];
            $summary = $rekap['summary'];
        }

        $selectedTa = $tahunAjarans->firstWhere('id', $selectedTaId);
        $selectedSemester = $semesters->firstWhere('id', $selectedSemesterId);

        return view('kepsek.laporan', compact(
            'jenisLaporan',
            'tahunAjarans',
            'semesters',
            'kelasList',
            'mapelList',
            'selectedTaId',
            'selectedSemesterId',
            'selectedKelasId',
            'selectedMapelId',
            'selectedTa',
            'selectedSemester',
            'rows',
            'summary'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->integer('id_tahun_ajaran'));
        $semester = Semester::findOrFail($request->integer('id_semester'));

        $jenisLaporan = $request->input('jenis_laporan', 'rekap_sekolah');
        $kelasId = $request->filled('id_kelas') ? $request->integer('id_kelas') : null;
        $mapelId = $request->filled('id_mapel') ? $request->integer('id_mapel') : null;

        $filterKelas = $jenisLaporan === 'rekap_sekolah' ? null : $kelasId;
        $filterMapel = $jenisLaporan === 'rekap_sekolah' ? null : $mapelId;

        $rekap = $this->reportService->buildRekapRows(
            $filterKelas,
            $filterMapel,
            $tahunAjaran->id,
            $semester->id
        );

        $cakupan = match ($jenisLaporan) {
            'per_kelas' => 'Per Kelas — '.(Kelas::find($kelasId)?->nama_kelas ?? 'Semua'),
            'per_mapel' => 'Per Mata Pelajaran — '.(MataPelajaran::find($mapelId)?->nama_mapel ?? 'Semua'),
            default => 'Rekap Seluruh Sekolah',
        };

        $pdf = Pdf::loadView('pdf.laporan-nilai', [
            'judul' => 'Laporan Evaluasi Nilai Sekolah (Kepala Sekolah)',
            'tahunAjaran' => $tahunAjaran,
            'semester' => $semester,
            'cakupan' => $cakupan,
            'rows' => $rekap['rows'],
            'summary' => $rekap['summary'],
            'pencetak' => $request->user()?->name ?? 'Kepala Sekolah',
        ])->setPaper('a4', 'landscape');

        $filename = 'Laporan_Kepsek_'.Str::slug($tahunAjaran->nama_tahun_ajaran.'_'.$semester->nama_semester).'.pdf';

        return $pdf->download($filename);
    }
}
