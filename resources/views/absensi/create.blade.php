@extends('layouts.app')

@section('title', 'Tambah Absensi Siswa')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Tambah Absensi Siswa</h1>
            <p class="text-gray-600 dark:text-gray-400">Input data kehadiran siswa</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('absensi.kelas-absensi') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-list-alt mr-2"></i>
                Absensi Per Kelas
            </a>
            <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('absensi.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                        <input type="date" 
                               id="tanggal" 
                               name="tanggal" 
                               value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                               required
                               max="{{ now()->format('Y-m-d') }}"
                               onchange="updateHari(this.value)"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('tanggal')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="hari" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Hari <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-day text-gray-400"></i>
                        </div>
                        <select id="hari" 
                                name="hari" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Hari</option>
                            @foreach(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'] as $h)
                                <option value="{{ $h }}" {{ old('hari') == $h ? 'selected' : '' }}>
                                    {{ ucfirst($h) }}
                                </option>
                            @endforeach
                        </select>
                        @error('hari')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="kelas_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Kelas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <select id="kelas_id" 
                                name="kelas_id" 
                                required
                                onchange="loadSiswa(this.value)"
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->kode_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div id="siswa-list" class="hidden">
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Daftar Siswa</h3>

                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 mb-4">
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-3">Quick Actions</h4>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="setAllStatus('hadir')" class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
                                <i class="fas fa-check mr-1"></i>Semua Hadir
                            </button>
                            <button type="button" onclick="setAllStatus('alpa')" class="px-3 py-1 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                                <i class="fas fa-times mr-1"></i>Semua Alpa
                            </button>
                            <button type="button" onclick="clearAllKeterangan()" class="px-3 py-1 bg-gray-600 text-white rounded-lg text-sm hover:bg-gray-700">
                                <i class="fas fa-eraser mr-1"></i>Hapus Keterangan
                            </button>
                            <button type="button" onclick="fillCurrentTime()" class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                                <i class="fas fa-clock mr-1"></i>Jam Sekarang
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        No
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        NIS
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Nama Siswa
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Status Kehadiran
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Keterangan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Jam Masuk
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Jam Keluar
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="siswa-tbody" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('absensi.index') }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Absensi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let currentSiswaData = [];

function updateHari(tanggal) {
    if (tanggal) {
        const date = new Date(tanggal);
        const days = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        const hari = days[date.getDay()];
        document.getElementById('hari').value = hari;
    }
}

function loadSiswa(kelasId) {
    const siswaList = document.getElementById('siswa-list');
    const tbody = document.getElementById('siswa-tbody');

    if (!kelasId) {
        siswaList.classList.add('hidden');
        return;
    }

    fetch(`/absensi/api/kelas/${kelasId}/siswa`)
        .then(response => response.json())
        .then(result => {
            console.log('API Response:', result);

            if (!result.success) {
                throw new Error(result.message);
            }

            const data = result.data;
            currentSiswaData = data;
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada siswa di kelas ini
                        </td>
                    </tr>
                `;
            } else {
                data.forEach((siswa, index) => {
                    const row = `
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                ${index + 1}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                ${siswa.nis}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    ${siswa.nama}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    ${siswa.jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="hidden" name="siswa_absensi[${siswa.id}][siswa_id]" value="${siswa.id}">
                                <select name="siswa_absensi[${siswa.id}][status_kehadiran]" 
                                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        onchange="toggleKeterangan(${siswa.id}, this.value)">
                                    <option value="hadir">Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="alpa">Alpa</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="text" 
                                       name="siswa_absensi[${siswa.id}][keterangan]" 
                                       placeholder="Keterangan (opsional)"
                                       maxlength="200"
                                       id="keterangan-${siswa.id}"
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="time" 
                                       name="siswa_absensi[${siswa.id}][jam_masuk]" 
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="time" 
                                       name="siswa_absensi[${siswa.id}][jam_keluar]" 
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
            }

            siswaList.classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-red-500">
                        Gagal memuat data siswa: ${error.message}
                    </td>
                </tr>
            `;
            siswaList.classList.remove('hidden');
        });
}

function toggleKeterangan(siswaId, status) {
    const keteranganField = document.getElementById(`keterangan-${siswaId}`);
    if (status === 'hadir') {
        keteranganField.value = '';
        keteranganField.disabled = true;
        keteranganField.classList.add('bg-gray-100', 'dark:bg-gray-600');
    } else {
        keteranganField.disabled = false;
        keteranganField.classList.remove('bg-gray-100', 'dark:bg-gray-600');
        if (!keteranganField.value) {
            if (status === 'izin') {
                keteranganField.value = 'Izin';
            } else if (status === 'sakit') {
                keteranganField.value = 'Sakit';
            } else if (status === 'alpa') {
                keteranganField.value = 'Tanpa keterangan';
            }
        }
    }
}

function setAllStatus(status) {
    const selects = document.querySelectorAll('select[name^="siswa_absensi"][name$="[status_kehadiran]"]');
    selects.forEach(select => {
        select.value = status;
        const siswaId = select.name.match(/\[(\d+)\]/)[1];
        toggleKeterangan(siswaId, status);
    });
}

function clearAllKeterangan() {
    const inputs = document.querySelectorAll('input[name^="siswa_absensi"][name$="[keterangan]"]');
    inputs.forEach(input => {
        input.value = '';
    });
}

function fillCurrentTime() {
    const now = new Date();
    const currentTime = now.toTimeString().slice(0, 5);

    const jamMasukInputs = document.querySelectorAll('input[name^="siswa_absensi"][name$="[jam_masuk]"]');
    jamMasukInputs.forEach(input => {
        if (!input.value) {
            input.value = currentTime;
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateHari('{{ old('tanggal', now()->format('Y-m-d')) }}');

    // Load siswa if kelas is already selected
    const kelasId = '{{ old('kelas_id') }}';
    if (kelasId) {
        loadSiswa(kelasId);
    }
});
</script>
@endpush
@endsection
