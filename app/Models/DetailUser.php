<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class DetailUser extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    protected $fillable = [
        'user_id',
        'position',
        'phone',
        'address',
        'pendidikan',
        'institusi',
        'semester',
        'preferensi_kerja',
        'start_date',
        'end_date',
        'Skills',
        'Prestasi',
        'Project',
        'file',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cv')
            ->useDisk('public')
            ->singleFile();
    }
    
    protected static function booted(): void
    {
        static::deleting(function (DetailUser $detailUser) {
            // 1. Hapus record Archive yang terikat
            $detailUser->archives()->delete();

            // 2. Clear media Spatie (ini memicu pembersihan file + listener AppServiceProvider)
            $detailUser->clearMediaCollection();
        });
    }
}
