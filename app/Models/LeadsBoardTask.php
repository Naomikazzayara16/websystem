<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadsBoardTask extends Model
{
    use HasFactory, Uuid, SoftDeletes;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'guid';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'board_guid',
        'parent_task_guid',
        'type_task_id',
        'level_task_id',
        'status_task_id',
        'category_task_id',
        'priority_task_id',
        'feature',
        'task',
        'start_date',
        'due_date',
        'assignee_guid',
        'progress',
        'requested',
        'requested_date'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * TASK OBJECT
     */
    public function board()
    {
        return $this->belongsTo(LeadsBoard::class, 'board_guid');
    }

    /**
     * PARENT OBJECT
     */
    public function parent()
    {
        return $this->belongsTo(LeadsBoardTask::class, 'parent_task_guid');
    }

    /**
     * SUB TASK OBJECT
     */
    public function subtasks()
    {
        return $this->hasMany(LeadsBoardTask::class, 'parent_task_guid');
    }

    /**
     * ASSIGNEE OBJECT
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_guid');
    }

    /**
     * TYPE OBJECT
     */
    public function type()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_task_id');
    }

    /**
     * LEVEL OBJECT
     */
    public function level()
    {
        return $this->belongsTo(ParameterDetail::class, 'level_task_id');
    }

    /**
     * PRIORITY OBJECT
     */
    public function priority()
    {
        return $this->belongsTo(ParameterDetail::class, 'priority_task_id');
    }

    /**
     * STATUS OBJECT
     */
    public function status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_task_id');
    }

    /**
     * CATEGORY OBJECT
     */
    public function category()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_task_id');
    }

    /**
     * HAS SUB TASK OBJECT
     */
    public function hasSubtasks()
    {
        return $this->subtasks()->count() > 0;
    }
}
