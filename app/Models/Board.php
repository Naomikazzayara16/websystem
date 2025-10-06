<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Uuid;

class Board extends Model
{
    use HasFactory, SoftDeletes, Uuid;

    protected $primaryKey = 'guid';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'project_guid',
        'updated_by',
        'created_by'
    ];

    public function getRouteKeyName()
    {
        return 'guid';
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_guid', 'guid');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'board_guid', 'guid');
    }
} 