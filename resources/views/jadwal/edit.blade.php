@extends('layouts.app')

@section('title', 'Edit Jadwal Pelajaran')

@push('styles')
<style>
.validation-success {
    background-color: #10b981;
    border: 1px solid #059669;
    color: white;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.validation-error {
    background-color: #ef4444;
    border: 1px solid #dc2626;
    color: white;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.validation-loading {
    background-color: #3b82f6;
    border: 1px solid #2563eb;
    color: white;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.conflict-item {
    background-color: rgba(255, 255, 255, 0.1);
    border-left: 4px solid #fbbf24;
    padding: 8px 12px;
    margin-bottom: 8px;
    border-radius: 0 4px 4px 0;
}

.conflict-icon {
    margin-right: 8px;
    color: #fbbf24;
}

.btn-danger {
    background-color: #ef4444 !important;
    border-color: #dc2626 !important;
}

.btn-primary {
    background-color: #3b82f6 !important;
    border-color: #2563eb !important;
}
</style>
@endpush

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Jadwal Pelajaran</h1>
            <p class="text-gray-600 dark:text-gray-400">Edit jadwal: {{ $jadwal->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }} - {{ $jadwal->kelas->nama_kelas ?? 'Kelas' }}</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('jadwal.show', $jadwal) }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-eye mr-2"></i>
                Lihat Detail
            </a>
            <a href="{{ route('jadwal.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('jadwal.update', $jadwal) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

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
                                onchange="updateGuruOptions()"
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id', $jadwal->kelas_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="mata_pelajaran_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-book text-gray-400"></i>
                        </div>
                        <select id="mata_pelajaran_id" 
                                name="mata_pelajaran_id" 
                                required
                                onchange="updateGuruOptions()"
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Mata Pelajaran</option>
                            @foreach($mapels as $mapel)
                                <option value="{{ $mapel->id }}" 
                                        data-bidang="{{ $mapel->kelompok ?? 'umum' }}"
                                        {{ old('mata_pelajaran_id', $jadwal->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                        @error('mata_pelajaran_id')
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
                            @foreach($hari as $h)
                                <option value="{{ $h }}" {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>
                                    {{ ucfirst($h) }}
                                </option>
                            @endforeach
                        </select>
                        @error('hari')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div>
                    <label for="jam_mulai" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jam Mulai <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-clock text-gray-400"></i>
                        </div>
                        <select id="jam_mulai" 
                                name="jam_mulai" 
                                value="{{ old('jam_mulai', $jadwal->jam_mulai) }}"
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Jam Mulai</option>
                            <option value="07:00" {{ old('jam_mulai', $jadwal->jam_mulai) == '07:00' ? 'selected' : '' }}>07:00</option>
                            <option value="07:45" {{ old('jam_mulai', $jadwal->jam_mulai) == '07:45' ? 'selected' : '' }}>07:45</option>
                            <option value="08:30" {{ old('jam_mulai', $jadwal->jam_mulai) == '08:30' ? 'selected' : '' }}>08:30</option>
                            <option value="09:30" {{ old('jam_mulai', $jadwal->jam_mulai) == '09:30' ? 'selected' : '' }}>09:30</option>
                            <option value="10:15" {{ old('jam_mulai', $jadwal->jam_mulai) == '10:15' ? 'selected' : '' }}>10:15</option>
                            <option value="11:00" {{ old('jam_mulai', $jadwal->jam_mulai) == '11:00' ? 'selected' : '' }}>11:00</option>
                            <option value="12:30" {{ old('jam_mulai', $jadwal->jam_mulai) == '12:30' ? 'selected' : '' }}>12:30</option>
                            <option value="13:15" {{ old('jam_mulai', $jadwal->jam_mulai) == '13:15' ? 'selected' : '' }}>13:15</option>
                            <option value="14:00" {{ old('jam_mulai', $jadwal->jam_mulai) == '14:00' ? 'selected' : '' }}>14:00</option>
                        </select>
                        @error('jam_mulai')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Durasi (menit)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hourglass-half text-gray-400"></i>
                        </div>
                        <select id="duration" name="duration" class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="30">30 menit</option>
                            <option value="45" selected>45 menit</option>
                            <option value="60">60 menit</option>
                            <option value="90">90 menit</option>
                            <option value="120">120 menit</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="jam_selesai" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jam Selesai <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-clock text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="jam_selesai" 
                               name="jam_selesai" 
                               value="{{ old('jam_selesai', $jadwal->jam_selesai) }}"
                               required
                               readonly
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <small class="text-gray-500 dark:text-gray-400">Jam selesai dihitung otomatis</small>
                        @error('jam_selesai')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="ruangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Ruangan <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-door-open text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="ruangan" 
                               name="ruangan" 
                               value="{{ old('ruangan', $jadwal->ruangan) }}"
                               required
                               maxlength="20"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Lab Komputer, R.301">
                        @error('ruangan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-1 gap-6">

                <div>
                    <label for="guru_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Guru Pengajar <span class="text-red-500">*</span>
                        <button type="button" onclick="autoAssignGuru()" class="ml-2 text-xs bg-purple-600 hover:bg-purple-700 text-white px-2 py-1 rounded">
                            <i class="fas fa-magic mr-1"></i>Auto Assign
                        </button>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-tie text-gray-400"></i>
                        </div>
                        <select id="guru_id" 
                                name="guru_id" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Guru</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" 
                                        data-bidang="{{ strtolower($guru->bidang_studi ?? '') }}"
                                        {{ old('guru_id', $jadwal->guru_id) == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }} - {{ $guru->bidang_studi }}
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        <i class="fas fa-info-circle mr-1"></i>
                        Gunakan "Auto Assign" untuk menempatkan guru sesuai bidang studi
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="semester" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Semester <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-alt text-gray-400"></i>
                        </div>
                        <select id="semester" 
                                name="semester" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Semester</option>
                            <option value="ganjil" {{ old('semester', $jadwal->semester) == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="genap" {{ old('semester', $jadwal->semester) == 'genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                        @error('semester')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tahun Ajaran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                        <input type="number" 
                               id="tahun_ajaran" 
                               name="tahun_ajaran" 
                               value="{{ old('tahun_ajaran', $jadwal->tahun_ajaran) }}"
                               required
                               min="2000"
                               max="{{ date('Y') + 1 }}"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: 2024">
                        @error('tahun_ajaran')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-info-circle text-gray-400"></i>
                        </div>
                        <select id="status" 
                                name="status" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Status</option>
                            <option value="aktif" {{ old('status', $jadwal->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status', $jadwal->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ old('status', $jadwal->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Informasi Jadwal Saat Ini</h4>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                            <p>Guru: <span class="font-semibold">{{ $jadwal->guru->nama ?? '-' }}</span></p>
                            <p>Ruangan: <span class="font-semibold">{{ $jadwal->ruangan }}</span></p>
                            <p>Waktu: <span class="font-semibold">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="validation-feedback" class="mt-4"></div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('jadwal.show', $jadwal) }}" 
                   class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Detail
                </a>
                <a href="{{ route('jadwal.index') }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="button" id="checkConflictsBtn" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i>
                    Cek Konflik
                </button>
                <button type="submit" id="submitBtn" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-calculate jam selesai
    function calculateJamSelesai() {
        const jamMulai = $('#jam_mulai').val();
        const duration = parseInt($('#duration').val()) || 45;

        if (jamMulai && duration) {
            const [hours, minutes] = jamMulai.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes + duration;
            const endHours = Math.floor(totalMinutes / 60);
            const endMinutes = totalMinutes % 60;

            const jamSelesai = `${String(endHours).padStart(2, '0')}:${String(endMinutes).padStart(2, '0')}`;
            $('#jam_selesai').val(jamSelesai);
        }
    }

    // Real-time conflict checking
    function checkConflicts() {
        const data = {
            guru_id: $('#guru_id').val(),
            kelas_id: $('#kelas_id').val(),
            ruangan: $('#ruangan').val(),
            hari: $('#hari').val(),
            jam_mulai: $('#jam_mulai').val(),
            jam_selesai: $('#jam_selesai').val(),
            exclude_id: '{{ $jadwal->id }}'
        };

        if (!data.guru_id || !data.kelas_id || !data.hari || !data.jam_mulai) {
            $('#validation-feedback').html('');
            return;
        }

        // Show loading
        $('#validation-feedback').html(`
            <div class="validation-loading">
                <i class="fas fa-spinner fa-spin"></i>
                <strong>Memeriksa konflik...</strong>
            </div>
        `);

        $.ajax({
            url: '{{ route("jadwal.check-conflicts") }}',
            method: 'POST',
            data: data,
            success: function(response) {
                if (response.is_safe) {
                    $('#validation-feedback').html(`
                        <div class="validation-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Aman!</strong> Tidak ada konflik jadwal.
                        </div>
                    `);
                    $('#submitBtn').prop('disabled', false).removeClass('btn-danger').addClass('btn-primary');
                } else {
                    let html = '<div class="validation-error">';
                    html += '<h5><i class="fas fa-exclamation-triangle"></i> Konflik Terdeteksi:</h5>';

                    response.conflicts.forEach(function(conflict) {
                        const icon = conflict.type === 'guru' ? 'fa-user-tie' : 
                                     conflict.type === 'kelas' ? 'fa-school' : 
                                     'fa-door-closed';
                        html += `
                            <div class="conflict-item mb-2">
                                <div class="d-flex align-items-center">
                                    <span class="conflict-icon me-2">
                                        <i class="fas ${icon}"></i>
                                    </span>
                                    <div>
                                        <strong>${conflict.message}</strong>
                                        ${conflict.details ? '<ul class="mt-2 mb-0"><li>' + conflict.details.join('</li><li>') + '</li></ul>' : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    html += '</div>';
                    $('#validation-feedback').html(html);
                    $('#submitBtn').prop('disabled', true).removeClass('btn-primary').addClass('btn-danger');
                }
            },
            error: function() {
                $('#validation-feedback').html(`
                    <div class="validation-error">
                        <i class="fas fa-exclamation-triangle"></i>
                        Gagal memeriksa konflik. Silakan coba lagi.
                    </div>
                `);
            }
        });
    }

    // Event listeners
    $('#duration, #jam_mulai').on('change', calculateJamSelesai);
    $('#hari, #jam_mulai, #duration, #guru_id, #kelas_id, #ruangan').on('change', checkConflicts);

    // Manual check button
    $('#checkConflictsBtn').on('click', function() {
        checkConflicts();
    });

    // Initial check
    calculateJamSelesai();
    checkConflicts();
});
</script>
@endpush
@endsection
