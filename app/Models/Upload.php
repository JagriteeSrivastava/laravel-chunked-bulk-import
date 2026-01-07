<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $fillable = [
        'session_id',
        'filename',
        'original_name',
        'path',
        'mime_type',
        'status',
        'variants',
        'checksum',
        'total_chunks',
        'uploaded_chunks'
    ];

    protected $casts = [
        'variants' => 'array',
    ];
}
