<?php

namespace App\Services;

use App\Models\MataPelajaran;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Support\Collection;

class PenilaianReportService
{
    public const KKM = 75;

    /**
     * Menghitung predikat nilai berdasarkan acuan KKM 75.
     */
    public static function predikat(?float $nilai): string
    {
        if ($nilai === null) {
            return '-';
        }

        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 75 => 'C',
            default => 'D',
        };
    }

    /**
     * Mengembalikan keterangan ketuntasan berdasarkan KKM 75.
     */
    public static function keterangan(?float $nilai): string
    {
        if ($nilai === null) {
            return 'Belum Lengkap';
        }

        return $nilai >= self::KKM ? 'Tuntas' : 'Belum Tuntas';
    }

    /**
     * Membangun baris rekap nilai (Harian, UTS, UAS, Nilai Akhir) untuk daftar siswa & mapel tertentu.
     *
     * @return array{rows: Collection<int, array<string, mixed>>, summary: array<string, float|int|null>}
     */
    public function buildRekapRows(
        ?int $kelasId,
        ?int $mapelId,
        int $tahunAjaranId,
        int $semesterId,
        ?int $siswaId = null
    ): array {
        $penilaians = Penilaian::with(['siswa', 'kelas', 'mataPelajaran', 'detailNilais'])
            ->where('id_tahun_ajaran', $tahunAjaranId)
            ->where('id_semester', $semesterId)
            ->when($kelasId, fn ($q) => $q->where('id_kelas', $kelasId))
            ->when($mapelId, fn ($q) => $q->where('id_mapel', $mapelId))
            ->when($siswaId, fn ($q) => $q->where('id_siswa', $siswaId))
            ->get();

        $rows = $penilaians->map(function (Penilaian $penilaian) {
            $grouped = $penilaian->detailNilais->groupBy('jenis_penilaian');

            $harian = $grouped->has('Harian') ? round((float) $grouped->get('Harian')->avg('nilai'), 2) : null;
            $uts = $grouped->has('UTS') ? round((float) $grouped->get('UTS')->avg('nilai'), 2) : null;
            $uas = $grouped->has('UAS') ? round((float) $grouped->get('UAS')->avg('nilai'), 2) : null;
            $akhir = $penilaian->nilai_akhir !== null ? (float) $penilaian->nilai_akhir : null;

            return [
                'id_penilaian' => $penilaian->id,
                'id_siswa' => $penilaian->id_siswa,
                'nis' => $penilaian->siswa?->nis ?? '-',
                'nisn' => $penilaian->siswa?->nisn ?? '-',
                'nama_siswa' => $penilaian->siswa?->nama ?? '-',
                'nama_kelas' => $penilaian->kelas?->nama_kelas ?? '-',
                'kode_mapel' => $penilaian->mataPelajaran?->kode_mapel ?? '-',
                'nama_mapel' => $penilaian->mataPelajaran?->nama_mapel ?? '-',
                'harian' => $harian,
                'uts' => $uts,
                'uas' => $uas,
                'nilai_akhir' => $akhir,
                'predikat' => self::predikat($akhir),
                'keterangan' => self::keterangan($akhir),
            ];
        })->sortBy([
            ['nama_kelas', 'asc'],
            ['nama_siswa', 'asc'],
            ['nama_mapel', 'asc'],
        ])->values();

        $summary = [
            'avg_harian' => $this->avgNonNull($rows->pluck('harian')),
            'avg_uts' => $this->avgNonNull($rows->pluck('uts')),
            'avg_uas' => $this->avgNonNull($rows->pluck('uas')),
            'avg_akhir' => $this->avgNonNull($rows->pluck('nilai_akhir')),
            'total_rows' => $rows->count(),
            'total_tuntas' => $rows->where('keterangan', 'Tuntas')->count(),
        ];

        return [
            'rows' => $rows,
            'summary' => $summary,
        ];
    }

    /**
     * Membangun data rapor lengkap seluruh mata pelajaran aktif untuk seorang siswa.
     *
     * @return array{siswa: Siswa, items: Collection<int, array<string, mixed>>, rata_rata: float|null, lengkap: bool}
     */
    public function buildRaporData(Siswa $siswa, int $tahunAjaranId, int $semesterId): array
    {
        $siswa->loadMissing('kelas');
        $mapels = MataPelajaran::where('status', 'Aktif')->orderBy('nama_mapel')->get();

        $penilaiansByMapel = Penilaian::with('detailNilais')
            ->where('id_siswa', $siswa->id)
            ->where('id_tahun_ajaran', $tahunAjaranId)
            ->where('id_semester', $semesterId)
            ->get()
            ->keyBy('id_mapel');

        $items = $mapels->map(function (MataPelajaran $mapel) use ($penilaiansByMapel) {
            /** @var Penilaian|null $penilaian */
            $penilaian = $penilaiansByMapel->get($mapel->id);
            $akhir = $penilaian && $penilaian->nilai_akhir !== null ? (float) $penilaian->nilai_akhir : null;

            return [
                'kode_mapel' => $mapel->kode_mapel,
                'nama_mapel' => $mapel->nama_mapel,
                'kkm' => self::KKM,
                'nilai_akhir' => $akhir,
                'predikat' => self::predikat($akhir),
                'keterangan' => self::keterangan($akhir),
            ];
        });

        $rataRata = $this->avgNonNull($items->pluck('nilai_akhir'));
        $lengkap = $items->isNotEmpty() && $items->every(fn (array $item) => $item['nilai_akhir'] !== null);

        return [
            'siswa' => $siswa,
            'items' => $items,
            'rata_rata' => $rataRata,
            'lengkap' => $lengkap,
        ];
    }

    private function avgNonNull(Collection $values): ?float
    {
        $filtered = $values->filter(fn ($v) => $v !== null);

        if ($filtered->isEmpty()) {
            return null;
        }

        return round((float) $filtered->avg(), 2);
    }
}
