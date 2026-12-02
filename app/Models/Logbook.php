<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'kp_application_id',
        'minggu_ke',
        'tanggal',
        'judul_kegiatan',
        'uraian',
        'lampiran_path',
        'lampiran_nama',
        'approved_dosen_at',
        'approved_mitra_at',
        'catatan_dosen',
        'catatan_mitra',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'approved_dosen_at' => 'datetime',
        'approved_mitra_at' => 'datetime',
    ];

    public function kpApplication(): BelongsTo
    {
        return $this->belongsTo(KpApplication::class);
    }

    public function isFullyApproved(): bool
    {
        return $this->approved_dosen_at !== null && $this->approved_mitra_at !== null;
    }
}
