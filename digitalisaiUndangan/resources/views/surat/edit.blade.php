@extends('layouts.app')

@section('title', 'Edit Surat: ' . $surat->nomor_surat)
@section('header_title', 'Edit Arsip Surat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in-up">
    
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('surat.index') }}" class="text-slate-500 hover:text-slate-700 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <h2 class="text-lg font-semibold text-slate-800">Kembali ke Daftar Surat</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                <i data-lucide="edit-3" class="w-5 h-5 text-orange-600"></i>
                Update Formulir Arsip
            </h3>
        </div>

        <div class="p-6">
            <form action="{{ route('surat.update', $surat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="suratForm">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Judul Surat -->
                    <div class="md:col-span-2">
                        <label for="judul_surat" class="block text-sm font-medium text-slate-700 mb-1">Judul Surat <span class="text-red-500">*</span></label>
                        <input type="text" name="judul_surat" id="judul_surat" value="{{ old('judul_surat', $surat->judul_surat) }}" class="block w-full px-3 py-2 border @error('judul_surat') border-red-300 ring-1 ring-red-300 @else border-slate-300 @enderror rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm" required>
                        @error('judul_surat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nomor Surat -->
                    <div>
                        <label for="nomor_surat" class="block text-sm font-medium text-slate-700 mb-1">Nomor Surat <span class="text-red-500">*</span></label>
                        <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}" class="block w-full px-3 py-2 border @error('nomor_surat') border-red-300 ring-1 ring-red-300 @else border-slate-300 @enderror rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm font-mono" required>
                        @error('nomor_surat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tanggal Surat -->
                    <div>
                        <label for="tanggal_surat" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_surat" id="tanggal_surat" value="{{ old('tanggal_surat', $surat->tanggal_surat->format('Y-m-d')) }}" class="block w-full px-3 py-2 border @error('tanggal_surat') border-red-300 ring-1 ring-red-300 @else border-slate-300 @enderror rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm" required>
                        @error('tanggal_surat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori_surat" class="block text-sm font-medium text-slate-700 mb-1">Kategori Surat <span class="text-red-500">*</span></label>
                        <select name="kategori_surat" id="kategori_surat" class="block w-full px-3 py-2 border @error('kategori_surat') border-red-300 ring-1 ring-red-300 @else border-slate-300 @enderror rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm" required>
                            <option value="">Pilih Kategori...</option>
                            <option value="Surat Masuk" {{ old('kategori_surat', $surat->kategori_surat) == 'Surat Masuk' ? 'selected' : '' }}>Surat Masuk</option>
                            <option value="Surat Keluar" {{ old('kategori_surat', $surat->kategori_surat) == 'Surat Keluar' ? 'selected' : '' }}>Surat Keluar</option>
                            <option value="Surat Tugas" {{ old('kategori_surat', $surat->kategori_surat) == 'Surat Tugas' ? 'selected' : '' }}>Surat Tugas</option>
                            <option value="Lainnya" {{ old('kategori_surat', $surat->kategori_surat) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori_surat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- File Upload -->
                    <div class="row-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Ganti File Dokumen <span class="text-slate-400 font-normal">(Biarkan kosong jika tidak diganti)</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-xl hover:bg-slate-50 transition-colors group relative cursor-pointer" id="dropZone">
                            <div class="space-y-1 text-center">
                                <i data-lucide="refresh-cw" class="mx-auto h-12 w-12 text-slate-400 group-hover:text-blue-500 transition-colors"></i>
                                <div class="flex text-sm text-slate-600 justify-center">
                                    <label for="file_surat" class="relative cursor-pointer bg-transparent rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                        <span>Pilih file baru</span>
                                        <input id="file_surat" name="file_surat" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileName(this)">
                                    </label>
                                    <p class="pl-1">atau drag & drop</p>
                                </div>
                                <p class="text-xs text-slate-500">
                                    PDF, JPG, PNG up to 10MB
                                </p>
                                <p id="fileNameDisplay" class="text-sm font-semibold text-blue-600 mt-2 hidden"></p>
                            </div>
                        </div>
                        <div class="mt-2 text-sm text-slate-500 flex items-center gap-1">
                            <i data-lucide="info" class="w-4 h-4"></i>
                            File saat ini: <a href="{{ Storage::url($surat->file_surat) }}" target="_blank" class="text-blue-600 hover:underline">Lihat file</a>
                        </div>
                        @error('file_surat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Pengirim -->
                    <div>
                        <label for="pengirim" class="block text-sm font-medium text-slate-700 mb-1">Pengirim <span class="text-red-500">*</span></label>
                        <input type="text" name="pengirim" id="pengirim" value="{{ old('pengirim', $surat->pengirim) }}" class="block w-full px-3 py-2 border @error('pengirim') border-red-300 ring-1 ring-red-300 @else border-slate-300 @enderror rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm" required>
                        @error('pengirim') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Penerima -->
                    <div>
                        <label for="penerima" class="block text-sm font-medium text-slate-700 mb-1">Penerima <span class="text-red-500">*</span></label>
                        <input type="text" name="penerima" id="penerima" value="{{ old('penerima', $surat->penerima) }}" class="block w-full px-3 py-2 border @error('penerima') border-red-300 ring-1 ring-red-300 @else border-slate-300 @enderror rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm" required>
                        @error('penerima') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="md:col-span-2">
                        <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">Keterangan Tambahan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="block w-full px-3 py-2 border border-slate-300 rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm">{{ old('keterangan', $surat->keterangan) }}</textarea>
                        @error('keterangan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('surat.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors flex items-center gap-2" id="submitBtn">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.4s ease-out forwards;
    }
</style>
@endpush

@push('scripts')
<script>
    function updateFileName(input) {
        const display = document.getElementById('fileNameDisplay');
        if (input.files && input.files.length > 0) {
            display.textContent = 'File baru: ' + input.files[0].name;
            display.classList.remove('hidden');
        } else {
            display.classList.add('hidden');
        }
    }

    // Drag and drop support
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('file_surat');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropZone.classList.add('bg-blue-50', 'border-blue-400');
    }

    function unhighlight(e) {
        dropZone.classList.remove('bg-blue-50', 'border-blue-400');
    }

    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        let dt = e.dataTransfer;
        let files = dt.files;

        if (files.length) {
            fileInput.files = files;
            updateFileName(fileInput);
        }
    }

    // Loading state on submit
    document.getElementById('suratForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
        btn.classList.add('opacity-75', 'cursor-not-allowed');
    });
</script>
@endpush
