<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Siswa — {{ $raporData['siswa']->nama }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0B1C30;
            margin: 28px;
            line-height: 1.5;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #00236F;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop h1 {
            margin: 0;
            font-size: 16px;
            color: #00236F;
            text-transform: uppercase;
        }
        .kop h2 {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: normal;
            color: #0B1C30;
        }
        .kop p {
            margin: 2px 0 0;
            font-size: 10px;
            color: #444651;
        }
        .judul-rapor {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 12px 0 14px;
            color: #00236F;
        }
        .identitas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .identitas td {
            padding: 3px 6px;
            font-size: 10.5px;
        }
        .identitas td.lbl {
            width: 130px;
            font-weight: bold;
            color: #444651;
        }
        table.nilai {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.nilai th,
        table.nilai td {
            border: 1px solid #757682;
            padding: 7px 9px;
            font-size: 10.5px;
        }
        table.nilai th {
            background-color: #EFF4FF;
            color: #00236F;
            font-weight: bold;
            text-align: left;
        }
        table.nilai th.center,
        table.nilai td.center {
            text-align: center;
        }
        table.nilai tfoot td {
            background-color: #F8F9FF;
            font-weight: bold;
        }
        .catatan {
            margin-top: 14px;
            border: 1px solid #C5C5D3;
            padding: 10px 12px;
            background-color: #F8F9FF;
            font-size: 10.5px;
        }
        .ttd {
            width: 100%;
            margin-top: 32px;
            border-collapse: collapse;
        }
        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 10.5px;
        }
        .ttd .space {
            height: 60px;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Sekolah Dasar Negeri Pustaka Nusantara</h1>
        <h2>Laporan Hasil Belajar Peserta Didik (Rapor)</h2>
        <p>Jl. Pendidikan Nusantara No. 1 • Tahun Ajaran {{ $tahunAjaran->nama_tahun_ajaran }} • Semester {{ $semester->nama_semester }}</p>
    </div>

    <div class="judul-rapor">Laporan Capaian Kompetensi Siswa</div>

    <table class="identitas">
        <tr>
            <td class="lbl">Nama Peserta Didik</td>
            <td>: <strong>{{ $raporData['siswa']->nama }}</strong></td>
            <td class="lbl">Kelas</td>
            <td>: {{ $raporData['siswa']->kelas?->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">NIS / NISN</td>
            <td>: {{ $raporData['siswa']->nis }} / {{ $raporData['siswa']->nisn }}</td>
            <td class="lbl">Tahun Ajaran</td>
            <td>: {{ $tahunAjaran->nama_tahun_ajaran }}</td>
        </tr>
        <tr>
            <td class="lbl">Jenis Kelamin</td>
            <td>: {{ $raporData['siswa']->jenis_kelamin }}</td>
            <td class="lbl">Semester</td>
            <td>: {{ $semester->nama_semester }}</td>
        </tr>
    </table>

    <table class="nilai">
        <thead>
            <tr>
                <th class="center" style="width: 34px;">No</th>
                <th style="width: 75px;">Kode</th>
                <th>Mata Pelajaran</th>
                <th class="center" style="width: 55px;">KKM</th>
                <th class="center" style="width: 80px;">Nilai Akhir</th>
                <th class="center" style="width: 65px;">Predikat</th>
                <th style="width: 95px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($raporData['items'] as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $item['kode_mapel'] }}</td>
                    <td>{{ $item['nama_mapel'] }}</td>
                    <td class="center">{{ $item['kkm'] }}</td>
                    <td class="center"><strong>{{ $item['nilai_akhir'] !== null ? number_format($item['nilai_akhir'], 2) : '-' }}</strong></td>
                    <td class="center"><strong>{{ $item['predikat'] }}</strong></td>
                    <td>{{ $item['keterangan'] }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align: right;">Rata-rata Nilai Keseluruhan</td>
                <td class="center">{{ $raporData['rata_rata'] !== null ? number_format($raporData['rata_rata'], 2) : '-' }}</td>
                <td class="center">{{ \App\Services\PenilaianReportService::predikat($raporData['rata_rata']) }}</td>
                <td>{{ $raporData['lengkap'] ? 'Lengkap' : 'Belum Lengkap' }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="catatan">
        <strong>Skala Predikat (KKM 75):</strong> A (90–100: Sangat Baik) • B (80–89: Baik) • C (75–79: Cukup) • D (&lt;75: Perlu Bimbingan).
        <br>
        <strong>Tanggal Cetak:</strong> {{ $rapor->tanggal_cetak->format('d F Y, H:i') }}
    </div>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Sekolah
                <div class="space"></div>
                <strong>______________________________</strong><br>
                NIP. -
            </td>
            <td>
                Jakarta, {{ $rapor->tanggal_cetak->format('d F Y') }}<br>
                Wali Kelas {{ $raporData['siswa']->kelas?->nama_kelas ?? '' }}
                <div class="space"></div>
                <strong>{{ $waliKelas?->nama ?? '______________________________' }}</strong><br>
                NIP. {{ $waliKelas?->nip_nuptk ?? '-' }}
            </td>
        </tr>
    </table>
</body>
</html>
