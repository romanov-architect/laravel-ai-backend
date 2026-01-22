<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIRequestLog extends Model
{
    protected $table = 'ai_request_logs';

    protected $fillable = [
        'user_id',
        'prompt',
        'type',
        'status',
        'response',
        'error_message',
        'tokens_used',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'tokens_used' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope to filter by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter by user
     */
    public function scopeByUser($query, string $userId)
    {
        return $query->where('user_id', $userId);
    }
}

