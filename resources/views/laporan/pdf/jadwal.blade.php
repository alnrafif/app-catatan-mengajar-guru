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
            font-size: 9px;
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
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-aktif {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-selesai {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .badge-batal {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .day-header {
            background-color: #4f46e5 !important;
            color: white !important;
            text-align: center !important;
            font-size: 10px !important;
            font-weight: bold !important;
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
            <div class="summary-label">Total Jadwal:</div>
            <div class="summary-value">{{ $total }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Per Semester:</div>
            <div class="summary-value">
                @php
                    $ganjil = $jadwals->where('semester', 'ganjil')->count();
                    $genap = $jadwals->where('semester', 'genap')->count();
                @endphp
                Ganjil: {{ $ganjil }} | Genap: {{ $genap }}
            </div>
        </div>
    </div>

    @php
        $hariGroups = $jadwals->groupBy('hari');
        $hariLabels = [
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu'
        ];
    @endphp

    @foreach($hariGroups as $hari => $jadwalHari)
    <div style="margin-bottom: 30px;">
        <h3 style="background-color: #4f46e5; color: white; padding: 8px; border-radius: 5px; font-size: 12px;">
            {{ $hariLabels[$hari] ?? ucfirst($hari) }}
        </h3>
        
        <table class="main-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kelas</th>
                    <th width="20%">Mata Pelajaran</th>
                    <th width="15%">Guru Pengajar</th>
                    <th width="15%">Jam</th>
                    <th width="15%">Ruangan</th>
                    <th width="15%">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwalHari as $index => $jadwal)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td>
                        @if($jadwal->kelas)
                            {{ $jadwal->kelas->nama_kelas }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($jadwal->mataPelajaran)
                            {{ $jadwal->mataPelajaran->nama_mapel }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($jadwal->guru)
                            {{ $jadwal->guru->nama }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                    </td>
                    <td>{{ $jadwal->ruangan }}</td>
                    <td align="center">
                        @if($jadwal->status == 'aktif')
                            <span class="badge badge-aktif">AKTIF</span>
                        @elseif($jadwal->status == 'selesai')
                            <span class="badge badge-selesai">SELESAI</span>
                        @else
                            <span class="badge badge-batal">BATAL</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    <div class="footer">
        Halaman 1 dari 1 • Dicetak oleh: Administrator • {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>