<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TopikPembelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'semester',
        'urutan',
        'nama_topik',
        'is_aktif',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'urutan'   => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function jadwalPembelajarans(): HasMany
    {
        return $this->hasMany(JadwalPembelajaran::class, 'topik_pembelajaran_id');
    }

    public static function getAktif(): ?self
    {
        return self::where('is_aktif', true)->first();
    }
}
