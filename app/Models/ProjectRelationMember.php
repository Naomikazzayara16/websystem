<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProjectRelationMember extends Model
{
    use HasFactory, SoftDeletes;
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    public $incrementing = false;
    protected $primaryKey = null;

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
        'project_guid',
        'project_job_id',
        'pic_guid',
        'is_main_member',
        'created_by',
        'updated_by'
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
     * PROJECT OBJECT
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_guid');
    }

    /**
     * PROJECT JOB OBJECT
     */
    public function project_job()
    {
        return $this->belongsTo(ParameterDetail::class, 'project_job_id');
    }

    /**
     * PROJECT MEMBER OBJECT
     */
    public function project_member()
    {
        return $this->belongsTo(User::class, 'pic_guid');
    }
}
