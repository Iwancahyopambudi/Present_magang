<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Sertifikat extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'file_path'
    ];

    // RELASI KE USER
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}