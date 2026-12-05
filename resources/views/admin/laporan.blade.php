@extends('layouts.app')

@section('title', 'Laporan & Cetak Rapor — Sistem Informasi Nilai Siswa')
@section('role', 'admin')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Laporan &amp; Cetak Rapor</h1>
        @if ($tab === 'laporan')
            <a
                href="{{ route('admin.laporan.export-pdf', [
                    'jenis_laporan' => $jenisLaporan,
                    'id_tahun_ajaran' => $selectedTaId,
                    'id_semester' => $selectedSemesterId,
                    'id_kelas' => $selectedKelasId,
                    'id_mapel' => $selectedMapelId,
                    'id_siswa' => $selectedSiswaId,
                ]) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">picture_as_pdf</span>
                <span>Ekspor PDF</span>
            </a>
        @endif
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-light-outline-variant">
        <a
            href="{{ route('admin.laporan.index', ['tab' => 'laporan', 'id_tahun_ajaran' => $selectedTaId, 'id_semester' => $selectedSemesterId, 'id_kelas' => $selectedKelasId]) }}"
            @class([
                'inline-flex items-center gap-2 px-4 py-2.5 font-label text-label-lg border-b-2 transition-colors',
                'border-light-primary text-light-primary' => $tab === 'laporan',
                'border-transparent text-light-on-surface-variant hover:text-light-on-surface' => $tab !== 'laporan',
            ])
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">monitoring</span>
            <span>Laporan Nilai</span>
        </a>
        <a
            href="{{ route('admin.laporan.index', ['tab' => 'rapor', 'id_tahun_ajaran' => $selectedTaId, 'id_semester' => $selectedSemesterId, 'id_kelas' => $selectedKelasId]) }}"
            @class([
                'inline-flex items-center gap-2 px-4 py-2.5 font-label text-label-lg border-b-2 transition-colors',
                'border-light-primary text-light-primary' => $tab === 'rapor',
                'border-transparent text-light-on-surface-variant hover:text-light-on-surface' => $tab !== 'rapor',
            ])
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">description</span>
            <span>Cetak Rapor Siswa</span>
        </a>
    </div>

    @if ($tab === 'laporan')
        <!-- Tab 1: Laporan Nilai -->
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <input type="hidden" name="tab" value="laporan">

                <label class="md:col-span-2 flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Jenis Laporan</span>
                    <select name="jenis_laporan" onchange="this.form.submit()" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        <option value="per_kelas" @selected($jenisLaporan === 'per_kelas')>Per Kelas</option>
                        <option value="per_mapel" @selected($jenisLaporan === 'per_mapel')>Per Mata Pelajaran</option>
                        <option value="per_siswa" @selected($jenisLaporan === 'per_siswa')>Per Siswa</option>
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

                @if ($jenisLaporan === 'per_siswa')
                    <label class="md:col-span-4 flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Pilih Siswa</span>
                        <select name="id_siswa" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            @foreach ($siswaAll as $s)
                                <option value="{{ $s->id }}" @selected((int) $selectedSiswaId === (int) $s->id)>{{ $s->nama }} ({{ $s->nis }} • {{ $s->kelas?->nama_kelas ?? '-' }})</option>
                            @endforeach
                        </select>
                    </label>
                @else
                    <label class="md:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Kelas</span>
                        <select name="id_kelas" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            @if ($jenisLaporan === 'per_mapel')
                                <option value="">Semua Kelas</option>
                            @endif
                            @foreach ($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" @selected((int) $selectedKelasId === (int) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="md:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Mata Pelajaran</span>
                        <select name="id_mapel" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            @if ($jenisLaporan === 'per_kelas')
                                <option value="">Semua Mapel</option>
                            @endif
                            @foreach ($mapelList as $mapel)
                                <option value="{{ $mapel->id }}" @selected((int) $selectedMapelId === (int) $mapel->id)>{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif

                <div class="md:col-span-2">
                    <button type="submit" class="w-full px-4 py-2.5 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors">
                        Tampilkan
                    </button>
                </div>
            </form>
        </section>

        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex items-center justify-between gap-3">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Pratinjau Laporan Nilai</h2>
                <span class="font-body text-body-md text-light-on-surface-variant">{{ $laporanSummary['total_rows'] }} baris data</span>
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
                        @forelse ($laporanRows as $row)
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
                                <td colspan="10" class="px-5 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data tidak ditemukan untuk filter laporan yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($laporanRows->isNotEmpty())
                        <tfoot class="bg-light-surface-container-low/60 border-t border-light-outline-variant">
                            <tr>
                                <td colspan="5" class="px-4 py-3 font-label text-label-lg text-light-on-surface text-right">Rata-rata:</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-semibold text-right tabular-nums">{{ $laporanSummary['avg_harian'] !== null ? number_format($laporanSummary['avg_harian'], 2) : '-' }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-semibold text-right tabular-nums">{{ $laporanSummary['avg_uts'] !== null ? number_format($laporanSummary['avg_uts'], 2) : '-' }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-semibold text-right tabular-nums">{{ $laporanSummary['avg_uas'] !== null ? number_format($laporanSummary['avg_uas'], 2) : '-' }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-semibold text-light-primary text-right tabular-nums">{{ $laporanSummary['avg_akhir'] !== null ? number_format($laporanSummary['avg_akhir'], 2) : '-' }}</td>
                                <td class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">{{ $laporanSummary['total_tuntas'] }}/{{ $laporanSummary['total_rows'] }} Tuntas</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>
    @else
        <!-- Tab 2: Cetak Rapor Siswa -->
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <input type="hidden" name="tab" value="rapor">

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Tahun Ajaran</span>
                    <select name="id_tahun_ajaran" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        @foreach ($tahunAjarans as $ta)
                            <option value="{{ $ta->id }}" @selected((int) $selectedTaId === (int) $ta->id)>{{ $ta->nama_tahun_ajaran }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Semester</span>
                    <select name="id_semester" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        @foreach ($semesters as $semester)
                            <option value="{{ $semester->id }}" @selected((int) $selectedSemesterId === (int) $semester->id)>{{ $semester->nama_semester }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Kelas</span>
                    <select name="id_kelas" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" @selected((int) $selectedKelasId === (int) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="w-full px-4 py-2.5 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors">
                    Tampilkan Siswa
                </button>
            </form>
        </section>

        @if ($previewRapor)
            <section class="bg-light-surface-container-lowest border-2 border-light-primary/30 rounded-lg p-6 flex flex-col gap-4">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-light-outline-variant">
                    <div>
                        <span class="font-label text-label-sm uppercase tracking-wider text-info">Pratinjau Rapor Siswa</span>
                        <h2 class="font-headline text-headline-sm text-light-on-surface mt-0.5">
                            {{ $previewRapor['siswa']->nama }} — {{ $previewRapor['siswa']->kelas?->nama_kelas ?? '-' }}
                        </h2>
                        <p class="font-mono text-mono-sm text-light-on-surface-variant">
                            NIS: {{ $previewRapor['siswa']->nis }} • NISN: {{ $previewRapor['siswa']->nisn }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('admin.laporan.cetak-rapor', ['siswa' => $previewRapor['siswa']->id, 'id_tahun_ajaran' => $selectedTaId, 'id_semester' => $selectedSemesterId]) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-success text-on-success rounded font-label text-label-lg hover:opacity-90"
                        >
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>
                            <span>Cetak Rapor (PDF)</span>
                        </a>
                        <a
                            href="{{ route('admin.laporan.index', ['tab' => 'rapor', 'id_tahun_ajaran' => $selectedTaId, 'id_semester' => $selectedSemesterId, 'id_kelas' => $selectedKelasId]) }}"
                            class="px-3.5 py-2 rounded border border-light-outline-variant text-light-on-surface-variant font-label text-label-md hover:bg-light-surface-container-low"
                        >
                            Tutup
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">No</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kode</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Mata Pelajaran</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-center">KKM</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Nilai Akhir</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-center">Predikat</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @foreach ($previewRapor['items'] as $item)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-mono-sm tabular-nums">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md font-semibold">{{ $item['kode_mapel'] }}</td>
                                    <td class="px-4 py-3 font-body text-body-md font-medium">{{ $item['nama_mapel'] }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md text-center tabular-nums">{{ $item['kkm'] }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md font-semibold text-light-primary text-right tabular-nums">{{ $item['nilai_akhir'] !== null ? number_format($item['nilai_akhir'], 2) : '-' }}</td>
                                    <td class="px-4 py-3 font-label text-label-lg text-center">{{ $item['predikat'] }}</td>
                                    <td class="px-4 py-3 font-body text-body-md">{{ $item['keterangan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light-surface-container-low/60 border-t border-light-outline-variant">
                            <tr>
                                <td colspan="4" class="px-4 py-3 font-label text-label-lg text-right">Rata-rata Nilai:</td>
                                <td class="px-4 py-3 font-mono text-mono-md font-semibold text-light-primary text-right tabular-nums">{{ $previewRapor['rata_rata'] !== null ? number_format($previewRapor['rata_rata'], 2) : '-' }}</td>
                                <td class="px-4 py-3 font-label text-label-lg text-center">{{ \App\Services\PenilaianReportService::predikat($previewRapor['rata_rata']) }}</td>
                                <td class="px-4 py-3 font-label text-label-md">{{ $previewRapor['lengkap'] ? 'Lengkap' : 'Belum Lengkap' }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        @endif

        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-light-on-surface-variant">No</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-light-on-surface-variant">NIS/NISN</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Siswa</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-light-on-surface-variant">Status Input Nilai</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-light-on-surface-variant">Terakhir Dicetak</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($raporSiswaList as $row)
                            @php $siswa = $row['siswa']; @endphp
                            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                <td class="px-5 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3.5 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $siswa->nis }} / {{ $siswa->nisn }}</td>
                                <td class="px-5 py-3.5 font-body text-body-md font-medium text-light-on-surface">{{ $siswa->nama }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($row['lengkap'])
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-md">Lengkap</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-md">Belum Lengkap</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                    {{ $row['rapor'] ? $row['rapor']->tanggal_cetak->format('Y-m-d H:i') : 'Belum pernah' }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        <a
                                            href="{{ route('admin.laporan.index', ['tab' => 'rapor', 'id_tahun_ajaran' => $selectedTaId, 'id_semester' => $selectedSemesterId, 'id_kelas' => $selectedKelasId, 'preview_siswa' => $siswa->id]) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded text-light-primary hover:bg-light-surface-container-low font-label text-label-md"
                                        >
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">description</span>
                                            <span>Pratinjau Rapor</span>
                                        </a>
                                        <a
                                            href="{{ route('admin.laporan.cetak-rapor', ['siswa' => $siswa->id, 'id_tahun_ajaran' => $selectedTaId, 'id_semester' => $selectedSemesterId]) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded text-info hover:bg-info-container font-label text-label-md"
                                        >
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>
                                            <span>Cetak Rapor</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data siswa tidak ditemukan pada kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
