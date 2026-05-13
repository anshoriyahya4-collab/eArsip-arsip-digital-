<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Http\Requests\StoreSuratRequest;
use App\Http\Requests\UpdateSuratRequest;
use App\Support\SuratExcelExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $query = Surat::query();

        // Filter
        if ($request->filled('kategori')) {
            $query->where('kategori_surat', $request->kategori);
        }
        
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_surat', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_surat', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('pengirim', 'like', "%{$search}%");
            });
        }

        $surats = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('surat.index', compact('surats'));
    }

    public function search(Request $request)
    {
        $query = Surat::query();
        
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where('judul_surat', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('pengirim', 'like', "%{$search}%");
        }
        
        $surats = $query->orderBy('created_at', 'desc')->take(10)->get();
        return response()->json($surats);
    }

    public function create()
    {
        return view('surat.create');
    }

    public function store(StoreSuratRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('surat', $filename, 'public');
            $data['file_surat'] = $path;
        }

        Surat::create($data);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil ditambahkan.');
    }

    public function show(Surat $surat)
    {
        return view('surat.show', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        return view('surat.edit', compact('surat'));
    }

    public function update(UpdateSuratRequest $request, Surat $surat)
    {
        $data = $request->validated();

        if ($request->hasFile('file_surat')) {
            // Delete old file
            if (Storage::disk('public')->exists($surat->file_surat)) {
                Storage::disk('public')->delete($surat->file_surat);
            }

            $file = $request->file('file_surat');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('surat', $filename, 'public');
            $data['file_surat'] = $path;
        }

        $surat->update($data);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diupdate.');
    }

    public function destroy(Surat $surat)
    {
        // Delete file
        if (Storage::disk('public')->exists($surat->file_surat)) {
            Storage::disk('public')->delete($surat->file_surat);
        }

        $surat->delete();

        return redirect()->route('surat.index')->with('success', 'Surat berhasil dihapus.');
    }

    public function file(Surat $surat)
    {
        $path = storage_path('app/public/' . $surat->file_surat);

        if (!file_exists($path)) {
            abort(404);
        }

        $mimeType = mime_content_type($path);
        
        // Force PDF MIME type if it's a PDF to ensure inline preview in all browsers
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf') {
            $mimeType = 'application/pdf';
        }
        
        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
        ]);
    }

    public function export(Request $request)
    {
        $query = Surat::query();

        // Apply same filters as index
        if ($request->filled('kategori')) {
            $query->where('kategori_surat', $request->kategori);
        }
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_surat', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_surat', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('pengirim', 'like', "%{$search}%");
            });
        }

        $surats = $query->orderBy('tanggal_surat', 'desc')->get();

        $filename = "Export_Surat_" . date('Y-m-d_H-i-s') . ".xlsx";
        $content = SuratExcelExporter::make($surats, $request->only([
            'search',
            'kategori',
            'tanggal_mulai',
            'tanggal_akhir',
        ]));

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0, no-cache, must-revalidate',
            'Pragma' => 'public',
        ]);
    }
}
