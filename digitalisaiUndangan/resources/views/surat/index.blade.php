@extends('layouts.app')

@section('title', 'Data Surat')
@section('header_title', 'Manajemen Surat')

@section('content')
<div class="space-y-6 animate-fade-in-up">
    
    <!-- Top Action & Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Search & Filter Form -->
            <form action="{{ route('surat.index') }}" method="GET" class="flex flex-col md:flex-row flex-1 gap-3">
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-5 h-5 text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors" placeholder="Cari judul, nomor, pengirim...">
                </div>
                
                <select name="kategori" class="border border-slate-300 rounded-lg bg-slate-50 py-2 px-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    <option value="Surat Masuk" {{ request('kategori') == 'Surat Masuk' ? 'selected' : '' }}>Surat Masuk</option>
                    <option value="Surat Keluar" {{ request('kategori') == 'Surat Keluar' ? 'selected' : '' }}>Surat Keluar</option>
                    <option value="Surat Tugas" {{ request('kategori') == 'Surat Tugas' ? 'selected' : '' }}>Surat Tugas</option>
                    <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>

                <div class="flex items-center gap-2">
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="border border-slate-300 rounded-lg bg-slate-50 py-2 px-3 text-sm focus:ring-2 focus:ring-blue-500">
                    <span class="text-slate-400">-</span>
                    <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="border border-slate-300 rounded-lg bg-slate-50 py-2 px-3 text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition-colors text-sm font-medium flex items-center gap-2">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'kategori', 'tanggal_mulai', 'tanggal_akhir']))
                    <a href="{{ route('surat.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors text-sm font-medium flex items-center gap-2">
                        Reset
                    </a>
                    @endif
                </div>
            </form>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('surat.export', request()->query()) }}" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 border border-transparent rounded-lg font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors text-sm shadow-sm">
                    <i data-lucide="download" class="w-4 h-4 mr-2"></i>
                    Export Excel
                </a>
                <a href="{{ route('surat.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors text-sm shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Upload Surat
                </a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Info Surat</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori & Tanggal</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Pihak Terkait</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($surats as $surat)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-lg {{ $surat->kategori_surat == 'Surat Masuk' ? 'bg-emerald-100 text-emerald-600' : ($surat->kategori_surat == 'Surat Keluar' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600') }}">
                                    @if(str_ends_with($surat->file_surat, '.pdf'))
                                        <i data-lucide="file-text" class="w-5 h-5"></i>
                                    @else
                                        <i data-lucide="image" class="w-5 h-5"></i>
                                    @endif
                                </div>
                                <div class="ml-4 max-w-xs">
                                    <div class="text-sm font-medium text-slate-900 truncate" title="{{ $surat->judul_surat }}">
                                        {{ $surat->judul_surat }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        No: <span class="font-mono">{{ $surat->nomor_surat }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col gap-1.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium w-fit
                                    {{ $surat->kategori_surat == 'Surat Masuk' ? 'bg-emerald-100 text-emerald-800' : 
                                      ($surat->kategori_surat == 'Surat Keluar' ? 'bg-orange-100 text-orange-800' : 
                                      ($surat->kategori_surat == 'Surat Tugas' ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-800')) }}">
                                    {{ $surat->kategori_surat }}
                                </span>
                                <span class="text-sm text-slate-500 flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    {{ $surat->tanggal_surat->format('d/m/Y') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-slate-900"><span class="text-slate-500 text-xs w-10 inline-block">Dari:</span> {{ Str::limit($surat->pengirim, 20) }}</div>
                            <div class="text-sm text-slate-900 mt-1"><span class="text-slate-500 text-xs w-10 inline-block">Ke:</span> {{ Str::limit($surat->penerima, 20) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('surat.show', $surat->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors tooltip-btn" title="Lihat">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('surat.edit', $surat->id) }}" class="p-2 text-orange-600 hover:bg-orange-50 rounded-lg transition-colors tooltip-btn" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('surat.destroy', $surat->id) }}" method="POST" class="inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors btn-delete" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="p-4 bg-slate-50 rounded-full mb-3">
                                    <i data-lucide="inbox" class="w-8 h-8 text-slate-400"></i>
                                </div>
                                <h3 class="text-lg font-medium text-slate-900">Belum ada data surat</h3>
                                <p class="text-sm text-slate-500 mt-1">Silakan upload surat baru atau ubah filter pencarian.</p>
                                <a href="{{ route('surat.create') }}" class="mt-4 text-blue-600 hover:underline font-medium text-sm">Upload Surat Sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($surats->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
            {{ $surats->links() }}
        </div>
        @endif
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
    document.addEventListener('DOMContentLoaded', function() {
        // SweetAlert for Delete Confirmation
        const deleteButtons = document.querySelectorAll('.btn-delete');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data surat dan file arsip akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-xl',
                        confirmButton: 'rounded-lg px-4 py-2 font-medium',
                        cancelButton: 'rounded-lg px-4 py-2 font-medium'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                })
            });
        });
    });
</script>
@endpush

