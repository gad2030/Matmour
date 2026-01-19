<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CitizenRequest extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'requests';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'visibility',
        'status',
        'submitter_name',
        'submitter_email',
        'ip_address',
        'latitude',
        'longitude',
        'is_approved',
    ];

    protected $casts = [
        'visibility' => 'string',
        'status' => 'string',
        'is_approved' => 'boolean',
    ];

    /**
     * Get the user that owns the request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of the request.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the images for the request.
     */
    public function images(): HasMany
    {
        return $this->hasMany(RequestImage::class, 'request_id');
    }

    /**
     * Get the chat messages for the request.
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'request_id');
    }

    /**
     * Get the status badge class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'status-pending',
            'in_progress' => 'status-in-progress',
            'completed' => 'status-completed',
            'rejected' => 'status-pending',
            default => 'status-pending',
        };
    }

    /**
     * Get the status label in Arabic.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'قيد المراجعة',
            'in_progress' => 'قيد التنفيذ',
            'completed' => 'تم الإنجاز',
            'rejected' => 'مرفوض',
            default => 'غير محدد',
        };
    }
}
