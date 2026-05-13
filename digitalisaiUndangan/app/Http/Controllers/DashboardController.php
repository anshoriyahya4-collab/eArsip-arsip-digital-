<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Surat::count(),
            'masuk' => Surat::where('kategori_surat', 'Surat Masuk')->count(),
            'keluar' => Surat::where('kategori_surat', 'Surat Keluar')->count(),
            'tugas' => Surat::where('kategori_surat', 'Surat Tugas')->count(),
        ];

        // For chart: group by month (simple version for current year)
        $chartData = Surat::selectRaw('MONTH(tanggal_surat) as month, kategori_surat, COUNT(*) as count')
            ->whereYear('tanggal_surat', date('Y'))
            ->groupBy('month', 'kategori_surat')
            ->get();

        $recentSurats = Surat::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact('stats', 'chartData', 'recentSurats'));
    }
}
