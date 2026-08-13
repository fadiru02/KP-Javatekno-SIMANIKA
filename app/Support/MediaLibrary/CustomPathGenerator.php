<?php

namespace App\Support\MediaLibrary;

use App\Models\Blog;
use App\Models\DetailTask;
use App\Models\DetailUser;
use App\Models\Task;
use App\Models\TaskSubmission;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class CustomPathGenerator implements PathGenerator
{
    /**
     * Path utama tempat file asli disimpan.
     * Contoh hasil: task/5/nama-file.pdf
     */
    public function getPath(Media $media): string
    {
        return $this->basePath($media) . '/';
    }

    /**
     * Path untuk hasil konversi (thumbnail dsb).
     * Contoh hasil: task/5/conversions/nama-file-thumb.jpg
     */
    public function getPathForConversions(Media $media): string
    {
        return $this->basePath($media) . '/conversions/';
    }

    /**
     * Path untuk responsive images.
     */
    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->basePath($media) . '/responsive-images/';
    }

    /**
     * Tentukan folder dasar berdasarkan tipe model + id model.
     * Silakan sesuaikan mapping di bawah ini sesuai kebutuhan.
     */
    protected function basePath(Media $media): string
    {
        $folder = match ($media->model_type) {
            Task::class, DetailTask::class => 'task',
            TaskSubmission::class => 'task-submission',
            DetailUser::class => 'cv',
            Blog::class => 'blog',
            default => 'misc',
        };

        return $folder . '/' . $media->model_id;
    }
}