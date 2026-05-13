<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSuratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_surat' => ['required', 'string', 'max:255'],
            'nomor_surat' => ['required', 'string', 'max:255', 'unique:surats,nomor_surat,' . $this->route('surat')->id],
            'tanggal_surat' => ['required', 'date'],
            'kategori_surat' => ['required', 'in:Surat Masuk,Surat Keluar,Surat Tugas,Lainnya'],
            'pengirim' => ['required', 'string', 'max:255'],
            'penerima' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'], // Max 10MB
        ];
    }
}
