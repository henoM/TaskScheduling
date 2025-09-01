<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'assigned_to',
        'created_by',
        'status_id',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    /**
     * Get the user assigned to this task
     */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the user who created this task
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the status of this task
     */
    public function status()
    {
        return $this->belongsTo(TaskStatus::class, 'status_id');
    }
}
