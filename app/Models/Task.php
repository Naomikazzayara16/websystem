<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes, Uuid;

    protected $primaryKey = 'guid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'board_guid',
        'parent_task_guid',
        'type_id',
        'level_id',
        'feature',
        'task',
        'category_id',
        'start_date',
        'due_date',
        'assignee_guid',
        'priority_id',
        'percentage_progress',
        'status_id',
        'requester',
        'request_date'
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'request_date' => 'date',
        'percentage_progress' => 'integer'
    ];

    public function board()
    {
        return $this->belongsTo(Board::class, 'board_guid', 'guid');
    }

    public function parentTask()
    {
        return $this->belongsTo(Task::class, 'parent_task_guid', 'guid');
    }

    public function subtasks()
    {
        return $this->hasMany(Task::class, 'parent_task_guid', 'guid');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_guid', 'guid');
    }

    public function taskType()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_id', 'id');
    }

    public function taskLevel()
    {
        return $this->belongsTo(ParameterDetail::class, 'level_id', 'id');
    }

    public function taskPriority()
    {
        return $this->belongsTo(ParameterDetail::class, 'priority_id', 'id');
    }

    public function taskStatus()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_id', 'id');
    }

    public function taskCategory()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_id', 'id');
    }

    public function hasSubtasks()
    {
        return $this->subtasks()->count() > 0;
    }

    public function getTypeAttribute()
    {
        return $this->taskType ? $this->taskType->value1 : null;
    }

    public function getLevelAttribute()
    {
        return $this->taskLevel ? $this->taskLevel->value1 : null;
    }

    public function getCategoryAttribute()
    {
        return $this->taskCategory ? $this->taskCategory->value1 : null;
    }

    public function getPriorityAttribute()
    {
        return $this->taskPriority ? $this->taskPriority->value1 : null;
    }

    public function getStatusAttribute()
    {
        return $this->taskStatus ? $this->taskStatus->value1 : null;
    }
}