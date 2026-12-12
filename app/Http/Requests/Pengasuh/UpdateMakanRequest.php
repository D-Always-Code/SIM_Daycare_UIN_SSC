<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMakanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengasuh() ?? false;
    }

    public function rules(): array
    {
        return [
            'sesi'      => ['required', 'in:pagi,siang,sore'],
            'waktu'     => ['required', 'string'],
            'porsi'     => ['required', 'in:Habis,Setengah,Tidak Makan'],
            'menu'      => ['required', 'string', 'max:150'],
            'mandiri'   => ['nullable', 'string'],
            'catatan'   => ['nullable', 'string', 'max:500'],
        ];
    }
}

