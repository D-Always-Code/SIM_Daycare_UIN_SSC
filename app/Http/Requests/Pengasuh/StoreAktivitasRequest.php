<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class StoreAktivitasRequest extends FormRequest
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
            'waktu'     => ['required', 'date_format:H:i', 'after_or_equal:10:00'],
            'kategori'  => ['nullable', 'string', 'in:aktivitas,makan,tidur,kesehatan'],
            'judul'     => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'foto'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }
}

