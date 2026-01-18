<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    protected $fillable = [
        'session_id',
        'request_id',
        'message',
        'is_bot',
    ];

    protected $casts = [
        'is_bot' => 'boolean',
    ];

    /**
     * Get the request associated with this message.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(CitizenRequest::class, 'request_id');
    }

    /**
     * Scope to get messages by session.
     */
    public function scopeBySession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }
}
