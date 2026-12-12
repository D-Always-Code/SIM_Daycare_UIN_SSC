<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp',
        'alamat',
        'foto_profil',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role Helper Methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPengasuh(): bool
    {
        return $this->role === 'pengasuh';
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orangtua';
    }

    /**
     * Kembalikan URL foto profil yang valid (mendukung public/ maupun storage/), atau null jika file tidak ada.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto_profil)) {
            return null;
        }

        if (str_starts_with($this->foto_profil, 'http://') || str_starts_with($this->foto_profil, 'https://')) {
            return $this->foto_profil;
        }

        $path = ltrim($this->foto_profil, '/');
        if (file_exists(public_path($path))) {
            return '/' . $path;
        }

        if (file_exists(public_path('storage/' . $path))) {
            return '/storage/' . $path;
        }

        return null;
    }

    /**
     * Unggah atau hapus foto profil user ke public/uploads/profil.
     */
    public function syncFotoProfil(?\Illuminate\Http\UploadedFile $file, bool $hapus = false): ?string
    {
        if ($hapus && $this->foto_profil) {
            if (file_exists(public_path($this->foto_profil))) {
                @unlink(public_path($this->foto_profil));
            }
            return null;
        }

        if (!$file) {
            return $this->foto_profil;
        }

        $folder = 'uploads/profil';
        $dir = public_path($folder);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        if ($this->foto_profil && file_exists(public_path($this->foto_profil))) {
            @unlink(public_path($this->foto_profil));
        }

        $filename = $file->hashName();
        $file->move($dir, $filename);

        return $folder . '/' . $filename;
    }

    // Relations
    public function anaks(): HasMany
    {
        return $this->hasMany(Anak::class, 'user_id');
    }

    public function kelompok(): HasOne
    {
        return $this->hasOne(Kelompok::class, 'pengasuh_utama_id');
    }

    public function kelompoks(): BelongsToMany
    {
        return $this->belongsToMany(Kelompok::class, 'kelompok_pengasuh', 'user_id', 'kelompok_id')->withTimestamps();
    }

    /**
     * Dapatkan kelompok aktif penugasan pengasuh (baik sebagai koordinator maupun anggota tim pengasuh).
     */
    public function getKelompokAktifAttribute(): ?Kelompok
    {
        return $this->kelompoks->first() 
            ?? $this->kelompok 
            ?? Kelompok::where('pengasuh_utama_id', $this->id)->first();
    }

    /**
     * Cek apakah pengasuh bertindak sebagai koordinator di kelompok aktifnya.
     */
    public function getIsKoordinatorAttribute(): bool
    {
        $kelompok = $this->kelompokAktif;
        return $kelompok !== null && $kelompok->pengasuh_utama_id === $this->id;
    }

    public function anakAsuh(): HasMany
    {
        return $this->hasMany(Anak::class, 'pengasuh_id');
    }

    public function kehadiransDicatat(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'pengasuh_id');
    }

    public function aktivitasDicatat(): HasMany
    {
        return $this->hasMany(AktivitasHarian::class, 'pengasuh_id');
    }
}
