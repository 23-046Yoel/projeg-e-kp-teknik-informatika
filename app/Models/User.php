<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'identifier',
        'role',
        'sks',
        'status_akademik',
        'prodi',
        'instansi',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'sks' => 'integer',
    ];

    public function kpApplication(): HasOne
    {
        return $this->hasOne(KpApplication::class, 'mahasiswa_id')->latestOfMany();
    }

    public function bimbinganDosen(): HasMany
    {
        return $this->hasMany(KpApplication::class, 'dosen_id');
    }

    public function bimbinganMitra(): HasMany
    {
        return $this->hasMany(KpApplication::class, 'mitra_id');
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'mahasiswa' => 'Mahasiswa',
            'dosen' => 'Dosen Pembimbing & Penguji',
            'mitra' => 'Pembimbing Lapangan (Mitra)',
            'koordinator' => 'Koordinator KP',
            'tu' => 'Tata Usaha (TU) Prodi',
            default => ucfirst($this->role),
        };
    }

    public function dashboardRoute(): string
    {
        if ($this->role === 'mahasiswa') {
            return $this->kpApplication()->exists()
                ? route('mahasiswa.dashboard')
                : route('mahasiswa.pengajuan');
        }

        return match ($this->role) {
            'dosen' => route('dosen.dashboard'),
            'mitra' => route('mitra.dashboard'),
            'koordinator' => route('koordinator.dashboard'),
            'tu' => route('tu.dashboard'),
            default => route('login'),
        };
    }
}
