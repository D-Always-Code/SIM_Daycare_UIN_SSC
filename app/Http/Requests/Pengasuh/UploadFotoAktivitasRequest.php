<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class UploadFotoAktivitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengasuh() ?? false;
    }

    public function rules(): array
    {
        return [
            'anak_id'    => ['required', 'exists:anaks,id'],
            'tanggal'    => ['required', 'date'],
            'waktu'      => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string', 'max:150'],
            'foto'       => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }
}

