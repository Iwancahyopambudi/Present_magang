<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'mentor',
        'category',
        'keterangan',
        'file_path'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
