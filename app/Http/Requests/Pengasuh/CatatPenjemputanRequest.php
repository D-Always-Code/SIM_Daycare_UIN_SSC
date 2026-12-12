<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class CatatPenjemputanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengasuh() ?? false;
    }

    public function rules(): array
    {
        return [
            'anak_id'             => ['required', 'exists:anaks,id'],
            'tanggal'             => ['required', 'date'],
            'dijemput_oleh'       => ['required', 'string', 'max:150'],
            'status_penjemputan'  => ['required', 'in:menunggu,sudah_dijemput'],
            'jam_pulang'          => ['nullable', 'date_format:H:i', 'after_or_equal:07:00', 'before_or_equal:18:00'],
            'catatan'             => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'jam_pulang.before_or_equal' => 'Batas waktu kepulangan/penjemputan maksimal adalah jam 18:00 WIB (6 sore).',
            'jam_pulang.after_or_equal'  => 'Waktu penjemputan minimal pukul 07:00 WIB.',
        ];
    }
}

