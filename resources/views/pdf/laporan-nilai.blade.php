<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Nilai Siswa' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0B1C30;
            margin: 24px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2px solid #00236F;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #00236F;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 11px;
            color: #444651;
        }
        .meta {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .meta td {
            padding: 3px 6px;
            font-size: 10.5px;
        }
        .meta td.label {
            width: 140px;
            font-weight: bold;
            color: #444651;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.data th,
        table.data td {
            border: 1px solid #C5C5D3;
            padding: 6px 8px;
            font-size: 10px;
        }
        table.data th {
            background-color: #EFF4FF;
            color: #00236F;
            font-weight: bold;
            text-align: left;
        }
        table.data th.num,
        table.data td.num {
            text-align: right;
        }
        table.data tfoot td {
            background-color: #F8F9FF;
            font-weight: bold;
        }
        .badge-tuntas {
            color: #0F766E;
            font-weight: bold;
        }
        .badge-belum {
            color: #BF0715;
            font-weight: bold;
        }
        .footer {
            margin-top: 24px;
            font-size: 10px;
            color: #444651;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SD Negeri Pustaka Nusantara — Sistem Informasi Nilai Siswa</h1>
        <p>{{ $judul ?? 'Laporan Rekapitulasi Nilai Siswa' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td class="label">Tahun Ajaran</td>
            <td>: {{ $tahunAjaran?->nama_tahun_ajaran ?? '-' }}</td>
            <td class="label">Semester</td>
            <td>: {{ $semester?->nama_semester ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Cakupan Laporan</td>
            <td>: {{ $cakupan ?? 'Semua Data' }}</td>
            <td class="label">Tanggal Ekspor</td>
            <td>: {{ now()->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Mata Pelajaran</th>
                <th class="num">Harian</th>
                <th class="num">UTS</th>
                <th class="num">UAS</th>
                <th class="num">Nilai Akhir</th>
                <th>Predikat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['nis'] }}</td>
                    <td>{{ $row['nama_siswa'] }}</td>
                    <td>{{ $row['nama_kelas'] }}</td>
                    <td>{{ $row['nama_mapel'] }}</td>
                    <td class="num">{{ $row['harian'] !== null ? number_format($row['harian'], 2) : '-' }}</td>
                    <td class="num">{{ $row['uts'] !== null ? number_format($row['uts'], 2) : '-' }}</td>
                    <td class="num">{{ $row['uas'] !== null ? number_format($row['uas'], 2) : '-' }}</td>
                    <td class="num"><strong>{{ $row['nilai_akhir'] !== null ? number_format($row['nilai_akhir'], 2) : '-' }}</strong></td>
                    <td>{{ $row['predikat'] }}</td>
                    <td class="{{ $row['keterangan'] === 'Tuntas' ? 'badge-tuntas' : 'badge-belum' }}">{{ $row['keterangan'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 14px;">Data nilai tidak ditemukan untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($rows->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align: right;">Rata-rata:</td>
                    <td class="num">{{ $summary['avg_harian'] !== null ? number_format($summary['avg_harian'], 2) : '-' }}</td>
                    <td class="num">{{ $summary['avg_uts'] !== null ? number_format($summary['avg_uts'], 2) : '-' }}</td>
                    <td class="num">{{ $summary['avg_uas'] !== null ? number_format($summary['avg_uas'], 2) : '-' }}</td>
                    <td class="num">{{ $summary['avg_akhir'] !== null ? number_format($summary['avg_akhir'], 2) : '-' }}</td>
                    <td colspan="2">{{ $summary['total_tuntas'] }}/{{ $summary['total_rows'] }} Tuntas</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        Dicetak oleh: {{ $pencetak ?? 'Sistem' }} • KKM Sekolah: {{ \App\Services\PenilaianReportService::KKM }}
    </div>
</body>
</html>
