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
            <div class="summary-label">Total Siswa:</div>
            <div class="summary-value">{{ $total }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Aktif:</div>
            <div class="summary-value">{{ $aktif ?? 0 }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Alumni:</div>
            <div class="summary-value">{{ $alumni ?? 0 }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Pindah:</div>
            <div class="summary-value">{{ $pindah ?? 0 }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Keluar:</div>
            <div class="summary-value">{{ $keluar ?? 0 }}</div>
        </div>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Kelas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $index => $siswa)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ $siswa->tempat_lahir }}</td>
                <td>{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d/m/Y') }}</td>
                <td>{{ $siswa->alamat }}</td>
                <td>{{ $siswa->telepon }}</td>
                <td>{{ $siswa->email }}</td>
                <td>{{ $siswa->kelas ? $siswa->kelas->nama_kelas : '-' }}</td>
                <td>{{ ucfirst($siswa->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="12" style="text-align: center; padding: 20px;">
                    Tidak ada data siswa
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
