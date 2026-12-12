<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelompok extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelompok',
        'rentang_usia',
        'pengasuh_utama_id',
        'kapasitas',
        'deskripsi',
    ];

    public function pengasuhUtama(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengasuh_utama_id');
    }

    public function pengasuhs(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'kelompok_pengasuh', 'kelompok_id', 'user_id')->withTimestamps();
    }

    public function anaks(): HasMany
    {
        return $this->hasMany(Anak::class, 'kelompok_id');
    }
}
