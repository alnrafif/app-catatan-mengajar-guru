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
        .progress-bar {
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 4px;
            margin-top: 3px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background-color: #10b981;
            border-radius: 4px;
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
            <div class="summary-label">Total Kelas:</div>
            <div class="summary-value">{{ $total }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Total Siswa:</div>
            <div class="summary-value">{{ $total_siswa ?? 0 }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Rata-rata per Kelas:</div>
            <div class="summary-value">{{ $total > 0 ? round(($total_siswa ?? 0) / $total, 1) : 0 }}</div>
        </div>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Kode Kelas</th>
                <th>Tingkat</th>
                <th>Jurusan</th>
                <th>Kapasitas</th>
                <th>Jumlah Siswa</th>
                <th>Persentase</th>
                <th>Wali Kelas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kelas as $index => $k)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $k->nama_kelas }}</td>
                <td>{{ $k->kode_kelas }}</td>
                <td>{{ $k->tingkat }}</td>
                <td>{{ $k->jurusan }}</td>
                <td>{{ $k->kapasitas }}</td>
                <td>{{ $k->siswas ? $k->siswas->count() : 0 }}</td>
                <td>
                    {{ $k->kapasitas > 0 ? round(($k->siswas ? $k->siswas->count() : 0) / $k->kapasitas * 100, 1) : 0 }}%
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $k->kapasitas > 0 ? min(($k->siswas ? $k->siswas->count() : 0) / $k->kapasitas * 100, 100) : 0 }}%"></div>
                    </div>
                </td>
                <td>{{ $k->guru ? $k->guru->nama : '-' }}</td>
                <td>{{ ucfirst($k->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center; padding: 20px;">
                    Tidak ada data kelas
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dicetak pada {{ $date }} - Halaman {PAGE_NUM} dari {PAGE_COUNT}</p>
    </div>
</body>
</html>
