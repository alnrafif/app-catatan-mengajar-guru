<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 100%;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        .info-item {
            text-align: center;
        }
        .info-item strong {
            display: block;
            color: #333;
            font-size: 18px;
        }
        .info-item span {
            color: #666;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .status-hadir { background-color: #d4edda; color: #155724; }
        .status-izin { background-color: #d1ecf1; color: #0c5460; }
        .status-sakit { background-color: #fff3cd; color: #856404; }
        .status-alpa { background-color: #f8d7da; color: #721c24; }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LAPORAN ABSENSI SISWA</h1>
            <p>Sistem Informasi Manajemen Sekolah</p>
            <p>{{ now()->format('d F Y') }}</p>
        </div>

        <div class="info">
            <div class="info-item">
                <strong>{{ $absensis->count() }}</strong>
                <span>Total Data</span>
            </div>
            <div class="info-item">
                <strong>{{ $absensis->where('status_kehadiran', 'hadir')->count() }}</strong>
                <span>Hadir</span>
            </div>
            <div class="info-item">
                <strong>{{ $absensis->where('status_kehadiran', 'izin')->count() }}</strong>
                <span>Izin</span>
            </div>
            <div class="info-item">
                <strong>{{ $absensis->where('status_kehadiran', 'sakit')->count() }}</strong>
                <span>Sakit</span>
            </div>
            <div class="info-item">
                <strong>{{ $absensis->where('status_kehadiran', 'alpa')->count() }}</strong>
                <span>Alpa</span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status Kehadiran</th>
                    <th>Keterangan</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Guru</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absensis as $index => $absensi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($absensi->hari) }}</td>
                    <td>{{ $absensi->siswa->nis }}</td>
                    <td>{{ $absensi->siswa->nama }}</td>
                    <td>{{ $absensi->kelas->nama_kelas }}</td>
                    <td class="status-{{ $absensi->status_kehadiran }}">
                        {{ ucfirst($absensi->status_kehadiran) }}
                    </td>
                    <td>{{ $absensi->keterangan ?? '-' }}</td>
                    <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                    <td>{{ $absensi->jam_keluar ?? '-' }}</td>
                    <td>{{ $absensi->guru ? $absensi->guru->nama : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>Laporan ini dicetak pada {{ now()->format('d F Y H:i:s') }}</p>
            <p>Halaman {PAGE_NUM} dari {PAGE_COUNT}</p>
        </div>
    </div>
</body>
</html>
