<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveMasterAnakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'    => ['required', 'string', 'max:255'],
            'nama_panggilan'  => ['nullable', 'string', 'max:100'],
            'nik'             => ['nullable', 'string', 'max:20'],
            'jenis_kelamin'   => ['required', 'in:L,P'],
            'tanggal_lahir'   => ['required', 'date', 'before_or_equal:today'],
            'tempat_lahir'    => ['nullable', 'string', 'max:100'],
            'kelompok_id'     => ['required', 'exists:kelompoks,id'],
            'user_id'         => ['nullable', 'exists:users,id'],
            'nama_orangtua'   => ['nullable', 'string', 'max:255'],
            'no_hp_orangtua'  => ['nullable', 'string', 'max:20'],
            'riwayat_alergi'  => ['nullable', 'string', 'max:1000'],
            'catatan_medis'   => ['nullable', 'string', 'max:1000'],
            'status_aktif'    => ['nullable', 'boolean'],
            'foto'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}

