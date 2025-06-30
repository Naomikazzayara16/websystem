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
        'project_guid',
        'title',
        'description',
        'start_date',
        'due_date',
        'request_date',
        'progress_percentage',
        'type_id',
        'level_id',
        'feature_id',
        'category_id',
        'priority_id',
        'status_id',
        'developer_guid',
        'requester_guid',
        'created_by',
        'updated_by',
        'board_guid',
        'assigned_to',
    ];

    public function project() {
        return $this->belongsTo(Project::class, 'project_guid', 'guid');
    }

    public function developer() {
        return $this->belongsTo(User::class, 'developer_guid', 'guid');
    }

    public function requester() {
        return $this->belongsTo(User::class, 'requester_guid', 'guid');
    }

    public function type() {
        return $this->belongsTo(ParameterDetail::class, 'type_id', 'id');
    }

    public function level() {
        return $this->belongsTo(ParameterDetail::class, 'level_id', 'id');
    }

    public function feature() {
        return $this->belongsTo(ParameterDetail::class, 'feature_id', 'id');
    }

    public function category() {
        return $this->belongsTo(ParameterDetail::class, 'category_id', 'id');
    }

    public function priority() {
        return $this->belongsTo(ParameterDetail::class, 'priority_id', 'id');
    }

    public function status() {
        return $this->belongsTo(ParameterDetail::class, 'status_id', 'id');
    }

    public function board()
    {
        return $this->belongsTo(Board::class, 'board_guid', 'guid');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to', 'guid');
    }
}