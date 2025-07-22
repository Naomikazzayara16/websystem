<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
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
        'project_number',
        'project_name',
        'office_guid',
        'company_guid',
        'client_guid',
        'commercial_guid',
        'pic_guid',
        'pm_guid',
        'type_project_id',
        'category_project_id',
        'top_project_id',
        'start_date',
        'due_date',
        'end_date',
        'information',
        'url_image',
        'progress',
        'description',
        'status_project_id',
        'leads_guid',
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
     * OFFICE OBJECT
     */
    public function office()
    {
        return $this->belongsTo(Office::class, 'office_guid');
    }

    /**
     * COMPANY OBJECT
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_guid');
    }

    /**
     * CLIENT OBJECT
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_guid');
    }

    /**
     * PROJECT TYPE OBJECT
     */
    public function project_type()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_project_id');
    }

     /**
     * PROJECT CATEGORY OBJECT
     */
    public function project_category()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_project_id');
    }

     /**
     * PROJECT STATUS OBJECT
     */
    public function project_status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_project_id');
    }

     /**
     * PROJECT TOP OBJECT
     */
    public function project_top()
    {
        return $this->belongsTo(ParameterDetail::class, 'top_project_id');
    }

    /**
     * PM OBJECT
     */
    public function project_pm()
    {
        return $this->belongsTo(User::class, 'pm_guid');
    }

     /**
     * PIC OBJECT
     */
    public function project_pic()
    {
        return $this->belongsTo(User::class, 'pic_guid');
    }

    /**
     * COMMERCIAL OBJECT
     */
    public function project_commercial()
    {
        return $this->belongsTo(User::class, 'commercial_guid');
    }

     /**
     * LEADS OBJECT
     */
    public function leads()
    {
        return $this->belongsTo(Lead::class, 'leads_guid');
    }

     /**
     * PROGRESS OBJECT
     */
    public function project_progress()
    {
        return $this->hasMany(ProjectRelationProgress::class, 'project_guid');
    }

    /**
     * PLATFORM OBJECT
     */
    public function project_service()
    {
        return $this->hasMany(ProjectRelationService::class, 'project_guid');
    }

    /**
     * INTEGRATION OBJECT
     */
    public function project_integration()
    {
        return $this->hasMany(ProjectRelationIntegration::class, 'project_guid');
    }

    /**
     * MEMBER OBJECT
     */
    public function project_member()
    {
        return $this->hasMany(ProjectRelationMember::class, 'project_guid');
    }

    /**
     * BOARD OBJECT 
     */
    public function board()
    {
        return $this->hasOne(Board::class, 'project_guid', 'guid');
    }
}
