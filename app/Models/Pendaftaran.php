<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'anak_id',
        'user_id',
        'paket_layanan',
        'berkas_akta',
        'berkas_kk',
        'bukti_pembayaran',
        'tanggal_daftar',
        'status',
        'catatan_admin',
        'tanggal_diverifikasi',
        'diverifikasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
            'tanggal_diverifikasi' => 'datetime',
        ];
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }

    public function orangtua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function diverifikasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
