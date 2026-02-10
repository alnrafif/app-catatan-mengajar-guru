@extends('layouts.app')

@section('title', 'Absensi Kelas ' . $kelas->nama_kelas)

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Absensi Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-gray-600 dark:text-gray-400">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</p>
        </div>

        <div class="flex space-x-2">
            <form method="GET" class="flex items-center space-x-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" 
                       class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-calendar mr-2"></i>Pilih Tanggal
                </button>
            </form>
            <a href="{{ route('absensi.kelas-absensi') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('absensi.store') }}" method="POST" class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="mb-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Daftar Siswa</h3>
                <div class="flex space-x-4 text-sm">
                    <span class="text-green-600 dark:text-green-400">
                        <i class="fas fa-circle"></i> Hadir
                    </span>
                    <span class="text-blue-600 dark:text-blue-400">
                        <i class="fas fa-circle"></i> Izin
                    </span>
                    <span class="text-yellow-600 dark:text-yellow-400">
                        <i class="fas fa-circle"></i> Sakit
                    </span>
                    <span class="text-red-600 dark:text-red-400">
                        <i class="fas fa-circle"></i> Alpa
                    </span>
                </div>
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
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($kelas->siswas as $index => $siswa)
                    @php
                        $existingAbsensi = $existingAbsensi[$siswa->id] ?? null;
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            {{ $siswa->nis }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $siswa->nama }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="hidden" name="siswa_absensi[{{ $siswa->id }}][siswa_id]" value="{{ $siswa->id }}">
                            <select name="siswa_absensi[{{ $siswa->id }}][status_kehadiran]" 
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    onchange="toggleKeterangan({{ $siswa->id }}, this.value)">
                                @foreach($statusKehadiran as $status)
                                    <option value="{{ $status }}" 
                                            {{ $existingAbsensi && $existingAbsensi->status_kehadiran == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="text" 
                                   name="siswa_absensi[{{ $siswa->id }}][keterangan]" 
                                   value="{{ $existingAbsensi ? $existingAbsensi->keterangan : '' }}"
                                   placeholder="Keterangan (opsional)"
                                   maxlength="200"
                                   id="keterangan-{{ $siswa->id }}"
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="time" 
                                   name="siswa_absensi[{{ $siswa->id }}][jam_masuk]" 
                                   value="{{ $existingAbsensi ? $existingAbsensi->jam_masuk : '' }}"
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="time" 
                                   name="siswa_absensi[{{ $siswa->id }}][jam_keluar]" 
                                   value="{{ $existingAbsensi ? $existingAbsensi->jam_keluar : '' }}"
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('absensi.kelas-absensi') }}" 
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

    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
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
</div>

@push('scripts')
<script>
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
            // Auto-fill keterangan based on status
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
    // Set initial state for keterangan fields
    const selects = document.querySelectorAll('select[name^="siswa_absensi"][name$="[status_kehadiran]"]');
    selects.forEach(select => {
        const siswaId = select.name.match(/\[(\d+)\]/)[1];
        toggleKeterangan(siswaId, select.value);
    });
});
</script>
@endpush
@endsection
