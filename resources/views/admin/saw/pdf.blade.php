<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penilaian UKM Futsal — {{ $period->nama_periode }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #111312;
            margin: 0;
            padding: 18px 24px;
        }
        .header {
            border-bottom: 3px solid #15803d;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #111312;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #4b4f4a;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 10.5px;
        }
        .meta td {
            padding: 2px 6px 2px 0;
        }
        h2 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 14px 0 6px;
            color: #14532d;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data th, table.data td {
            border: 1px solid #cbd5d1;
            padding: 6px 8px;
            font-size: 10px;
        }
        table.data th {
            background-color: #eef5f0;
            color: #14532d;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.4px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .rank-1 { background-color: #f0f7f2; font-weight: bold; }
        .signatures {
            margin-top: 34px;
            width: 100%;
        }
        .signatures td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 10px;
        }
        .sig-space {
            height: 55px;
        }
        .footer-note {
            margin-top: 24px;
            font-size: 9px;
            color: #636661;
            border-top: 1px solid #e0e0da;
            padding-top: 6px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Hasil Penilaian Partisipasi Anggota</h1>
        <p>UKM Olahraga Cabang Futsal — UIN Prof. K.H. Saifuddin Zuhri Purwokerto</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Periode Penilaian</strong></td>
            <td>: {{ $period->nama_periode }} ({{ $period->tanggal_mulai->format('d/m/Y') }} – {{ $period->tanggal_selesai->format('d/m/Y') }})</td>
        </tr>
        <tr>
            <td><strong>Metode Perhitungan</strong></td>
            <td>: Simple Additive Weighting (SAW)</td>
        </tr>
        <tr>
            <td><strong>Tanggal Cetak</strong></td>
            <td>: {{ $printedAt }} WIB</td>
        </tr>
    </table>

    <h2>1. Bobot Kriteria Penilaian</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 12%;">Kode</th>
                <th>Nama Kriteria</th>
                <th style="width: 15%;" class="text-center">Tipe</th>
                <th style="width: 15%;" class="text-right">Bobot (w)</th>
                <th style="width: 15%;" class="text-right">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($computed['criteria'] as $c)
                <tr>
                    <td class="text-center"><strong>{{ $c->kode }}</strong></td>
                    <td>{{ $c->nama_kriteria }}</td>
                    <td class="text-center">{{ ucfirst($c->jenis) }}</td>
                    <td class="text-right">{{ number_format($c->bobot, 2) }}</td>
                    <td class="text-right">{{ number_format($c->bobot * 100, 0) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>2. Hasil Perangkingan Anggota</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 8%;" class="text-center">Rank</th>
                <th style="width: 17%;">NIM</th>
                <th>Nama Anggota</th>
                <th style="width: 12%;" class="text-center">Posisi</th>
                @foreach ($computed['criteria'] as $c)
                    <th style="width: 6%;" class="text-center">{{ $c->kode }}</th>
                @endforeach
                <th style="width: 13%;" class="text-right">Nilai (Vi)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($computed['results'] as $row)
                <tr class="{{ $row['peringkat'] === 1 ? 'rank-1' : '' }}">
                    <td class="text-center">{{ $row['peringkat'] }}</td>
                    <td>{{ $row['member']->nim }}</td>
                    <td>{{ $row['member']->nama }}</td>
                    <td class="text-center">{{ $row['member']->posisi }}</td>
                    @foreach ($computed['criteria'] as $c)
                        <td class="text-center">{{ rtrim(rtrim(number_format($row['scores'][$c->id] ?? 0, 2), '0'), '.') }}</td>
                    @endforeach
                    <td class="text-right"><strong>{{ number_format($row['total_nilai'], 4) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 5 + $computed['criteria']->count() }}" class="text-center">Belum ada data penilaian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>
                Mengetahui,<br>
                Pembina / Pelatih UKM Futsal
                <div class="sig-space"></div>
                <strong>( ________________________ )</strong>
            </td>
            <td>
                Purwokerto, {{ now()->format('d/m/Y') }}<br>
                Ketua UKM Futsal
                <div class="sig-space"></div>
                <strong>( ________________________ )</strong>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini dihasilkan secara otomatis oleh Sistem Penilaian Partisipasi Anggota UKM Futsal berbasis web menggunakan metode Simple Additive Weighting (SAW).
    </div>
</body>
</html>
