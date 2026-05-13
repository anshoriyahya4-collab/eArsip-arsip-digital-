@extends('layouts.app')

@section('title', 'Dashboard Utama')
@section('header_title', 'Dashboard')

@section('content')
<div class="space-y-6 animate-fade-in-up">
    
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 rounded-2xl shadow-lg text-white p-6 relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-1">Selamat Datang, {{ auth()->user()->username ?? 'Admin' }}!</h2>
            <p class="text-blue-100 opacity-90 text-sm">Ini adalah ringkasan sistem e-Arsip Digital Aptika hari ini.</p>
        </div>
        <div class="absolute right-0 top-0 opacity-20 transform -translate-y-4 translate-x-4">
            <img src="{{ asset('Logo-Komdigi.png') }}" class="w-48 h-48 object-contain">
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow group cursor-pointer" onclick="window.location.href='{{ route('surat.index') }}'">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Total Arsip</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ $stats['total'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i data-lucide="layers" class="w-7 h-7"></i>
            </div>
        </div>
        
        <!-- Masuk -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow group cursor-pointer" onclick="window.location.href='{{ route('surat.index', ['kategori' => 'Surat Masuk']) }}'">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Surat Masuk</p>
                <h3 class="text-3xl font-bold text-emerald-600">{{ $stats['masuk'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <i data-lucide="download" class="w-7 h-7"></i>
            </div>
        </div>

        <!-- Keluar -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow group cursor-pointer" onclick="window.location.href='{{ route('surat.index', ['kategori' => 'Surat Keluar']) }}'">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Surat Keluar</p>
                <h3 class="text-3xl font-bold text-orange-600">{{ $stats['keluar'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-full bg-orange-50 flex items-center justify-center text-orange-600 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                <i data-lucide="upload" class="w-7 h-7"></i>
            </div>
        </div>

        <!-- Tugas -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow group cursor-pointer" onclick="window.location.href='{{ route('surat.index', ['kategori' => 'Surat Tugas']) }}'">
            <div>
                <p class="text-sm font-medium text-slate-500 mb-1">Surat Tugas</p>
                <h3 class="text-3xl font-bold text-purple-600">{{ $stats['tugas'] }}</h3>
            </div>
            <div class="w-14 h-14 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                <i data-lucide="briefcase" class="w-7 h-7"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800">Distribusi Surat per Bulan ({{ date('Y') }})</h3>
            </div>
            <div class="h-72 w-full">
                <canvas id="suratChart"></canvas>
            </div>
        </div>

        <!-- Recent Surat -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800">Terbaru Ditambahkan</h3>
                <a href="{{ route('surat.index') }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Lihat Semua</a>
            </div>
            
            <div class="space-y-4">
                @forelse($recentSurats as $surat)
                <div class="flex items-start gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100">
                    <div class="p-2 rounded-lg {{ $surat->kategori_surat == 'Surat Masuk' ? 'bg-emerald-50 text-emerald-600' : ($surat->kategori_surat == 'Surat Keluar' ? 'bg-orange-50 text-orange-600' : 'bg-purple-50 text-purple-600') }}">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $surat->judul_surat }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $surat->nomor_surat }}</p>
                    </div>
                    <span class="text-xs font-medium text-slate-400 whitespace-nowrap">{{ $surat->created_at->diffForHumans() }}</span>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 text-slate-400 mb-3">
                        <i data-lucide="inbox" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm text-slate-500">Belum ada surat terbaru</p>
                </div>
                @endforelse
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('suratChart').getContext('2d');
        
        // Setup raw data from PHP
        const rawData = @json($chartData);
        
        // Process data for Chart.js
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        const datasets = {
            'Surat Masuk': Array(12).fill(0),
            'Surat Keluar': Array(12).fill(0),
            'Surat Tugas': Array(12).fill(0),
            'Lainnya': Array(12).fill(0)
        };
        
        rawData.forEach(item => {
            // month is 1-12 in MySQL, so subtract 1 for array index
            if(datasets[item.kategori_surat]) {
                datasets[item.kategori_surat][item.month - 1] = item.count;
            }
        });

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Masuk',
                        data: datasets['Surat Masuk'],
                        borderColor: '#10B981', // emerald-500
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10B981',
                        pointRadius: 3,
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Keluar',
                        data: datasets['Surat Keluar'],
                        borderColor: '#F59E0B', // orange-500
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#F59E0B',
                        pointRadius: 3,
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Tugas',
                        data: datasets['Surat Tugas'],
                        borderColor: '#8B5CF6', // purple-500
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#8B5CF6',
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { family: "'Inter', sans-serif", size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: '#1e293b',
                        bodyColor: '#334155',
                        borderColor: '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        boxPadding: 4,
                        usePointStyle: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y + ' Surat';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { 
                            stepSize: 1,
                            font: { family: "'Inter', sans-serif", size: 11 },
                            color: '#64748b'
                        },
                        grid: { 
                            borderDash: [4, 4],
                            color: '#f1f5f9',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: "'Inter', sans-serif", size: 11 },
                            color: '#64748b'
                        },
                        grid: { 
                            display: false,
                            drawBorder: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    });
</script>
@endpush
