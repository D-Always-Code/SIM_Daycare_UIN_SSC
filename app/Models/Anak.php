<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Anak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kelompok_id',
        'pengasuh_id',
        'nama_lengkap',
        'nama_panggilan',
        'nik',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'foto',
        'riwayat_alergi',
        'catatan_medis',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    protected $appends = ['usia'];

    public function getUsiaAttribute(): string
    {
        if (!$this->tanggal_lahir) return '-';
        $diff = Carbon::parse($this->tanggal_lahir)->diff(Carbon::now());
        if ($diff->y > 0) {
            return "{$diff->y} Thn {$diff->m} Bln";
        }
        return "{$diff->m} Bulan";
    }

    /**
     * Kembalikan URL foto anak yang valid (mendukung public/ maupun storage/), atau null jika file tidak ada.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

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

        return null;
    }

    /**
     * Unggah foto anak ke public/uploads/anak dan hapus file lama jika ada.
     */
    public function syncFoto(?\Illuminate\Http\UploadedFile $file): ?string
    {
        if (!$file) {
            return $this->foto;
        }

        $folder = 'uploads/anak';
        $dir = public_path($folder);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        if ($this->foto && file_exists(public_path($this->foto))) {
            @unlink(public_path($this->foto));
        }

        $filename = $file->hashName();
        $file->move($dir, $filename);

        return $folder . '/' . $filename;
    }

    public function orangtua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function pengasuh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengasuh_id');
    }

    public function kehadirans(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'anak_id');
    }

    public function kehadiranHariIni(): HasOne
    {
        return $this->hasOne(Kehadiran::class, 'anak_id')->whereDate('tanggal', Carbon::today());
    }

    public function aktivitasHarians(): HasMany
    {
        return $this->hasMany(AktivitasHarian::class, 'anak_id');
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'anak_id');
    }

    public function penjemputResmis(): HasMany
    {
        return $this->hasMany(PenjemputResmi::class, 'anak_id');
    }

    /**
     * Hanya anak yang sudah resmi diterima atau dibuat langsung oleh Admin (bukan pendaftar menunggu/ditolak).
     */
    public function scopeSudahDiterima($query)
    {
        return $query->where(function ($q) {
            $q->where('status_aktif', true)
              ->orWhereDoesntHave('pendaftarans')
              ->orWhereHas('pendaftarans', fn ($p) => $p->where('status', 'diterima'));
        });
    }
}
