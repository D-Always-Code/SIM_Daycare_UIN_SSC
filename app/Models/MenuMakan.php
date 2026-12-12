<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuMakan extends Model
{
    use HasFactory;

    protected $table = 'menu_makans';

    protected $fillable = [
        'minggu_ke',
        'hari',
        'sesi',
        'kelompok_id',
        'nama_menu',
        'created_by',
    ];

    public static function daftarMinggu(): array
    {
        return [
            1 => 'Minggu 1',
            2 => 'Minggu 2',
            3 => 'Minggu 3',
            4 => 'Minggu 4',
        ];
    }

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
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            default => 'senin', // Default jika akhir pekan (Sabtu/Minggu)
        };
    }

    public static function getMingguFromCarbon(Carbon $date): int
    {
        return (int) min(4, max(1, ceil($date->day / 7)));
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
        $daftar = self::daftarHari();
        return $daftar[$this->hari] ?? ucfirst($this->hari);
    }

    public function getMingguLabelAttribute(): string
    {
        return "Minggu Ke-{$this->minggu_ke}";
    }

    public function getSesiLabelAttribute(): string
    {
        return match($this->sesi) {
            'pagi' => 'Snack Pagi (09:00)',
            'siang' => 'Makan Siang (11:30)',
            'sore' => 'Snack Sore (14:30)',
            default => ucfirst($this->sesi),
        };
    }

    public function getSesiBadgeAttribute(): string
    {
        return match($this->sesi) {
            'pagi' => '🌅 Pagi',
            'siang' => '☀️ Siang',
            'sore' => '🌆 Sore',
            default => ucfirst($this->sesi),
        };
    }
}
