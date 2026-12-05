<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DetailNilai;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\PenugasanGuru;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $guru = $user->guru;

        $tahunAjaranAktif = TahunAjaran::where('status_aktif', true)->first();
        $semesterAktif = Semester::where('status_aktif', true)->first();

        [$kelasList, $mapelList] = $this->authorizedOptions($guru);

        $selectedKelasId = $request->filled('id_kelas')
            ? $request->integer('id_kelas')
            : $kelasList->first()?->id;

        $selectedMapelId = $request->filled('id_mapel')
            ? $request->integer('id_mapel')
            : $this->defaultMapelIdForKelas($guru, $selectedKelasId, $mapelList);

        $jenisPenilaian = in_array($request->input('jenis_penilaian'), ['Harian', 'UTS', 'UAS'], true)
            ? $request->input('jenis_penilaian')
            : 'UTS';

        $selectedKelas = $kelasList->firstWhere('id', $selectedKelasId);
        $selectedMapel = MataPelajaran::find($selectedMapelId);

        $aksesDitolak = false;
        $rows = collect();

        if ($selectedKelasId && $selectedMapelId) {
            if (! Gate::allows('akses-penilaian', [$selectedKelasId, $selectedMapelId])) {
                $aksesDitolak = true;
            } elseif ($tahunAjaranAktif && $semesterAktif) {
                $siswas = Siswa::where('id_kelas', $selectedKelasId)
                    ->where('status', 'Aktif')
                    ->orderBy('nama')
                    ->get();

                $penilaians = Penilaian::with(['detailNilais' => fn ($q) => $q->where('jenis_penilaian', $jenisPenilaian)])
                    ->where('id_kelas', $selectedKelasId)
                    ->where('id_mapel', $selectedMapelId)
                    ->where('id_tahun_ajaran', $tahunAjaranAktif->id)
                    ->where('id_semester', $semesterAktif->id)
                    ->get()
                    ->keyBy('id_siswa');

                $rows = $siswas->map(function (Siswa $siswa) use ($penilaians) {
                    /** @var Penilaian|null $penilaian */
                    $penilaian = $penilaians->get($siswa->id);
                    /** @var DetailNilai|null $detail */
                    $detail = $penilaian?->detailNilais->sortByDesc('id')->first();

                    return [
                        'siswa' => $siswa,
                        'detail' => $detail,
                        'nilai' => $detail ? (float) $detail->nilai : null,
                        'waktu' => $detail?->tanggal_update ?? $detail?->waktu_input,
                    ];
                });
            }
        }

        return view('guru.input-nilai', compact(
            'kelasList',
            'mapelList',
            'selectedKelasId',
            'selectedMapelId',
            'selectedKelas',
            'selectedMapel',
            'jenisPenilaian',
            'tahunAjaranAktif',
            'semesterAktif',
            'aksesDitolak',
            'rows'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_kelas' => ['required', 'exists:kelas,id'],
            'id_mapel' => ['required', 'exists:mata_pelajarans,id'],
            'jenis_penilaian' => ['required', Rule::in(['Harian', 'UTS', 'UAS'])],
            'id_tahun_ajaran' => ['required', 'exists:tahun_ajarans,id'],
            'id_semester' => ['required', 'exists:semesters,id'],
            'single_siswa_id' => ['nullable', 'integer'],
            'nilai' => ['required', 'array'],
        ], [
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_mapel.required' => 'Mata pelajaran wajib dipilih.',
            'jenis_penilaian.required' => 'Jenis penilaian wajib dipilih.',
        ]);

        $kelasId = (int) $validated['id_kelas'];
        $mapelId = (int) $validated['id_mapel'];

        if (! Gate::allows('akses-penilaian', [$kelasId, $mapelId])) {
            abort(403, 'Akses ditolak. Anda tidak berwenang menginput nilai pada kelas dan mata pelajaran ini.');
        }

        $singleSiswaId = $request->filled('single_siswa_id') ? $request->integer('single_siswa_id') : null;
        $nilaiInputs = $validated['nilai'];

        if ($singleSiswaId !== null) {
            $request->validate([
                "nilai.{$singleSiswaId}" => ['required', 'numeric', 'min:0', 'max:100'],
            ], [
                "nilai.{$singleSiswaId}.required" => 'Nilai siswa wajib diisi.',
                "nilai.{$singleSiswaId}.numeric" => 'Nilai harus berupa angka.',
                "nilai.{$singleSiswaId}.min" => 'Rentang nilai wajib 0–100.',
                "nilai.{$singleSiswaId}.max" => 'Rentang nilai wajib 0–100.',
            ]);
            $targetEntries = [$singleSiswaId => $nilaiInputs[$singleSiswaId]];
        } else {
            $targetEntries = collect($nilaiInputs)
                ->filter(fn ($val) => $val !== null && $val !== '')
                ->all();

            if (empty($targetEntries)) {
                return back()->with('error', 'Tidak ada nilai yang diisi untuk disimpan.');
            }

            foreach ($targetEntries as $siswaId => $val) {
                if (! is_numeric($val) || (float) $val < 0 || (float) $val > 100) {
                    return back()
                        ->withInput()
                        ->with('error', 'Semua nilai yang diisi wajib berupa angka dalam rentang 0–100.');
                }
            }
        }

        $user = $request->user();
        $guru = $user->guru;
        $mapel = MataPelajaran::findOrFail($mapelId);
        $jenis = $validated['jenis_penilaian'];
        $now = now();
        $savedCount = 0;

        DB::transaction(function () use ($targetEntries, $kelasId, $mapelId, $validated, $jenis, $guru, $user, $mapel, $now, &$savedCount) {
            foreach ($targetEntries as $siswaId => $nilaiBaru) {
                $siswa = Siswa::where('id_kelas', $kelasId)->findOrFail((int) $siswaId);
                $nilaiFloat = round((float) $nilaiBaru, 2);

                $penilaian = Penilaian::firstOrCreate([
                    'id_siswa' => $siswa->id,
                    'id_kelas' => $kelasId,
                    'id_mapel' => $mapelId,
                    'id_semester' => (int) $validated['id_semester'],
                    'id_tahun_ajaran' => (int) $validated['id_tahun_ajaran'],
                ]);

                $detail = DetailNilai::where('id_penilaian', $penilaian->id)
                    ->where('jenis_penilaian', $jenis)
                    ->first();

                if ($detail) {
                    $nilaiLama = (float) $detail->nilai;
                    $detail->update([
                        'id_guru' => $guru->id,
                        'nilai' => $nilaiFloat,
                        'tanggal_update' => $now,
                    ]);

                    AuditLog::create([
                        'id_user' => $user->id,
                        'aktivitas' => "Ubah nilai {$jenis} siswa {$siswa->nama} ({$mapel->kode_mapel}): {$nilaiLama} -> {$nilaiFloat}",
                        'tabel_terkait' => 'detail_nilais',
                        'waktu' => $now,
                    ]);
                } else {
                    DetailNilai::create([
                        'id_penilaian' => $penilaian->id,
                        'id_guru' => $guru->id,
                        'jenis_penilaian' => $jenis,
                        'nilai' => $nilaiFloat,
                        'waktu_input' => $now,
                        'tanggal_update' => null,
                    ]);

                    AuditLog::create([
                        'id_user' => $user->id,
                        'aktivitas' => "Input nilai {$jenis} siswa {$siswa->nama} ({$mapel->kode_mapel}): {$nilaiFloat}",
                        'tabel_terkait' => 'detail_nilais',
                        'waktu' => $now,
                    ]);
                }

                $penilaian->hitungNilaiAkhir();
                $savedCount++;
            }
        });

        return redirect()
            ->route('guru.nilai.index', [
                'id_kelas' => $kelasId,
                'id_mapel' => $mapelId,
                'jenis_penilaian' => $jenis,
            ])
            ->with('success', "Berhasil menyimpan {$savedCount} data nilai {$jenis} ({$mapel->nama_mapel}) dan memperbarui nilai akhir.");
    }

    /**
     * @return array{0: Collection<int, mixed>, 1: Collection<int, MataPelajaran>}
     */
    private function authorizedOptions(?Guru $guru): array
    {
        if (! $guru) {
            return [collect(), collect()];
        }

        $penugasans = PenugasanGuru::with(['kelas', 'mataPelajaran'])
            ->where('id_guru', $guru->id)
            ->get();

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

        return [$kelasList, $mapelList];
    }

    private function defaultMapelIdForKelas(?Guru $guru, ?int $kelasId, Collection $mapelList): ?int
    {
        if (! $guru || ! $kelasId) {
            return $mapelList->first()?->id;
        }

        foreach ($mapelList as $mapel) {
            if (PenugasanGuru::cekHakAkses($guru->id, $kelasId, $mapel->id)) {
                return $mapel->id;
            }
        }

        return $mapelList->first()?->id;
    }
}
