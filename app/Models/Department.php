<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'name',
        'email',
        'cc_emails',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function departmentCategories(): HasMany
    {
        return $this->hasMany(DepartmentCategory::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}