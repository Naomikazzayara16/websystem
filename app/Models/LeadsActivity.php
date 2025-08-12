<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadsActivity extends Model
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
        'leads_guid',
        'pic_guid',
        'type_activity_id',
        'status_activity_id',
        'parent_id',
        'title',
        'description',
        'start_date',
        'end_date',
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
     * LEADS OBJECT
     */
    public function leads()
    {
        return $this->belongsTo(Lead::class, 'leads_guid');
    }

    /**
     * PIC OBJECT
     */
    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_guid');
    }

    /**
     * ACTIVITY STATUS OBJECT
     */
    public function status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_activity_id');
    }

    /**
     * ACTIVITY TYPE OBJECT
     */
    public function type()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_activity_id');
    }
}
