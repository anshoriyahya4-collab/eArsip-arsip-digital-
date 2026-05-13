@extends('layouts.app')

@section('title', 'Detail Surat: ' . $surat->nomor_surat)
@section('header_title', 'Preview Dokumen')

@section('content')
<div class="space-y-6 animate-fade-in-up">
    
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('surat.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-slate-700 transition-colors font-medium text-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('surat.edit', $surat->id) }}" class="px-4 py-2 border border-slate-300 rounded-lg shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 transition-colors flex items-center gap-2">
                <i data-lucide="edit" class="w-4 h-4"></i> Edit
            </a>
            <a href="{{ Storage::url($surat->file_surat) }}" download class="px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4"></i> Download
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Surat -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
                        Detail Informasi
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Judul Surat</p>
                        <p class="text-slate-800 font-medium">{{ $surat->judul_surat }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Nomor Surat</p>
                        <p class="text-slate-800 font-mono text-sm bg-slate-100 px-2 py-1 rounded w-fit">{{ $surat->nomor_surat }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Tanggal Surat</p>
                        <p class="text-slate-800 flex items-center gap-1.5">
                            <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                            {{ $surat->tanggal_surat->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Kategori</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $surat->kategori_surat == 'Surat Masuk' ? 'bg-emerald-100 text-emerald-800' : 
                              ($surat->kategori_surat == 'Surat Keluar' ? 'bg-orange-100 text-orange-800' : 
                              ($surat->kategori_surat == 'Surat Tugas' ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-800')) }}">
                            {{ $surat->kategori_surat }}
                        </span>
                    </div>
                    <div class="pt-4 border-t border-slate-100">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Pengirim</p>
                        <p class="text-slate-800">{{ $surat->pengirim }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Penerima</p>
                        <p class="text-slate-800">{{ $surat->penerima }}</p>
                    </div>
                    
                    @if($surat->keterangan)
                    <div class="pt-4 border-t border-slate-100">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-1">Keterangan</p>
                        <p class="text-slate-600 text-sm whitespace-pre-wrap">{{ $surat->keterangan }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Metadara Sistem</p>
                    <div class="space-y-2 text-sm text-slate-600 flex flex-col">
                        <span class="flex justify-between"><span>Diupload pada:</span> <span class="font-medium text-slate-800">{{ $surat->created_at->format('d/m/Y H:i') }}</span></span>
                        <span class="flex justify-between"><span>Diupdate pada:</span> <span class="font-medium text-slate-800">{{ $surat->updated_at->format('d/m/Y H:i') }}</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Dokumen -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden h-[800px] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-800 flex items-center gap-2">
                        <i data-lucide="eye" class="w-5 h-5 text-blue-600"></i>
                        Preview Dokumen
                    </h3>
                    <a href="{{ route('surat.file', $surat->id) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                        Buka Tab Baru <i data-lucide="external-link" class="w-4 h-4"></i>
                    </a>
                </div>
                <div class="flex-1 bg-slate-100 relative">
                    @if(str_ends_with(strtolower($surat->file_surat), '.pdf'))
                        <iframe src="{{ route('surat.file', $surat->id) }}" class="w-full h-full border-0" title="PDF Preview"></iframe>
                    @else
                        <div class="w-full h-full flex items-center justify-center p-4 overflow-auto">
                            <img src="{{ route('surat.file', $surat->id) }}" alt="Preview Dokumen" class="max-w-full h-auto shadow-sm border border-slate-200">
                        </div>
                    @endif
                </div>
            </div>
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
