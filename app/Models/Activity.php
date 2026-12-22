<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'communication_type',
        'communication_channel',
        'activity_time',
        'summary',
        'description',
        'outcome',
        'attachments',
    ];

    protected $casts = [
        'activity_time' => 'datetime',
        'attachments' => 'array',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}