<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kehadiran extends Model
{
    use HasFactory;

    protected $fillable = [
        'anak_id',
        'pengasuh_id',
        'tanggal',
        'status',
        'jam_masuk',
        'jam_pulang',
        'dijemput_oleh',
        'penjemput_resmi_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * Pastikan tanggal selalu tersimpan dalam format standar Y-m-d (kompatibel penuh SQLite & MySQL)
     */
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

    public function penjemputResmi(): BelongsTo
    {
        return $this->belongsTo(PenjemputResmi::class, 'penjemput_resmi_id');
    }

    /**
     * Cek apakah anak berstatus tidak hadir (alpa, izin, sakit) pada tanggal tertentu.
     */
    public static function isTidakHadir(int $anakId, \Carbon\CarbonInterface|string $date): ?self
    {
        $targetDate = $date instanceof \Carbon\CarbonInterface
            ? $date->format('Y-m-d')
            : \Carbon\Carbon::parse($date)->format('Y-m-d');

        return self::where('anak_id', $anakId)
            ->whereDate('tanggal', $targetDate)
            ->whereIn('status', ['alpa', 'izin', 'sakit'])
            ->first();
    }

    /**
     * Ambil map [anak_id => status] untuk anak yang berstatus alpa, izin, atau sakit pada tanggal tertentu.
     */
    public static function tidakHadirMap(array $anakIds, \Carbon\CarbonInterface|string $date): array
    {
        if (empty($anakIds)) {
            return [];
        }

        $targetDate = $date instanceof \Carbon\CarbonInterface
            ? $date->format('Y-m-d')
            : \Carbon\Carbon::parse($date)->format('Y-m-d');

        return self::whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $targetDate)
            ->whereIn('status', ['alpa', 'izin', 'sakit'])
            ->pluck('status', 'anak_id')
            ->toArray();
    }

    /**
     * Konversi data kehadiran tanggal tertentu menjadi item timeline aktivitas (check-in, pulang, atau izin/sakit/alpa).
     */
    public static function toTimelineEvents(array $anakIds, \Carbon\CarbonInterface $date): \Illuminate\Support\Collection
    {
        if (empty($anakIds)) {
            return collect();
        }

        $kehadirans = self::with('pengasuh')
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $date->format('Y-m-d'))
            ->get();

        $events = collect();

        foreach ($kehadirans as $k) {
            if ($k->status === 'hadir') {
                $events->push((object) [
                    'id' => 'kehadiran-masuk-' . $k->id,
                    'anak_id' => $k->anak_id,
                    'waktu' => $k->jam_masuk ?: '07:00',
                    'kategori' => 'kehadiran',
                    'judul' => 'Kedatangan & Check-in Daycare',
                    'deskripsi' => $k->catatan ?: 'Ananda tiba di daycare dan melakukan check-in pagi.',
                    'foto_url' => null,
                    'pengasuh' => $k->pengasuh,
                    'detail' => [
                        'tipe_kehadiran' => 'masuk',
                        'status' => 'Hadir',
                    ],
                    'is_virtual_kehadiran' => true,
                ]);

                if (!empty($k->jam_pulang)) {
                    $penjemput = $k->dijemput_oleh ?: 'Orangtua / Wali Resmi';
                    $events->push((object) [
                        'id' => 'kehadiran-pulang-' . $k->id,
                        'anak_id' => $k->anak_id,
                        'waktu' => $k->jam_pulang,
                        'kategori' => 'kehadiran',
                        'judul' => 'Penjemputan & Kepulangan',
                        'deskripsi' => 'Dijemput oleh: ' . $penjemput . ($k->catatan ? ' — ' . $k->catatan : ''),
                        'foto_url' => null,
                        'pengasuh' => $k->pengasuh,
                        'detail' => [
                            'tipe_kehadiran' => 'pulang',
                            'status' => 'Pulang',
                            'dijemput_oleh' => $penjemput,
                        ],
                        'is_virtual_kehadiran' => true,
                    ]);
                }
            } else {
                $statusLabel = ucfirst($k->status);
                $waktuAbsen = $k->updated_at
                    ? $k->updated_at->copy()->timezone('Asia/Jakarta')->format('H:i')
                    : ($k->created_at ? $k->created_at->copy()->timezone('Asia/Jakarta')->format('H:i') : '07:00');
                $events->push((object) [
                    'id' => 'kehadiran-status-' . $k->id,
                    'anak_id' => $k->anak_id,
                    'waktu' => $waktuAbsen,
                    'kategori' => 'kehadiran',
                    'judul' => "Status Kehadiran: {$statusLabel}",
                    'deskripsi' => $k->catatan ?: "Anak tercatat {$statusLabel} pada pukul {$waktuAbsen} WIB. Kegiatan operasional tidak dilanjutkan.",
                    'foto_url' => null,
                    'pengasuh' => $k->pengasuh,
                    'detail' => [
                        'tipe_kehadiran' => 'status',
                        'status' => $statusLabel,
                    ],
                    'is_virtual_kehadiran' => true,
                ]);
            }
        }

        return $events;
    }
}
