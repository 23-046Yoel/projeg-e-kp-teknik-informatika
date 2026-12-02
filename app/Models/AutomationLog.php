<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutomationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'kp_application_id',
        'kode_task',
        'judul',
        'detail',
        'status',
    ];

    public function kpApplication(): BelongsTo
    {
        return $this->belongsTo(KpApplication::class);
    }
}
