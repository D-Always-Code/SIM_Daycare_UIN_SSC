<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiPendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status'        => ['required', 'in:menunggu,diverifikasi,diterima,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
            'kelompok_id'   => ['nullable', 'exists:kelompoks,id'],
            'pengasuh_id'   => ['nullable', 'exists:users,id'],
        ];
    }
}

