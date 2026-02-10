<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
            color: #333;
        }
        .header .subtitle {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }
        .main-table th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            color: #333;
        }
        .main-table td {
            border: 1px solid #ddd;
            padding: 6px;
            vertical-align: top;
        }
        .main-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        .summary {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .summary-item {
            display: inline-block;
            margin-right: 30px;
            font-size: 11px;
        }
        .summary-value {
            font-weight: bold;
            font-size: 16px;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $title }}</h1>
        <div class="subtitle">
            SMA Negeri 1 Contoh - Sistem Informasi Sekolah<br>
            Dicetak pada: {{ $date }}
        </div>
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-label">Total Mata Pelajaran:</div>
            <div class="summary-value">{{ $total }}</div>
        </div>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Mapel</th>
                <th width="25%">Nama Mata Pelajaran</th>
                <th width="15%">Jurusan</th>
                <th width="10%">Tingkat</th>
                <th width="10%">Jam/Minggu</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mataPelajaran as $index => $mapel)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $mapel->kode_mapel }}</td>
                <td>{{ $mapel->nama_mapel }}</td>
                <td>{{ $mapel->jurusan ?? '-' }}</td>
                <td align="center">{{ $mapel->tingkat ?? '-' }}</td>
                <td align="center">{{ $mapel->jam_per_minggu ?? '-' }}</td>
                <td>{{ $mapel->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Halaman 1 dari 1 • Dicetak oleh: Administrator • {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>
