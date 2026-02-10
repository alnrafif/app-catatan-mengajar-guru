<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FiturAplikasiController extends Controller
{
    
    public function index()
    {
        $features = [

            [
                'title' => 'Manajemen Guru',
                'description' => 'Kelola data guru lengkap dengan foto, status, dan user account.',
                'icon' => 'fas fa-chalkboard-teacher',
                'color' => 'blue',
                'featured' => true,
                'category' => 'Manajemen Data',
                'details' => [
                    'Tambah, edit, hapus data guru',
                    'Upload foto guru',
                    'Manajemen status (aktif/cuti/non-aktif)',
                    'Generate user account otomatis',
                    'Export data guru ke Excel/PDF',
                    'Import data dari Excel',
                    'Assign guru ke kelas sebagai wali'
                ],
                'routes' => ['guru.index', 'guru.create', 'guru.edit'],
                'permissions' => ['data_guru']
            ],
            [
                'title' => 'Manajemen Siswa',
                'description' => 'Kelola data siswa lengkap dengan foto, NIS, dan informasi kelas.',
                'icon' => 'fas fa-user-graduate',
                'color' => 'green',
                'featured' => true,
                'category' => 'Manajemen Data',
                'details' => [
                    'Tambah, edit, hapus data siswa',
                    'Upload foto siswa',
                    'Generate NIS otomatis',
                    'Assign siswa ke kelas',
                    'Export data siswa ke Excel/PDF',
                    'Import data dari Excel',
                    'Filter by kelas/status'
                ],
                'routes' => ['siswa.index', 'siswa.create', 'siswa.edit'],
                'permissions' => ['data_siswa']
            ],
            [
                'title' => 'Manajemen Kelas',
                'description' => 'Kelola data kelas dan assign wali kelas serta siswa.',
                'icon' => 'fas fa-school',
                'color' => 'purple',
                'featured' => true,
                'category' => 'Manajemen Data',
                'details' => [
                    'Tambah, edit, hapus data kelas',
                    'Assign wali kelas',
                    'Manage siswa per kelas',
                    'Track kapasitas kelas',
                    'Export data kelas',
                    'View statistik kelas'
                ],
                'routes' => ['kelas.index', 'kelas.create', 'kelas.edit'],
                'permissions' => ['data_kelas']
            ],
            [
                'title' => 'Manajemen Akun',
                'description' => 'Kelola user accounts dengan role-based access control.',
                'icon' => 'fas fa-users-cog',
                'color' => 'indigo',
                'featured' => true,
                'category' => 'Manajemen Data',
                'details' => [
                    'Tambah, edit, hapus user accounts',
                    'Role management (admin/guru)',
                    'Permission-based access',
                    'Reset password user',
                    'Aktif/non-aktifkan akun',
                    'Sync dengan data guru/siswa',
                    'Bulk user operations'
                ],
                'routes' => ['users.index', 'users.create', 'users.edit'],
                'permissions' => ['manajemen_akun']
            ],

            [
                'title' => 'Jadwal Pelajaran',
                'description' => 'Sistem jadwal pelajaran otomatis dengan conflict detection.',
                'icon' => 'fas fa-calendar-alt',
                'color' => 'orange',
                'featured' => true,
                'category' => 'Akademik',
                'details' => [
                    'Generate jadwal otomatis',
                    'Manual jadwal creation',
                    'Conflict detection & resolution',
                    'Assign guru & mata pelajaran',
                    'View jadwal per kelas/hari',
                    'Print jadwal pelajaran',
                    'Export jadwal ke PDF'
                ],
                'routes' => ['jadwal.index', 'jadwal.create', 'jadwal.generate'],
                'permissions' => ['jadwal']
            ],
            [
                'title' => 'Mata Pelajaran',
                'description' => 'Kelola mata pelajaran dan kurikulum.',
                'icon' => 'fas fa-book',
                'color' => 'teal',
                'featured' => false,
                'category' => 'Akademik',
                'details' => [
                    'Tambah, edit, hapus mata pelajaran',
                    'Kode mata pelajaran',
                    'Kelompok mata pelajaran',
                    'Jam pelajaran per minggu',
                    'Kurikulum mapping',
                    'Export mata pelajaran'
                ],
                'routes' => ['mapel.index', 'mapel.create', 'mapel.edit'],
                'permissions' => ['mapel']
            ],
            [
                'title' => 'Kegiatan Mengajar',
                'description' => 'Catatan harian guru untuk setiap kegiatan pembelajaran.',
                'icon' => 'fas fa-clipboard-list',
                'color' => 'pink',
                'featured' => true,
                'category' => 'Akademik',
                'details' => [
                    'Catatan harian per kelas',
                    'Template kegiatan otomatis',
                    'Upload materi pembelajaran',
                    'Track progress pembelajaran',
                    'Histori kegiatan guru',
                    'Export catatan ke PDF',
                    'Filter by tanggal/kelas'
                ],
                'routes' => ['kegiatan.index', 'kegiatan.create', 'kegiatan.history'],
                'permissions' => ['kegiatan']
            ],

            [
                'title' => 'Absensi Siswa',
                'description' => 'Sistem absensi digital terintegrasi dengan jadwal.',
                'icon' => 'fas fa-user-check',
                'color' => 'yellow',
                'featured' => true,
                'category' => 'Monitoring',
                'details' => [
                    'Absensi harian otomatis',
                    'Input berdasarkan jadwal',
                    'Statistik kehadiran',
                    'Report absensi per periode',
                    'Export absensi ke PDF',
                    'Filter by kelas/tanggal',
                    'Rekap absensi bulanan'
                ],
                'routes' => ['absensi.index', 'absensi.create', 'absensi.export-pdf'],
                'permissions' => ['absensi']
            ],
            [
                'title' => 'Jadwal Saya',
                'description' => 'View jadwal mengajar personal untuk guru.',
                'icon' => 'fas fa-calendar-check',
                'color' => 'cyan',
                'featured' => false,
                'category' => 'Monitoring',
                'details' => [
                    'Jadwal personal guru',
                    'View kelas yang diajar',
                    'Histori mengajar',
                    'Filter by hari/semester',
                    'Print jadwal personal',
                    'Integration dengan kegiatan'
                ],
                'routes' => ['jadwal.my-schedule'],
                'permissions' => ['jadwal']
            ],

            [
                'title' => 'Laporan & Export',
                'description' => 'Generate laporan komprehensif dalam berbagai format.',
                'icon' => 'fas fa-file-export',
                'color' => 'red',
                'featured' => true,
                'category' => 'Laporan & Analitik',
                'details' => [
                    'Laporan data guru (PDF)',
                    'Laporan data siswa (PDF)',
                    'Laporan data kelas (PDF)',
                    'Laporan jadwal pelajaran',
                    'Export ke Excel/PDF',
                    'Custom report templates',
                    'Schedule report generation'
                ],
                'routes' => ['laporan.index', 'laporan.export'],
                'permissions' => []
            ],
            [
                'title' => 'Dashboard Analytics',
                'description' => 'Dashboard real-time dengan statistik lengkap.',
                'icon' => 'fas fa-chart-line',
                'color' => 'emerald',
                'featured' => false,
                'category' => 'Laporan & Analitik',
                'details' => [
                    'Statistik guru & siswa',
                    'Real-time system status',
                    'Storage monitoring',
                    'Activity tracking',
                    'Quick actions access',
                    'Visual data representation'
                ],
                'routes' => ['dashboard.admin', 'dashboard.guru'],
                'permissions' => ['dashboard']
            ],

            [
                'title' => 'Log Aktivitas',
                'description' => 'Audit trail lengkap untuk semua aktivitas sistem.',
                'icon' => 'fas fa-history',
                'color' => 'gray',
                'featured' => false,
                'category' => 'System & Security',
                'details' => [
                    'Log aktivitas pengguna',
                    'Track perubahan data',
                    'Filter by user/date/action',
                    'Export log data',
                    'Clear old logs',
                    'Security audit trail'
                ],
                'routes' => ['aktivitas.index', 'aktivitas.show'],
                'permissions' => []
            ],
            [
                'title' => 'System Logs',
                'description' => 'Monitoring dan troubleshooting sistem logs.',
                'icon' => 'fas fa-bug',
                'color' => 'slate',
                'featured' => false,
                'category' => 'System & Security',
                'details' => [
                    'Error logging system',
                    'Performance monitoring',
                    'System health check',
                    'Debug information',
                    'Log level filtering',
                    'Export system logs'
                ],
                'routes' => ['log-sistem.index', 'log-sistem.show'],
                'permissions' => []
            ],
            [
                'title' => 'Pengaturan Sistem',
                'description' => 'Konfigurasi sistem dan permission management.',
                'icon' => 'fas fa-cogs',
                'color' => 'dark',
                'featured' => false,
                'category' => 'System & Security',
                'details' => [
                    'Permission management',
                    'Role-based access control',
                    'System configuration',
                    'Feature toggles',
                    'Security settings',
                    'Backup configuration'
                ],
                'routes' => ['settings.index', 'settings.update'],
                'permissions' => ['pengaturan']
            ],

            [
                'title' => 'Profile Management',
                'description' => 'Personalized profile dengan avatar dan banner.',
                'icon' => 'fas fa-user-circle',
                'color' => 'violet',
                'featured' => false,
                'category' => 'User Experience',
                'details' => [
                    'Upload avatar & banner',
                    'Edit personal information',
                    'Change password',
                    'Profile customization',
                    'Activity history',
                    'Privacy settings'
                ],
                'routes' => ['users.profile', 'profile.edit'],
                'permissions' => []
            ],
            [
                'title' => 'Histori Aktivitas',
                'description' => 'View personal activity history dan progress.',
                'icon' => 'fas fa-clock-rotate-left',
                'color' => 'amber',
                'featured' => false,
                'category' => 'User Experience',
                'details' => [
                    'Personal activity log',
                    'Histori perubahan data',
                    'Progress tracking',
                    'Timeline view',
                    'Filter by date/type',
                    'Export personal history'
                ],
                'routes' => ['histori.index'],
                'permissions' => ['histori']
            ]
        ];

        $features = collect($features);

        $categories = [
            'Manajemen Data' => $features->where('category', 'Manajemen Data'),
            'Akademik' => $features->where('category', 'Akademik'),
            'Monitoring' => $features->where('category', 'Monitoring'),
            'Laporan & Analitik' => $features->where('category', 'Laporan & Analitik'),
            'System & Security' => $features->where('category', 'System & Security'),
            'User Experience' => $features->where('category', 'User Experience')
        ];

        return view('fitur-aplikasi.index', compact('features', 'categories'));
    }

    public static function getCategoryIcon($category)
    {
        $icons = [
            'Manajemen Data' => 'database',
            'Akademik' => 'graduation-cap',
            'Monitoring' => 'eye',
            'Laporan & Analitik' => 'chart-bar',
            'System & Security' => 'shield-alt',
            'User Experience' => 'user'
        ];
        return $icons[$category] ?? 'star';
    }
}
