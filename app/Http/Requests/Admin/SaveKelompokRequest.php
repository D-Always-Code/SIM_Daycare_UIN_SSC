<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveKelompokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_kelompok'     => ['required', 'string', 'max:100'],
            'rentang_usia'      => ['required', 'string', 'max:100'],
            'pengasuh_utama_id' => ['nullable', 'exists:users,id'],
            'pengasuh_ids'      => ['nullable', 'array'],
            'pengasuh_ids.*'    => ['exists:users,id'],
            'kapasitas'         => ['required', 'integer', 'min:1', 'max:100'],
            'deskripsi'         => ['nullable', 'string', 'max:1000'],
        ];
    }
}

