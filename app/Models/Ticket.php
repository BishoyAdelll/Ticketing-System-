<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'project_name',
        'communication_type',
        'assigned_to',
        'ticket_creator',
        'client_name',
        'client_code',
        'item_ids',
        'sub_category',
        'channel_id',
        'type_id',
        'department_id',
        'department_category_id',
        'priority_id',
        'status_id',
        'attachments',
        'summary',
        'follow_up_date',
        'sla_due_at',
        'closed_at',
    ];

    protected $casts = [
        'item_ids' => 'array',
        'sub_category' => 'array',
        'attachments' => 'array',
        'follow_up_date' => 'date',
        'sla_due_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ticket_creator');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function departmentCategory(): BelongsTo
    {
        return $this->belongsTo(DepartmentCategory::class);
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(Priority::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}