<?php

namespace App\Http\Requests\Orangtua;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOrangTua() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'   => ['required', 'string', 'max:255'],
            'nama_panggilan' => ['nullable', 'string', 'max:100'],
            'nik'            => ['nullable', 'string', 'max:20'],
            'jenis_kelamin'  => ['required', 'in:L,P'],
            'tanggal_lahir'  => ['required', 'date', 'before_or_equal:today'],
            'tempat_lahir'   => ['nullable', 'string', 'max:150'],
            'riwayat_alergi' => ['nullable', 'string', 'max:1000'],
            'catatan_medis'  => ['nullable', 'string', 'max:1000'],
            'catatan_khusus' => ['nullable', 'string', 'max:1000'],
            'foto'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'berkas_akta'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'berkas_kk'        => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'bukti_pembayaran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'paket_layanan'    => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required'  => 'Nama lengkap calon anak wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin anak.',
            'tanggal_lahir.required' => 'Tanggal lahir calon anak wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'paket_layanan.required' => 'Silakan pilih paket layanan daycare.',
            'foto.image'             => 'File foto harus berupa gambar (JPG, PNG, WEBP).',
            'berkas_akta.file'       => 'Berkas akta kelahiran harus berupa file PDF atau gambar (JPG/PNG).',
            'berkas_kk.file'         => 'Berkas KK harus berupa file PDF atau gambar (JPG/PNG).',
            'bukti_pembayaran.file'  => 'Bukti pembayaran harus berupa file PDF atau gambar (JPG/PNG).',
        ];
    }
}

