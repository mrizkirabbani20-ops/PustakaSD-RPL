@extends('layouts.app')

@section('title', 'Laporan & Evaluasi Nilai — Portal Kepala Sekolah')
@section('role', 'kepsek')
@section('breadcrumb', 'Rekap & Laporan Nilai (Read Only)')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Laporan Nilai Sekolah</h1>
        <a
            href="{{ route('kepsek.laporan.export-pdf', [
                'jenis_laporan' => $jenisLaporan,
                'id_tahun_ajaran' => $selectedTaId,
                'id_semester' => $selectedSemesterId,
                'id_kelas' => $selectedKelasId,
                'id_mapel' => $selectedMapelId,
            ]) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-success text-on-success rounded font-label text-label-lg hover:opacity-90 transition-opacity"
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>
            <span>Cetak Laporan (PDF)</span>
        </a>
    </div>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5">
        <form action="{{ route('kepsek.laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <label class="md:col-span-3 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Jenis Laporan</span>
                <select name="jenis_laporan" onchange="this.form.submit()" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <option value="rekap_sekolah" @selected($jenisLaporan === 'rekap_sekolah')>Rekap Sekolah</option>
                    <option value="per_kelas" @selected($jenisLaporan === 'per_kelas')>Per Kelas</option>
                    <option value="per_mapel" @selected($jenisLaporan === 'per_mapel')>Per Mata Pelajaran</option>
                </select>
            </label>

            <label class="md:col-span-2 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Tahun Ajaran</span>
                <select name="id_tahun_ajaran" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    @foreach ($tahunAjarans as $ta)
                        <option value="{{ $ta->id }}" @selected((int) $selectedTaId === (int) $ta->id)>{{ $ta->nama_tahun_ajaran }}</option>
                    @endforeach
                </select>
            </label>

            <label class="md:col-span-2 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Semester</span>
                <select name="id_semester" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id }}" @selected((int) $selectedSemesterId === (int) $semester->id)>{{ $semester->nama_semester }}</option>
                    @endforeach
                </select>
            </label>

            <label class="md:col-span-2 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Kelas</span>
                <select name="id_kelas" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected((int) $selectedKelasId === (int) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
            </label>

            <label class="md:col-span-2 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Mata Pelajaran</span>
                <select name="id_mapel" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <option value="">Semua Mapel</option>
                    @foreach ($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" @selected((int) $selectedMapelId === (int) $mapel->id)>{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </label>

            <div class="md:col-span-1">
                <button type="submit" class="w-full px-3 py-2.5 bg-light-primary text-light-on-primary rounded font-label text-label-md hover:bg-light-primary-container transition-colors">
                    Tampil
                </button>
            </div>
        </form>
    </section>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
        <div class="p-5 border-b border-light-outline-variant flex items-center justify-between gap-3">
            <h2 class="font-headline text-headline-sm text-light-on-surface">
                Pratinjau Laporan — {{ $selectedTa?->nama_tahun_ajaran ?? '-' }} ({{ $selectedSemester?->nama_semester ?? '-' }})
            </h2>
            <span class="font-body text-body-md text-light-on-surface-variant">{{ $summary['total_rows'] }} data nilai</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">No</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">NIS</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Siswa</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kelas</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Mata Pelajaran</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Harian</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">UTS</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">UAS</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Nilai Akhir</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($rows as $row)
                        <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                            <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $row['nis'] }}</td>
                            <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $row['nama_siswa'] }}</td>
                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $row['nama_kelas'] }}</td>
                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface">{{ $row['nama_mapel'] }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md text-right tabular-nums">{{ $row['harian'] !== null ? number_format($row['harian'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md text-right tabular-nums">{{ $row['uts'] !== null ? number_format($row['uts'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md text-right tabular-nums">{{ $row['uas'] !== null ? number_format($row['uas'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md font-semibold text-light-primary text-right tabular-nums">{{ $row['nilai_akhir'] !== null ? number_format($row['nilai_akhir'], 2) : '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($row['keterangan'] === 'Tuntas')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Tuntas ({{ $row['predikat'] }})</span>
                                @elseif ($row['keterangan'] === 'Belum Tuntas')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-md">Belum Tuntas ({{ $row['predikat'] }})</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Belum Lengkap</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data laporan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->isNotEmpty())
                    <tfoot class="bg-light-surface-container-low/60 border-t border-light-outline-variant">
                        <tr>
                            <td colspan="5" class="px-4 py-3 font-label text-label-lg text-light-on-surface text-right">Rata-rata:</td>
                            <td class="px-4 py-3 font-mono text-mono-md font-semibold text-right tabular-nums">{{ $summary['avg_harian'] !== null ? number_format($summary['avg_harian'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md font-semibold text-right tabular-nums">{{ $summary['avg_uts'] !== null ? number_format($summary['avg_uts'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md font-semibold text-right tabular-nums">{{ $summary['avg_uas'] !== null ? number_format($summary['avg_uas'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-mono text-mono-md font-semibold text-light-primary text-right tabular-nums">{{ $summary['avg_akhir'] !== null ? number_format($summary['avg_akhir'], 2) : '-' }}</td>
                            <td class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">{{ $summary['total_tuntas'] }}/{{ $summary['total_rows'] }} Tuntas</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>
@endsection
