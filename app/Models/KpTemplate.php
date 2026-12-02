<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KpTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'judul',
        'deskripsi',
        'file_name',
        'file_path',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function existsOnDisk(): bool
    {
        return Storage::disk('local')->exists($this->file_path);
    }

    public function fullPath(): string
    {
        return Storage::disk('local')->path($this->file_path);
    }
}
