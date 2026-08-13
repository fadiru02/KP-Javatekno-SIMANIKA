<?php

namespace App\Models;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Content extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    protected $fillable = [
        'blog_id',
        'body',
        'video_url',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('content_files');
    }
}
