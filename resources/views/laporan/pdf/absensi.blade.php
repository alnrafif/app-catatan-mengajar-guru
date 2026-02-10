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
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .status-hadir {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-sakit {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-izin {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-alpa {
            background-color: #fee2e2;
            color: #991b1b;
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
            <div class="summary-label">Total Absensi:</div>
            <div class="summary-value">{{ $absensis->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Hadir:</div>
            <div class="summary-value">{{ $absensis->where('status_kehadiran', 'hadir')->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Sakit:</div>
            <div class="summary-value">{{ $absensis->where('status_kehadiran', 'sakit')->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Izin:</div>
            <div class="summary-value">{{ $absensis->where('status_kehadiran', 'izin')->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Alpa:</div>
            <div class="summary-value">{{ $absensis->where('status_kehadiran', 'alpa')->count() }}</div>
        </div>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Nama Siswa</th>
                <th width="15%">Kelas</th>
                <th width="15%">Guru</th>
                <th width="10%">Status</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $index => $absen)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($absen->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $absen->siswa->nama ?? '-' }}</td>
                <td>{{ $absen->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $absen->guru->nama ?? '-' }}</td>
                <td align="center">
                    <span class="status-badge status-{{ $absen->status_kehadiran }}">
                        {{ ucfirst($absen->status_kehadiran) }}
                    </span>
                </td>
                <td>{{ $absen->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Halaman 1 dari 1 • Dicetak oleh: Administrator • {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>
