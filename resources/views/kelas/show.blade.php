@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Kelas</h1>
            <p class="text-gray-600 dark:text-gray-400">Informasi lengkap kelas {{ $kelas->nama_kelas }}</p>
        </div>

        <div class="flex space-x-2 mt-4 md:mt-0">
            <a href="{{ route('kelas.edit', $kelas) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('kelas.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-school text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Informasi Dasar</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kode Kelas</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $kelas->kode_kelas }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama Kelas</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $kelas->nama_kelas }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                    @php
                        $statusColors = [
                            'aktif' => 'green',
                            'non-aktif' => 'red'
                        ];
                    @endphp
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        bg-{{ $statusColors[$kelas->status] }}-100 dark:bg-{{ $statusColors[$kelas->status] }}-900/30 
                        text-{{ $statusColors[$kelas->status] }}-800 dark:text-{{ $statusColors[$kelas->status] }}-200">
                        {{ ucfirst($kelas->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Akademik</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tingkat</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-semibold">
                            {{ $kelas->tingkat }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jurusan</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $kelas->jurusan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Wali Kelas</p>
                    @if($kelas->guru)
                        <p class="font-medium text-gray-800 dark:text-white">{{ $kelas->guru->nama }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $kelas->guru->nip }}</p>
                    @else
                        <p class="text-sm text-gray-400 dark:text-gray-500 italic">Belum ada wali kelas</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Kapasitas</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Siswa</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $kelas->jumlah_siswa }} siswa</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kapasitas Maksimal</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $kelas->kapasitas }} siswa</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tersedia</p>
                    @php
                        $tersedia = $kelas->kapasitas - $kelas->jumlah_siswa;
                        $percentage = $kelas->kapasitas > 0 ? ($kelas->jumlah_siswa / $kelas->kapasitas) * 100 : 0;
                    @endphp
                    <p class="font-medium text-{{ $tersedia > 0 ? 'green' : 'red' }}-600 dark:text-{{ $tersedia > 0 ? 'green' : 'red' }}-400">
                        {{ $tersedia }} kursi
                    </p>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-2">
                        <div class="bg-{{ $percentage >= 90 ? 'red' : ($percentage >= 70 ? 'yellow' : 'green') }}-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cog text-orange-600 dark:text-orange-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Aksi</h3>
                </div>
            </div>
            <div class="space-y-3">
                <a href="{{ route('kelas.edit', $kelas) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Kelas
                </a>
                <button onclick="window.print()" class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-print mr-2"></i>
                    Cetak
                </button>
                @if($kelas->siswas()->count() == 0)
                    <form action="{{ route('kelas.destroy', $kelas) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" 
                                onclick="if(confirm('Apakah Anda yakin ingin menghapus kelas {{ $kelas->nama_kelas }}?')) this.form.submit()"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-trash mr-2"></i>
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg">

        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="flex -mb-px">
                <button onclick="showTab('siswa')" id="siswa-tab" class="tab-button px-6 py-3 border-b-2 border-blue-500 text-blue-600 dark:text-blue-400 font-medium">
                    <i class="fas fa-users mr-2"></i>
                    Data Siswa ({{ $siswas->total() }})
                </button>
                <button onclick="showTab('jadwal')" id="jadwal-tab" class="tab-button px-6 py-3 border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 font-medium">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Jadwal Pelajaran ({{ $jadwals->count() }})
                </button>
            </nav>
        </div>

        <div class="p-6">

            <div id="siswa-content" class="tab-content">
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Daftar Siswa</h3>
                    <a href="{{ route('siswa.create', ['kelas_id' => $kelas->id]) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-user-plus mr-2"></i>
                        Tambah Siswa
                    </a>
                </div>

                @if($siswas->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">NIS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jenis Kelamin</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($siswas as $siswa)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $siswa->nis }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $siswa->nama }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                bg-{{ $siswa->status == 'aktif' ? 'green' : 'red' }}-100 
                                                text-{{ $siswa->status == 'aktif' ? 'green' : 'red' }}-800">
                                                {{ ucfirst($siswa->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('siswa.show', $siswa) }}" class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($siswas->hasPages())
                        <div class="mt-4">
                            {{ $siswas->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-users text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada siswa di kelas ini</p>
                        <a href="{{ route('siswa.create', ['kelas_id' => $kelas->id]) }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-user-plus mr-2"></i>Tambah Siswa
                        </a>
                    </div>
                @endif
            </div>

            <div id="jadwal-content" class="tab-content hidden">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Jadwal Pelajaran</h3>
                </div>

                @if($jadwals->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($jadwals as $jadwal)
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-800 dark:text-white">{{ $jadwal->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</h4>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $jadwal->hari }}</span>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                    <p><i class="fas fa-clock mr-1"></i>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</p>
                                    <p><i class="fas fa-user mr-1"></i>{{ $jadwal->guru->nama ?? 'Guru' }}</p>
                                    <p><i class="fas fa-door-open mr-1"></i>{{ $jadwal->ruangan ?? 'Ruang' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada jadwal pelajaran untuk kelas ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    // Remove active state from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        button.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    });

    // Show selected tab content
    document.getElementById(tabName + '-content').classList.remove('hidden');

    // Add active state to selected tab
    const activeTab = document.getElementById(tabName + '-tab');
    activeTab.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    activeTab.classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
}
</script>
@endpush
@endsection
