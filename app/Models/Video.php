<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform',
        'video_url',
        'title',
        'thumbnail_url',
        'download_links',
        'status',
        'requested_at',
        'processed_at'
    ];

    protected $casts = [
        'download_links' => 'array',
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function downloads()
    {
        return $this->hasMany(VideoDownload::class);
    }
}