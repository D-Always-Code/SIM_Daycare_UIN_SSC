<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class CheckinKehadiranRequest extends FormRequest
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
            'status'    => ['nullable', 'string', 'in:hadir,sakit,izin,alpa'],
            'jam_masuk' => ['nullable', 'date_format:H:i', 'after_or_equal:07:00', 'before_or_equal:18:00'],
            'catatan'   => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'jam_masuk.after_or_equal'  => 'Waktu kehadiran dimulai dari jam 07:00 WIB.',
            'jam_masuk.before_or_equal' => 'Waktu kehadiran maksimal hingga jam 18:00 WIB.',
        ];
    }
}

