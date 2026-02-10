@extends('layouts.app')

@section('title', 'Tambah Jadwal Baru')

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

.validation-warning {
    background-color: #fbbf24;
    color: #92400e;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    border-left: 4px solid #f59e0b;
    display: flex;
    align-items: center;
    font-weight: 500;
    animation: fadeIn 0.3s ease-in;
}

.validation-warning i {
    margin-right: 8px;
    font-size:16px;
}

.validation-success {
    background-color: #10b981;
    color: white;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    border-left: 4px solid #059669;
    display: flex;
    align-items: center;
    font-weight: 500;
    animation: fadeIn 0.3s ease-in;
}

.validation-success i {
    margin-right: 8px;
    font-size:16px;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-plus"></i>
                        Tambah Jadwal Baru
                    </h3>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('conflicts'))
                        <div class="alert alert-danger">
                            <h5><i class="fas fa-exclamation-triangle"></i> Konflik Terdeteksi:</h5>
                            @foreach(session('conflicts') as $conflict)
                                <div class="conflict-item mb-2">
                                    <div class="d-flex align-items-center">
                                        <span class="conflict-icon me-2">
                                            @if($conflict['type'] == 'guru')
                                                <i class="fas fa-user-tie"></i>
                                            @elseif($conflict['type'] == 'kelas')
                                                <i class="fas fa-school"></i>
                                            @elseif($conflict['type'] == 'ruangan')
                                                <i class="fas fa-door-closed"></i>
                                            @endif
                                        </span>
                                        <div>
                                            <strong>{{ $conflict['message'] }}</strong>
                                            @if(isset($conflict['details']))
                                                <ul class="mt-2 mb-0">
                                                    @foreach($conflict['details'] as $detail)
                                                        <li class="text-muted">{{ $detail }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('jadwal.store') }}" method="POST" class="space-y-6" id="jadwalForm">
                        @csrf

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
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas }} - {{ $k->jurusan }}</option>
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
                                                    data-bidang="{{ $mapel->kelompok ?? 'umum' }}">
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
                                            <option value="{{ $h }}">{{ ucfirst($h) }}</option>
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
                                            required
                                            class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Pilih Jam Mulai</option>
                                        <option value="07:00">07:00</option>
                                        <option value="07:45">07:45</option>
                                        <option value="08:30">08:30</option>
                                        <option value="09:30">09:30</option>
                                        <option value="10:15">10:15</option>
                                        <option value="11:00">11:00</option>
                                        <option value="12:30">12:30</option>
                                        <option value="13:15">13:15</option>
                                        <option value="14:00">14:00</option>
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
                                           required
                                           readonly
                                           class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="Jam selesai dihitung otomatis">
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
                                                    data-bidang="{{ strtolower($guru->bidang_studi ?? '') }}">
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
                                    <select id="semester" name="semester" required class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Pilih Semester</option>
                                        <option value="ganjil">Ganjil</option>
                                        <option value="genap">Genap</option>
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
                                    <select id="status" name="status" required class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Pilih Status</option>
                                        <option value="draft">Draft</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                        <option value="dibatalkan">Dibatalkan</option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div id="validation-feedback" class="mt-4"></div>

                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" id="checkConflictsBtn" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                                <i class="fas fa-search mr-2"></i>
                                Cek Konflik
                            </button>
                            <button type="button" id="submitBtn" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200" onclick="console.log('Inline click triggered'); if(typeof hasConflict !== 'undefined' && !hasConflict) { document.getElementById('jadwalForm').dispatchEvent(new Event('submit')); } else if(typeof hasConflict !== 'undefined' && hasConflict) { alert('Masih ada konflik jadwal!'); }">
                                <i class="fas fa-save mr-2"></i>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Data guru untuk auto-assignment - moved before document ready
const guruData = @json($gurus->map(function($g) {
    return [
        'id' => $g->id,
        'nama' => $g->nama,
        'bidang_studi' => strtolower($g->bidang_studi ?? '')
    ];
}));

$(document).ready(function() {
    // Auto-calculate jam selesai
    function calculateJamSelesai() {
        const jamMulai = $('#jam_mulai').val();
        const duration = parseInt($('#duration').val()) || 45;

        console.log('calculateJamSelesai called with:', { jamMulai, duration });

        if (jamMulai && duration) {
            const [hours, minutes] = jamMulai.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes + duration;
            const endHours = Math.floor(totalMinutes / 60);
            const endMinutes = totalMinutes % 60;

            const jamSelesai = String(endHours).padStart(2, '0') + ':' + String(endMinutes).padStart(2, '0');
            console.log('Calculated jam_selesai:', jamSelesai);
            $('#jam_selesai').val(jamSelesai);

            // Trigger change event to notify other listeners
            $('#jam_selesai').trigger('change');
        }
    }

    // Global variable to track conflicts
    let hasConflict = false;
    function checkConflicts() {
        const data = {
            guru_id: $('#guru_id').val(),
            kelas_id: $('#kelas_id').val(),
            ruangan: $('#ruangan').val(),
            hari: $('#hari').val(),
            jam_mulai: $('#jam_mulai').val(),
            jam_selesai: $('#jam_selesai').val()
        };

        if (!data.guru_id || !data.kelas_id || !data.hari || !data.jam_mulai || !data.jam_selesai) {
            // Don't clear feedback immediately, show message instead
            $('#validation-feedback').html(`
                <div class="validation-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Lengkapi semua field untuk memeriksa konflik</strong>
                </div>
            `);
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
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.is_safe) {
                    hasConflict = false;
                    // No conflicts - show success
                    $('#validation-feedback').html(`
                        <div class="validation-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Tidak ada konflik jadwal</strong>
                        </div>
                    `);

                    // Enable submit button
                    $('#submitBtn').prop('disabled', false).removeClass('btn-danger').addClass('btn-primary');
                } else {
                    hasConflict = true;
                    // Has conflicts - show conflicts and keep message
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

                    // Disable submit button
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
                showNotification('Gagal memeriksa konflik. Silakan coba lagi.', 'error');
                console.log('❌ Conflict check failed');
            }
        });
    }

    // Event listeners
    $('#duration, #jam_mulai').on('change', function() {
        // Show loading notification
        $('#validation-feedback').html(`
            <div class="validation-loading">
                <i class="fas fa-spinner fa-spin"></i>
                <strong>Menghitung jam selesai...</strong>
            </div>
        `);

        // Small delay to show loading, then calculate
        setTimeout(function() {
            calculateJamSelesai();
            // Don't clear validation feedback - let user see messages
            // $('#validation-feedback').html(''); // REMOVED - this was causing alerts to disappear
            // Trigger conflict check after calculation
            checkConflicts();
        }, 500);
    });

    $('#hari, #guru_id, #kelas_id, #ruangan').on('change', function() {
        // Don't clear feedback immediately, let conflict check handle it
        // Only check conflicts if jam_selesai is available
        if ($('#jam_selesai').val()) {
            checkConflicts();
        }
    });

    // Manual check button
    $('#checkConflictsBtn').on('click', function(e) {
        e.preventDefault();
        checkConflicts();
    });

    // Form submit handler
    $('#jadwalForm').on('submit', function(e) {
        console.log('🔍 Form submit triggered');
        e.preventDefault();

        // Check for conflicts first
        if (hasConflict) {
            console.log('❌ Conflict detected, blocking submission');
            showNotification('Masih ada konflik jadwal!', 'error');
            return false;
        }

        // Validate form
        if (!validateForm()) {
            console.log('❌ Form validation failed');
            return false;
        }

        console.log('✅ Form validation passed, submitting via AJAX');

        // Show loading state
        $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...');

        // Submit via AJAX
        $.ajax({
            url: '{{ route("jadwal.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            beforeSend: function() {
                console.log('🚀 Sending AJAX request...');
            },
            success: function(response) {
                console.log('✅ AJAX Success:', response);
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(function() {
                        console.log('🔄 Redirecting to:', response.redirect);
                        window.location.href = response.redirect;
                    }, 1500);
                } else {
                    console.log('⚠️ Conflicts detected:', response.conflicts);
                    // Show conflicts without resetting form
                    showConflictErrors(response.conflicts);
                    $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan');
                }
            },
            error: function(xhr, status, error) {
                console.log('❌ AJAX Error:', { xhr, status, error });
                console.log('❌ Response Text:', xhr.responseText);

                let errorMessage = 'Terjadi kesalahan saat menyimpan jadwal.';

                if (xhr.status === 422) {
                    // Validation error
                    try {
                        const errors = JSON.parse(xhr.responseText);
                        if (errors.errors) {
                            errorMessage = Object.values(errors.errors).flat().join(', ');
                        } else if (errors.message) {
                            errorMessage = errors.message;
                        }
                    } catch (e) {
                        errorMessage = 'Validasi form gagal. Periksa kembali input Anda.';
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                showNotification(errorMessage, 'error');
                $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan');
            }
        });

        return false;
    });

    // Function to show conflict errors without resetting form
    function showConflictErrors(conflicts) {
        let html = '<div class="validation-error">';
        html += '<h5><i class="fas fa-exclamation-triangle"></i> Konflik Terdeteksi:</h5>';

        conflicts.forEach(function(conflict) {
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
                            ${conflict.details ? '<ul><li>' + conflict.details.join('</li><li>') + '</li></ul>' : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        $('#validation-feedback').html(html);

        $('#submitBtn').prop('disabled', true);
    }

    function validateForm() {
        const jamSelesai = document.getElementById('jam_selesai').value;
        const jamMulai = document.getElementById('jam_mulai').value;
        const guruId = document.getElementById('guru_id').value;
        const kelasId = document.getElementById('kelas_id').value;
        const hari = document.getElementById('hari').value;
        const ruangan = document.getElementById('ruangan').value;

        console.log('validateForm called:', { jamSelesai, jamMulai, guruId, kelasId, hari, ruangan });

        // Check required fields
        if (!guruId || !kelasId || !hari || !jamMulai) {
            showNotification('Mohon lengkapi semua field yang wajib diisi!', 'error');
            return false;
        }

        // Always allow submit if jam selesai is filled (by auto-calculation or manual)
        if (!jamSelesai) {
            showNotification('Jam selesai harus dihitung otomatis. Pilih jam mulai dan durasi terlebih dahulu!', 'warning');
            return false;
        }

        return true;
    }

    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-all duration-300 ' + 
            (type === 'success' ? 'bg-green-500 text-white' :
            type === 'error' ? 'bg-red-500 text-white' :
            type === 'warning' ? 'bg-yellow-500 text-white' :
            'bg-blue-500 text-white');

        notification.innerHTML = '<div class="flex items-center"><i class="fas fa-' + 
            (type === 'success' ? 'check-circle' :
            type === 'error' ? 'exclamation-circle' :
            type === 'warning' ? 'exclamation-triangle' :
            'info-circle') + ' mr-2"></i>' + message + '</div>';

        document.body.appendChild(notification);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Initial check - only calculate jam selesai, don't check conflicts yet
    calculateJamSelesai();
    // checkConflicts(); // REMOVED - don't auto check on page load

    // Ensure submit button is enabled on page load
    $('#submitBtn').prop('disabled', false).removeClass('btn-danger').addClass('btn-primary');

    // Manual submit trigger for button - moved inside document ready
    $('#submitBtn').on('click', function(e){
        e.preventDefault();
        console.log('🔘 Submit button clicked - hasConflict:', hasConflict);
        console.log('🔘 Button disabled state:', $('#submitBtn').prop('disabled'));

        // Double-check button is enabled before submitting
        if ($('#submitBtn').prop('disabled')) {
            console.log('❌ Button is disabled, cannot submit');
            return false;
        }

        console.log('✅ Triggering form submit');
        $('#jadwalForm').submit();
    });

    // Alternative direct click handler as backup
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        e.preventDefault();
        console.log('🔘 Backup click handler triggered');
        $('#jadwalForm').submit();
    });
});

function updateGuruOptions() {
    const mapelSelect = document.getElementById('mata_pelajaran_id');
    const kelasSelect = document.getElementById('kelas_id');
    const guruSelect = document.getElementById('guru_id');

    if (!mapelSelect.value || !kelasSelect.value) return;

    const selectedMapel = mapelSelect.options[mapelSelect.selectedIndex];
    const mapelBidang = selectedMapel.getAttribute('data-bidang') || '';

    // Filter guru berdasarkan bidang studi yang sesuai
    const matchingGurus = guruData.filter(guru => {
        return guru.bidang_studi.includes(mapelBidang) || 
               mapelBidang.includes(guru.bidang_studi) ||
               guru.bidang_studi === 'umum' ||
               mapelBidang === 'umum';
    });

    // Clear current options
    guruSelect.innerHTML = '<option value="">Pilih Guru</option>';

    // Add matching gurus first
    matchingGurus.forEach(guru => {
        const option = document.createElement('option');
        option.value = guru.id;
        option.textContent = guru.nama + ' - ' + guru.bidang_studi;
        option.setAttribute('data-bidang', guru.bidang_studi);
        if (matchingGurus.length === 1) {
            option.selected = true;
        }
        guruSelect.appendChild(option);
    });

    // Add other gurus
    guruData.forEach(guru => {
        if (!matchingGurus.find(g => g.id === guru.id)) {
            const option = document.createElement('option');
            option.value = guru.id;
            option.textContent = guru.nama + ' - ' + guru.bidang_studi;
            option.setAttribute('data-bidang', guru.bidang_studi);
            guruSelect.appendChild(option);
        }
    });
}

function autoAssignGuru() {
    const mapelSelect = document.getElementById('mata_pelajaran_id');
    const kelasSelect = document.getElementById('kelas_id');
    const guruSelect = document.getElementById('guru_id');

    if (!mapelSelect.value || !kelasSelect.value) {
        showNotification('Pilih kelas dan mata pelajaran terlebih dahulu!', 'warning');
        return;
    }

    const selectedMapel = mapelSelect.options[mapelSelect.selectedIndex];
    const mapelBidang = selectedMapel.getAttribute('data-bidang') || '';

    // Filter guru berdasarkan bidang studi yang sesuai
    const matchingGurus = guruData.filter(guru => {
        return guru.bidang_studi.includes(mapelBidang) || 
               mapelBidang.includes(guru.bidang_studi) ||
               guru.bidang_studi === 'umum' ||
               mapelBidang === 'umum';
    });

    // Clear current options
    guruSelect.innerHTML = '<option value="">Pilih Guru</option>';

    // Add matching gurus first
    matchingGurus.forEach(guru => {
        const option = document.createElement('option');
        option.value = guru.id;
        option.textContent = guru.nama + ' - ' + guru.bidang_studi;
        option.setAttribute('data-bidang', guru.bidang_studi);
        if (matchingGurus.length === 1) {
            option.selected = true;
        }
        guruSelect.appendChild(option);
    });

    // Add other gurus
    guruData.forEach(guru => {
        if (!matchingGurus.find(g => g.id === guru.id)) {
            const option = document.createElement('option');
            option.value = guru.id;
            option.textContent = guru.nama + ' - ' + guru.bidang_studi;
            option.setAttribute('data-bidang', guru.bidang_studi);
            guruSelect.appendChild(option);
        }
    });
}
</script>
@endpush
@endsection
