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
        return [
            'nama_barang' => ['required', 'string', 'max:120'],
            'lokasi_barang' => ['required', 'string', 'max:255'],
            'deskripsi_barang' => ['required', 'string', 'max:2000'],
            'tanggal_kejadian' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
