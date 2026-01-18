<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestImage extends Model
{
    protected $fillable = [
        'request_id',
        'image_path',
        'original_name',
    ];

    /**
     * Get the request that owns the image.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(CitizenRequest::class, 'request_id');
    }

    /**
     * Get the full URL of the image.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}
