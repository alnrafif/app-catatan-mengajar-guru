@extends('layouts.app')

@section('title', 'Generate Jadwal Otomatis')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Generate Jadwal Otomatis</h1>
            <p class="text-gray-600 dark:text-gray-400">Buat jadwal pelajaran otomatis berdasarkan kurikulum</p>
        </div>

        <a href="{{ route('jadwal.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('jadwal.generate.auto') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Cara Kerja Auto Generate</h4>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                            <p>• Sistem akan otomatis menempatkan guru sesuai bidang studinya</p>
                            <p>• Menghindari konflik jadwal guru dan ruangan</p>
                            <p>• Mendistribusikan mata pelajaran secara merata sepanjang minggu</p>
                            <p>• Memperhitungkan jam mengajar optimal untuk setiap guru</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="kelas_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pilih Kelas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <select id="kelas_id" 
                                name="kelas_id" 
                                required
                                onchange="updatePreview()"
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} - {{ $k->jurusan }} ({{ $k->jumlah_siswa }}/{{ $k->kapasitas }})
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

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
                                onchange="updatePreview()"
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Semester</option>
                            <option value="ganjil" {{ old('semester') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="genap" {{ old('semester') == 'genap' ? 'selected' : '' }}>Genap</option>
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
                               value="{{ old('tahun_ajaran', date('Y')) }}"
                               required
                               min="2000"
                               max="{{ date('Y') + 1 }}"
                               onchange="updatePreview()"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: 2024">
                        @error('tahun_ajaran')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-gray-800 dark:text-white mb-4">Opsi Lanjutan</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    <div>
                        <label for="jam_mulai_default" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Jam Mulai Default
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                            <input type="time" 
                                   id="jam_mulai_default" 
                                   name="jam_mulai_default" 
                                   value="{{ old('jam_mulai_default', '07:00') }}"
                                   class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label for="jam_selesai_default" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Jam Selesai Default
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                            <input type="time" 
                                   id="jam_selesai_default" 
                                   name="jam_selesai_default" 
                                   value="{{ old('jam_selesai_default', '14:00') }}"
                                   class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label for="durasi_per_jam" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Durasi Per Jam (menit)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-hourglass-half text-gray-400"></i>
                            </div>
                            <input type="number" 
                                   id="durasi_per_jam" 
                                   name="durasi_per_jam" 
                                   value="{{ old('durasi_per_jam', 45) }}"
                                   min="30"
                                   max="120"
                                   step="15"
                                   class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label for="jumlah_jam_per_hari" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Jumlah Jam Per Hari
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-list-ol text-gray-400"></i>
                            </div>
                            <input type="number" 
                                   id="jumlah_jam_per_hari" 
                                   name="jumlah_jam_per_hari" 
                                   value="{{ old('jumlah_jam_per_hari', 6) }}"
                                   min="4"
                                   max="10"
                                   class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            </div>

            <div id="preview-section" class="hidden">
                <h3 class="text-lg font-medium text-gray-800 dark:text-white mb-4">Preview Jadwal</h3>
                <div id="preview-content" class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">

                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('jadwal.index') }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="button" 
                        onclick="updatePreview()"
                        class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-eye mr-2"></i>
                    Preview
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-magic mr-2"></i>
                    Generate Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Data untuk preview
const mapelData = @json($mapels);
const guruData = @json($gurus);

function updatePreview() {
    const kelasId = document.getElementById('kelas_id').value;
    const semester = document.getElementById('semester').value;
    const tahunAjaran = document.getElementById('tahun_ajaran').value;

    if (!kelasId || !semester || !tahunAjaran) {
        document.getElementById('preview-section').classList.add('hidden');
        return;
    }

    // Show loading
    const previewContent = document.getElementById('preview-content');
    previewContent.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-4xl text-blue-500"></i><p class="mt-4">Membuat preview...</p></div>';
    document.getElementById('preview-section').classList.remove('hidden');

    // Simulate preview generation
    setTimeout(() => {
        generatePreviewContent(kelasId, semester, tahunAjaran);
    }, 1000);
}

function generatePreviewContent(kelasId, semester, tahunAjaran) {
    const jamMulai = document.getElementById('jam_mulai_default').value || '07:00';
    const jamSelesai = document.getElementById('jam_selesai_default').value || '14:00';
    const durasi = parseInt(document.getElementById('durasi_per_jam').value) || 45;
    const jumlahJam = parseInt(document.getElementById('jumlah_jam_per_hari').value) || 6;

    const hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
    const previewHtml = `
        <div class="space-y-4">
            <div class="grid grid-cols-5 gap-2 text-xs font-medium text-gray-600 dark:text-gray-400">
                <div>Hari</div>
                <div>Waktu</div>
                <div>Mapel</div>
                <div>Guru</div>
                <div>Ruangan</div>
            </div>
            ${generateSchedulePreview(hari, jamMulai, jamSelesai, durasi, jumlahJam)}
        </div>
    `;

    document.getElementById('preview-content').innerHTML = previewHtml;
}

function generateSchedulePreview(hari, jamMulai, jamSelesai, durasi, jumlahJam) {
    let html = '';

    hari.forEach((h, index) => {
        const startTime = new Date(`2000-01-01 ${jamMulai}`);
        const endTime = new Date(`2000-01-01 ${jamSelesai}`);

        for (let i = 0; i < jumlahJam; i++) {
            const currentStart = new Date(startTime.getTime() + (i * durasi * 60000));
            const currentEnd = new Date(currentStart.getTime() + (durasi * 60000));

            if (currentStart >= endTime) break;

            const mapel = mapelData[i % mapelData.length];
            const guru = guruData[i % guruData.length];
            const ruangan = `R.${String(Math.floor(Math.random() * 10) + 1).padStart(2, '0')}`;

            html += `
                <div class="grid grid-cols-5 gap-2 text-xs py-2 border-b border-gray-200 dark:border-gray-600">
                    <div class="font-medium">${i === 0 ? h.charAt(0).toUpperCase() + h.slice(1) : ''}</div>
                    <div>${formatTime(currentStart)} - ${formatTime(currentEnd)}</div>
                    <div>${mapel.nama_mapel}</div>
                    <div>${guru.nama}</div>
                    <div>${ruangan}</div>
                </div>
            `;
        }
    });

    return html;
}

function formatTime(date) {
    return date.toTimeString().slice(0, 5);
}
</script>
@endpush
@endsection
