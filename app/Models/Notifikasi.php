<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'tipe',
        'level',
        'tautan',
        'dibaca_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeBelumDibaca($query)
    {
        return $query->whereNull('dibaca_pada');
    }

    public static function kirim(
        int $userId,
        string $judul,
        string $pesan,
        string $tipe = 'info',
        string $level = 'info',
        ?string $tautan = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'judul'   => $judul,
            'pesan'   => $pesan,
            'tipe'    => $tipe,
            'level'   => $level,
            'tautan'  => $tautan,
        ]);
    }

    public static function kirimKeRole(
        string $role,
        string $judul,
        string $pesan,
        string $tipe = 'info',
        string $level = 'info',
        ?string $tautan = null
    ): void {
        $userIds = User::where('role', $role)->pluck('id');
        foreach ($userIds as $uid) {
            self::kirim($uid, $judul, $pesan, $tipe, $level, $tautan);
        }
    }

    public static function perbaruiAtauKirimKoreksi(
        int $userId,
        string $tipe,
        string $judulPrefix,
        string $judulKoreksi,
        string $pesanBaru,
        string $level = 'info',
        ?string $tautan = null
    ): void {
        $unreadHariIni = self::where('user_id', $userId)
            ->where('tipe', $tipe)
            ->whereDate('created_at', today())
            ->whereNull('dibaca_pada')
            ->where(function ($q) use ($judulPrefix, $judulKoreksi) {
                $q->where('judul', 'like', $judulPrefix . '%')
                  ->orWhere('judul', $judulKoreksi);
            })
            ->latest('id')
            ->first();

        if ($unreadHariIni) {
            $unreadHariIni->update([
                'pesan' => $pesanBaru,
                'level' => $level,
            ]);
            return;
        }

        self::kirim($userId, $judulKoreksi, $pesanBaru, $tipe, $level, $tautan);
    }
}
