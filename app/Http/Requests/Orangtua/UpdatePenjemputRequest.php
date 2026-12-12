<?php

namespace App\Http\Requests\Orangtua;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePenjemputRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOrangTua() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_penjemput' => ['required', 'string', 'max:150'],
            'hubungan'       => ['required', 'string', 'max:100'],
            'no_telepon'     => ['required', 'string', 'max:25'],
            'status_aktif'   => ['required', 'boolean'],
            'foto'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ];
    }
}

