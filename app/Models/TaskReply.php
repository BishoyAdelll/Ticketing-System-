<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskReply extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'replied_by_name',
        'replied_by_email',
        'from_department_id',
        'next_department_id',
        'status',
        'reply_notes',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fromDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'from_department_id');
    }

    public function nextDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'next_department_id');
    }
}