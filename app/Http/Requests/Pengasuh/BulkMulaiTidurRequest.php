<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class BulkMulaiTidurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengasuh() ?? false;
    }

    public function rules(): array
    {
        return [
            'kelompok_id' => ['required', 'exists:kelompoks,id'],
            'tanggal'     => ['required', 'date'],
            'jam_mulai'   => ['required', 'string'],
            'catatan'     => ['nullable', 'string', 'max:500'],
        ];
    }
}

