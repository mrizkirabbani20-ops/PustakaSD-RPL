@extends('layouts.app')

@section('title', 'Input & Ubah Nilai Siswa — Portal Guru')
@section('role', 'guru')
@section('breadcrumb', 'Input / Ubah Nilai Siswa')

@section('content')
    <h1 class="font-headline text-headline-lg text-light-on-surface">Input &amp; Ubah Nilai Siswa</h1>

    <!-- Filter Bar -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-5">
        <form action="{{ route('guru.nilai.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <label class="md:col-span-3 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Kelas</span>
                <select name="id_kelas" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    @forelse ($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected((int) $selectedKelasId === (int) $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @empty
                        <option value="">Tidak ada kelas</option>
                    @endforelse
                </select>
            </label>

            <label class="md:col-span-3 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Mata Pelajaran</span>
                <select name="id_mapel" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    @forelse ($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" @selected((int) $selectedMapelId === (int) $mapel->id)>
                            {{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})
                        </option>
                    @empty
                        <option value="">Tidak ada mata pelajaran</option>
                    @endforelse
                </select>
            </label>

            <label class="md:col-span-2 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Jenis Penilaian</span>
                <select name="jenis_penilaian" class="w-full px-3 py-2 bg-light-surface-container-lowest border border-light-outline-variant rounded font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    <option value="Harian" @selected($jenisPenilaian === 'Harian')>Harian</option>
                    <option value="UTS" @selected($jenisPenilaian === 'UTS')>UTS</option>
                    <option value="UAS" @selected($jenisPenilaian === 'UAS')>UAS</option>
                </select>
            </label>

            <div class="md:col-span-2 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Periode Aktif</span>
                <div class="px-3 py-2 bg-light-surface-container-low border border-light-outline-variant rounded font-body text-body-md text-light-on-surface truncate">
                    {{ $tahunAjaranAktif?->nama_tahun_ajaran ?? '-' }} • {{ $semesterAktif?->nama_semester ?? '-' }}
                </div>
            </div>

            <div class="md:col-span-2 flex flex-col gap-1">
                <button type="submit" class="w-full px-4 py-2.5 bg-light-primary text-light-on-primary rounded font-label text-label-lg hover:bg-light-primary-container transition-colors">
                    <span>Muat Daftar</span>
                </button>
                <span class="font-body text-label-sm text-light-on-surface-variant">*Rentang 0–100</span>
            </div>
        </form>
    </section>

    @if ($aksesDitolak)
        <div role="alert" class="px-5 py-4 rounded-lg border border-light-error/30 bg-light-error-container text-light-on-error-container font-body text-body-md flex items-center gap-3">
            <span class="material-symbols-outlined text-[22px] shrink-0" aria-hidden="true">gpp_bad</span>
            <div>
                <strong class="font-semibold">Akses ditolak.</strong>
                Anda tidak memiliki kewenangan untuk menginput atau mengubah nilai pada kelas dan mata pelajaran yang dipilih (khusus mapel PJOK hanya dapat diakses oleh Guru PJOK yang ditugaskan).
            </div>
        </div>
    @elseif (! $tahunAjaranAktif || ! $semesterAktif)
        <div role="alert" class="px-5 py-4 rounded-lg border border-warning/30 bg-warning-container text-on-warning-container font-body text-body-md">
            Belum ada Tahun Ajaran atau Semester yang berstatus aktif. Silakan hubungi Admin.
        </div>
    @elseif ($selectedKelas && $selectedMapel)
        <!-- Grade Input Table -->
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <div class="p-5 border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">
                        Daftar Nilai Siswa - {{ $selectedKelas->nama_kelas }} ({{ $selectedMapel->nama_mapel }})
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant mt-0.5">
                        Jenis Penilaian: <strong>{{ $jenisPenilaian }}</strong> • Periode: {{ $tahunAjaranAktif->nama_tahun_ajaran }} ({{ $semesterAktif->nama_semester }})
                    </p>
                </div>
            </div>

            <form action="{{ route('guru.nilai.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_kelas" value="{{ $selectedKelas->id }}">
                <input type="hidden" name="id_mapel" value="{{ $selectedMapel->id }}">
                <input type="hidden" name="jenis_penilaian" value="{{ $jenisPenilaian }}">
                <input type="hidden" name="id_tahun_ajaran" value="{{ $tahunAjaranAktif->id }}">
                <input type="hidden" name="id_semester" value="{{ $semesterAktif->id }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">No.</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">NIS</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Siswa</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Jenis</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nilai (0–100)</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Waktu Input/Ubah Nilai</th>
                                <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($rows as $row)
                                @php $siswa = $row['siswa']; @endphp
                                <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                                    <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $siswa->nis }}</td>
                                    <td class="px-4 py-3 font-body text-body-md font-medium text-light-on-surface">{{ $siswa->nama }}</td>
                                    <td class="px-4 py-3 font-label text-label-md text-light-on-surface">{{ $jenisPenilaian }}</td>
                                    <td class="px-4 py-3">
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                            name="nilai[{{ $siswa->id }}]"
                                            value="{{ old("nilai.{$siswa->id}", $row['nilai']) }}"
                                            placeholder="0–100"
                                            aria-label="Nilai {{ $siswa->nama }}"
                                            class="w-28 px-3 py-1.5 bg-light-surface-container-lowest border border-light-outline-variant rounded font-mono text-mono-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                                        >
                                    </td>
                                    <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                        {{ $row['waktu'] ? $row['waktu']->format('Y-m-d H:i:s') : 'Belum diinput' }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            type="submit"
                                            name="single_siswa_id"
                                            value="{{ $siswa->id }}"
                                            class="px-3.5 py-1.5 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container"
                                        >
                                            <span>{{ $row['detail'] ? 'Simpan Perubahan' : 'Simpan Nilai' }}</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Data siswa aktif tidak ditemukan pada kelas ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($rows->isNotEmpty())
                    <div class="p-5 border-t border-light-outline-variant flex items-center justify-end gap-3">
                        <a href="{{ route('guru.nilai.index', ['id_kelas' => $selectedKelas->id, 'id_mapel' => $selectedMapel->id, 'jenis_penilaian' => $jenisPenilaian]) }}" class="px-5 py-2.5 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                            <span>Batal</span>
                        </a>
                        <button type="submit" class="px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                            <span>Simpan Nilai (Catat Audit Log)</span>
                        </button>
                    </div>
                @endif
            </form>
        </section>
    @else
        <div class="px-5 py-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-lg text-center font-body text-body-md text-light-on-surface-variant">
            Data tidak ditemukan. Anda belum memiliki penugasan kelas/mata pelajaran.
        </div>
    @endif
@endsection
