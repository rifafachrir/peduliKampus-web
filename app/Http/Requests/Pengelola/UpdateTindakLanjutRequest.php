<?php

namespace App\Http\Requests\Pengelola;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTindakLanjutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // TODO: batasi ke role "pengelola" (Gate / middleware)
    }

    public function rules(): array
    {
        return [
            'status'     => ['required', 'in:Diproses,Selesai,Ditolak'],
            'catatan'    => ['required', 'string', 'min:10', 'max:2000'],
            // Foto bukti wajib hanya saat status Selesai
            'foto_bukti' => ['required_if:status,Selesai', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'        => 'Pilih status penanganan.',
            'catatan.required'       => 'Catatan tindak lanjut atau alasan penolakan wajib diisi.',
            'catatan.min'            => 'Jelaskan lebih rinci, minimal 10 karakter.',
            'foto_bukti.required_if' => 'Unggah foto bukti perbaikan untuk menyelesaikan laporan.',
            'foto_bukti.image'       => 'File harus berupa gambar.',
            'foto_bukti.mimes'       => 'Format foto harus JPG atau PNG.',
            'foto_bukti.max'         => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
