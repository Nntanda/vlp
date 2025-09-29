<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BestPracticeFile extends Model
{
    protected $fillable = [
        'best_practice_id',
        'filename',
        'original_filename',
        'file_path',
        'file_size',
        'file_type',
        'file_category',
        'mime_type',
        'width',
        'height',
        'download_count',
        'status',
        'description'
    ];

    protected $casts = [
        'file_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'download_count' => 'integer'
    ];

    public function bestPractice(): BelongsTo
    {
        return $this->belongsTo(BestPractice::class);
    }

    public function getFileUrl(): string
    {
        return \Storage::disk('s3')->url($this->file_path);
    }
}
