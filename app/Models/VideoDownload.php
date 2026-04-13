<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoDownload extends Model
{
    use HasFactory;

    protected $fillable = [
        'video_id',
        'format',
        'file_size',
        'ip_address',
        'user_agent'
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}