<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasHarian extends Model
{
    use HasFactory;

    protected $table = 'aktivitas_harians';

    protected $fillable = [
        'anak_id',
        'pengasuh_id',
        'tanggal',
        'waktu',
        'kategori',
        'judul',
        'deskripsi',
        'foto_url',
        'detail',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'detail' => 'array',
        ];
    }

    public function setTanggalAttribute($value): void
    {
        $this->attributes['tanggal'] = $value instanceof \Carbon\CarbonInterface
            ? $value->format('Y-m-d')
            : \Carbon\Carbon::parse($value)->format('Y-m-d');
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }

    public function pengasuh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengasuh_id');
    }
}
