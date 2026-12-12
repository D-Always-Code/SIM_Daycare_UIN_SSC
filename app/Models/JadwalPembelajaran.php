<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPembelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'hari',
        'topik_pembelajaran_id',
        'kelompok_id',
        'waktu',
        'nama_kegiatan',
        'deskripsi',
        'created_by',
    ];

    public static function daftarHari(): array
    {
        return [
            'senin'  => 'Senin',
            'selasa' => 'Selasa',
            'rabu'   => 'Rabu',
            'kamis'  => 'Kamis',
            'jumat'  => 'Jumat',
        ];
    }

    public static function getHariFromCarbon(Carbon $date): string
    {
        return match ($date->dayOfWeek) {
            Carbon::MONDAY    => 'senin',
            Carbon::TUESDAY   => 'selasa',
            Carbon::WEDNESDAY => 'rabu',
            Carbon::THURSDAY  => 'kamis',
            Carbon::FRIDAY    => 'jumat',
            default           => 'senin',
        };
    }

    public function topik(): BelongsTo
    {
        return $this->belongsTo(TopikPembelajaran::class, 'topik_pembelajaran_id');
    }

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getHariLabelAttribute(): string
    {
        return self::daftarHari()[$this->hari] ?? ucfirst($this->hari);
    }
}
