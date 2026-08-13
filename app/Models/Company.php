<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Model;

class Company extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'email',
        'address',
        'phone',
        'website',
    ];
    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('company_name');
            cache()->forget('company_logo');
        });
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('logo')
            ->useDisk('public')
            ->singleFile();
    }

}
