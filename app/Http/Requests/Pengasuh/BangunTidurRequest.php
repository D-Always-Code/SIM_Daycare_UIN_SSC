<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class BangunTidurRequest extends FormRequest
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
            'jam_mulai'  => ['required', 'string'],
            'jam_bangun' => ['required', 'string'],
            'kualitas'   => ['required', 'in:Nyenyak,Gelisah,Mudah Terbangun,Sulit Tidur'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ];
    }
}

