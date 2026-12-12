<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class StoreKondisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengasuh() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('suhu')) {
            $this->merge([
                'suhu' => str_replace(',', '.', trim((string)$this->suhu)),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'anak_id'           => ['required', 'exists:anaks,id'],
            'tanggal'           => ['required', 'date'],
            'waktu'             => ['required', 'string'],
            'kondisi'           => ['required', 'in:Sehat,Kurang Sehat,Demam,Batuk,Rewel,Lainnya'],
            'suhu'              => ['nullable', 'numeric', 'min:34', 'max:43'],
            'status_penanganan' => ['required', 'in:normal,dalam_observasi,perlu_dijemput,sudah_dijemput'],
            'tindakan'          => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'anak_id.required'           => 'Silakan pilih anak binaan terlebih dahulu.',
            'anak_id.exists'             => 'Data anak yang dipilih tidak ditemukan.',
            'kondisi.required'           => 'Pilih status kondisi fisik anak.',
            'kondisi.in'                 => 'Pilihan kondisi fisik tidak valid.',
            'suhu.numeric'               => 'Suhu tubuh harus berupa angka (contoh: 36.5 atau 37).',
            'suhu.min'                   => 'Suhu tubuh minimal 34°C (rentang pemeriksaan medis).',
            'suhu.max'                   => 'Suhu tubuh maksimal 43°C.',
            'status_penanganan.required' => 'Pilih status tindak lanjut penanganan anak.',
        ];
    }
}

