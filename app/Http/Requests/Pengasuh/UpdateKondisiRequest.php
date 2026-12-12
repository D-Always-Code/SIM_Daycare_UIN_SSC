<?php

namespace App\Http\Requests\Pengasuh;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKondisiRequest extends FormRequest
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
            'waktu'             => ['nullable', 'string'],
            'kondisi'           => ['nullable', 'in:Sehat,Kurang Sehat,Demam,Batuk,Rewel,Lainnya'],
            'suhu'              => ['nullable', 'numeric', 'min:34', 'max:43'],
            'status_penanganan' => ['required', 'in:normal,dalam_observasi,perlu_dijemput,sudah_dijemput'],
            'tindakan'          => ['nullable', 'string', 'max:1000'],
        ];
    }
}

