<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Task extends Model
{
    protected $fillable = [
        'ticket_id',
        'task_number',
        'uuid',
        'department_id',
        'user_id',
        'assigned_to',
        'priority_id',
        'status',
        'subject',
        'description',
        'attachments',
        'due_date',
        'closed_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'due_date' => 'date',
        'closed_at' => 'datetime',
    ];

    // توليد UUID أوتوماتيك عند إنشاء أي تاسك جديدة
    protected static function booted(): void
    {
        static::creating(function (Task $task) {
            if (empty($task->uuid)) {
                $task->uuid = (string) Str::uuid();
            }
        });
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(Priority::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TaskReply::class);
    }
}