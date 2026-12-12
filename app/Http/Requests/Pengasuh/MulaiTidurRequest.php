<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class MulaiTidurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengasuh() ?? false;
    }

    public function rules(): array
    {
        return [
            'anak_id'   => ['required', 'exists:anaks,id'],
            'tanggal'   => ['required', 'date'],
            'jam_mulai' => ['required', 'string'],
            'catatan'   => ['nullable', 'string', 'max:500'],
        ];
    }
}

