<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Absensi</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 16px;
        }

        .title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .meta {
            font-size: 12px;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
            font-weight: 700;
        }

        .text-center {
            text-align: center;
        }

        .muted {
            color: #6b7280;
            font-size: 11px;
            margin-top: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Laporan Absensi</div>
        <div class="meta">Periode: {{ $periode }}</div>
        @if (!empty($divisi))
            <div class="meta">Divisi: {{ $divisi }}</div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Divisi</th>
                <th class="text-center">Hadir</th>
                <th class="text-center">Terlambat</th>
                <th class="text-center">Izin</th>
                <th class="text-center">Alfa</th>
                <th class="text-center">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $row)
                <tr>
                    <td>{{ $row['nik'] }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['divisi'] }}</td>
                    <td class="text-center">{{ $row['hadir'] }}</td>
                    <td class="text-center">{{ $row['terlambat'] }}</td>
                    <td class="text-center">{{ $row['izin'] }}</td>
                    <td class="text-center">{{ $row['alfa'] }}</td>
                    <td class="text-center">{{ $row['persen'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="muted">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
</body>

</html>
