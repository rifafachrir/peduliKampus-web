<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpanLaporanBarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        $laporanBarang = $this->route('laporanBarang');

        return $laporanBarang === null || $this->user()->can('update', $laporanBarang);
    }

    public function rules(): array
    {
        $laporanBarang = $this->route('laporanBarang');

        return [
            'nama_barang' => ['required', 'string', 'max:120'],
            'lokasi_barang' => ['required', 'string', 'max:255'],
            'deskripsi_barang' => ['required', 'string', 'max:2000'],
            'tanggal_kejadian' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'foto' => [$laporanBarang?->url_foto_barang ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_barang' => 'nama barang',
            'lokasi_barang' => 'lokasi terakhir',
            'deskripsi_barang' => 'deskripsi',
            'tanggal_kejadian' => 'tanggal kejadian',
            'foto' => 'foto',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'nama_barang.max' => 'Nama barang maksimal 120 karakter.',
            'lokasi_barang.max' => 'Lokasi terakhir maksimal 255 karakter.',
            'deskripsi_barang.max' => 'Deskripsi maksimal 2000 karakter.',
            'tanggal_kejadian.date_format' => 'Masukkan tanggal kejadian yang valid.',
            'tanggal_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh melebihi hari ini.',
            'foto.required' => 'Foto barang wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pilih kembali foto berukuran maksimal 2 MB.',
        ];
    }
}
