<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanGuru;
use App\Models\Rapor;
use App\Models\Semester;
use App\Models\Siswa;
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
        $siswaAll = Siswa::with('kelas')->where('status', 'Aktif')->orderBy('nama')->get();

        $selectedTaId = $request->filled('id_tahun_ajaran')
            ? $request->integer('id_tahun_ajaran')
            : ($tahunAjarans->firstWhere('status_aktif', true)?->id ?? $tahunAjarans->first()?->id);

        $selectedSemesterId = $request->filled('id_semester')
            ? $request->integer('id_semester')
            : ($semesters->firstWhere('status_aktif', true)?->id ?? $semesters->first()?->id);

        $selectedKelasId = $request->filled('id_kelas')
            ? $request->integer('id_kelas')
            : $kelasList->first()?->id;

        $selectedMapelId = $request->filled('id_mapel')
            ? $request->integer('id_mapel')
            : null;

        $selectedSiswaId = $request->filled('id_siswa')
            ? $request->integer('id_siswa')
            : $siswaAll->first()?->id;

        $tab = $request->input('tab', $request->filled('preview_siswa') ? 'rapor' : 'laporan');
        if (! in_array($tab, ['laporan', 'rapor'], true)) {
            $tab = 'laporan';
        }

        $jenisLaporan = $request->input('jenis_laporan', 'per_kelas');
        if (! in_array($jenisLaporan, ['per_kelas', 'per_siswa', 'per_mapel'], true)) {
            $jenisLaporan = 'per_kelas';
        }

        // Data Tab Laporan Nilai
        $laporanRows = collect();
        $laporanSummary = [
            'avg_harian' => null,
            'avg_uts' => null,
            'avg_uas' => null,
            'avg_akhir' => null,
            'total_rows' => 0,
            'total_tuntas' => 0,
        ];

        if ($selectedTaId && $selectedSemesterId) {
            $filterKelas = $jenisLaporan === 'per_kelas' ? $selectedKelasId : ($jenisLaporan === 'per_mapel' && $request->filled('id_kelas') ? $selectedKelasId : null);
            $filterMapel = $jenisLaporan === 'per_mapel' ? ($selectedMapelId ?? $mapelList->first()?->id) : ($jenisLaporan === 'per_kelas' && $request->filled('id_mapel') ? $selectedMapelId : null);
            $filterSiswa = $jenisLaporan === 'per_siswa' ? $selectedSiswaId : null;

            if ($jenisLaporan === 'per_mapel' && ! $selectedMapelId) {
                $selectedMapelId = $filterMapel;
            }

            $rekap = $this->reportService->buildRekapRows(
                $filterKelas,
                $filterMapel,
                $selectedTaId,
                $selectedSemesterId,
                $filterSiswa
            );

            $laporanRows = $rekap['rows'];
            $laporanSummary = $rekap['summary'];
        }

        // Data Tab Cetak Rapor Siswa
        $raporSiswaList = collect();
        if ($selectedKelasId && $selectedTaId && $selectedSemesterId) {
            $siswasKelas = Siswa::where('id_kelas', $selectedKelasId)
                ->where('status', 'Aktif')
                ->orderBy('nama')
                ->get();

            $raporRecords = Rapor::where('id_tahun_ajaran', $selectedTaId)
                ->where('id_semester', $selectedSemesterId)
                ->whereIn('id_siswa', $siswasKelas->pluck('id'))
                ->get()
                ->keyBy('id_siswa');

            $raporSiswaList = $siswasKelas->map(function (Siswa $siswa) use ($selectedTaId, $selectedSemesterId, $raporRecords) {
                $data = $this->reportService->buildRaporData($siswa, $selectedTaId, $selectedSemesterId);

                return [
                    'siswa' => $siswa,
                    'lengkap' => $data['lengkap'],
                    'rata_rata' => $data['rata_rata'],
                    'rapor' => $raporRecords->get($siswa->id),
                ];
            });
        }

        $previewRapor = null;
        if ($request->filled('preview_siswa') && $selectedTaId && $selectedSemesterId) {
            $previewSiswa = Siswa::find($request->integer('preview_siswa'));
            if ($previewSiswa) {
                $previewRapor = $this->reportService->buildRaporData($previewSiswa, $selectedTaId, $selectedSemesterId);
            }
        }

        return view('admin.laporan', compact(
            'tab',
            'jenisLaporan',
            'tahunAjarans',
            'semesters',
            'kelasList',
            'mapelList',
            'siswaAll',
            'selectedTaId',
            'selectedSemesterId',
            'selectedKelasId',
            'selectedMapelId',
            'selectedSiswaId',
            'laporanRows',
            'laporanSummary',
            'raporSiswaList',
            'previewRapor'
        ));
    }

    public function exportPdf(Request $request): Response
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->integer('id_tahun_ajaran'));
        $semester = Semester::findOrFail($request->integer('id_semester'));

        $jenisLaporan = $request->input('jenis_laporan', 'per_kelas');
        $kelasId = $request->filled('id_kelas') ? $request->integer('id_kelas') : null;
        $mapelId = $request->filled('id_mapel') ? $request->integer('id_mapel') : null;
        $siswaId = $request->filled('id_siswa') ? $request->integer('id_siswa') : null;

        $filterKelas = $jenisLaporan === 'per_siswa' ? null : $kelasId;
        $filterMapel = $jenisLaporan === 'per_siswa' ? null : $mapelId;
        $filterSiswa = $jenisLaporan === 'per_siswa' ? $siswaId : null;

        $rekap = $this->reportService->buildRekapRows(
            $filterKelas,
            $filterMapel,
            $tahunAjaran->id,
            $semester->id,
            $filterSiswa
        );

        $cakupan = match ($jenisLaporan) {
            'per_siswa' => 'Per Siswa — '.(Siswa::find($siswaId)?->nama ?? 'Semua'),
            'per_mapel' => 'Per Mapel — '.(MataPelajaran::find($mapelId)?->nama_mapel ?? 'Semua'),
            default => 'Per Kelas — '.(Kelas::find($kelasId)?->nama_kelas ?? 'Semua'),
        };

        $pdf = Pdf::loadView('pdf.laporan-nilai', [
            'judul' => 'Laporan Nilai Siswa (Admin)',
            'tahunAjaran' => $tahunAjaran,
            'semester' => $semester,
            'cakupan' => $cakupan,
            'rows' => $rekap['rows'],
            'summary' => $rekap['summary'],
            'pencetak' => $request->user()?->name ?? 'Admin',
        ])->setPaper('a4', 'landscape');

        $filename = 'Laporan_Nilai_'.Str::slug($tahunAjaran->nama_tahun_ajaran.'_'.$semester->nama_semester).'.pdf';

        return $pdf->download($filename);
    }

    public function cetakRapor(Request $request, Siswa $siswa): Response
    {
        $tahunAjaran = $request->filled('id_tahun_ajaran')
            ? TahunAjaran::findOrFail($request->integer('id_tahun_ajaran'))
            : TahunAjaran::where('status_aktif', true)->firstOrFail();

        $semester = $request->filled('id_semester')
            ? Semester::findOrFail($request->integer('id_semester'))
            : Semester::where('status_aktif', true)->firstOrFail();

        $now = now();

        $rapor = Rapor::updateOrCreate(
            [
                'id_siswa' => $siswa->id,
                'id_semester' => $semester->id,
                'id_tahun_ajaran' => $tahunAjaran->id,
            ],
            [
                'tanggal_cetak' => $now,
            ]
        );

        AuditLog::create([
            'id_user' => $request->user()->id,
            'aktivitas' => "Mencetak rapor siswa {$siswa->nama} (TA {$tahunAjaran->nama_tahun_ajaran} - {$semester->nama_semester})",
            'tabel_terkait' => 'rapors',
            'waktu' => $now,
        ]);

        $raporData = $this->reportService->buildRaporData($siswa, $tahunAjaran->id, $semester->id);

        $waliKelas = PenugasanGuru::with('guru')
            ->where('id_kelas', $siswa->id_kelas)
            ->where('is_guru_kelas', true)
            ->first()?->guru;

        $pdf = Pdf::loadView('pdf.rapor-siswa', [
            'rapor' => $rapor,
            'raporData' => $raporData,
            'tahunAjaran' => $tahunAjaran,
            'semester' => $semester,
            'waliKelas' => $waliKelas,
        ])->setPaper('a4', 'portrait');

        $filename = 'Rapor_'.$siswa->nis.'_'.Str::slug($siswa->nama).'.pdf';

        return $pdf->download($filename);
    }
}
