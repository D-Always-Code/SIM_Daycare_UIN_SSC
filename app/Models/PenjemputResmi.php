<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenjemputResmi extends Model
{
    use HasFactory;

    protected $table = 'penjemput_resmis';

    protected $fillable = [
        'anak_id',
        'nama_penjemput',
        'hubungan',
        'no_telepon',
        'foto',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function anak(): BelongsTo
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }

    public function kehadirans(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'penjemput_resmi_id');
    }

    /**
     * Kembalikan URL foto penjemput resmi yang valid; jika kosong dan penjemput adalah Orang Tua,
     * otomatis gunakan foto_url dari akun Orang Tua anak terkait.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (!empty($this->foto)) {
            if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
                return $this->foto;
            }

            $path = ltrim($this->foto, '/');
            if (file_exists(public_path($path))) {
                return '/' . $path;
            }

            if (file_exists(public_path('storage/' . $path))) {
                return '/storage/' . $path;
            }
        }

        $ortu = $this->anak?->orangtua;
        if ($ortu && (
            str_contains(strtolower($this->hubungan ?? ''), 'orang tua')
            || strcasecmp(trim((string) $this->nama_penjemput), trim((string) $ortu->name)) === 0
        )) {
            return $ortu->foto_url;
        }

        return null;
    }
}
