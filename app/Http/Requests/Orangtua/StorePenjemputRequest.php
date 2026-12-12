<?php

namespace App\Http\Requests\Orangtua;

use Illuminate\Foundation\Http\FormRequest;

class StorePenjemputRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOrangTua() ?? false;
    }

    public function rules(): array
    {
        return [
            'anak_id'        => ['required', 'exists:anaks,id'],
            'nama_penjemput' => ['required', 'string', 'max:150'],
            'hubungan'       => ['required', 'string', 'max:100'],
            'no_telepon'     => ['required', 'string', 'max:25'],
            'foto'           => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ];
    }

    public function messages(): array
    {
        return [
            'anak_id.required'        => 'Pilih ananda yang akan dijemput.',
            'nama_penjemput.required' => 'Nama penjemput resmi wajib diisi.',
            'hubungan.required'       => 'Pilih atau sebutkan hubungan penjemput dengan ananda.',
            'no_telepon.required'     => 'Nomor telepon / WhatsApp penjemput wajib diisi.',
            'foto.required'           => 'Foto wajah penjemput wajib diunggah untuk pencocokan identitas oleh pengasuh.',
            'foto.image'              => 'File foto harus berformat gambar (JPG/PNG/WEBP).',
        ];
    }
}

