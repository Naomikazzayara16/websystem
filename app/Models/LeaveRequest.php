<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveRequest extends Model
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
        'user_request_guid',
        'approved_by_guid',
        'type_leave_id',
        'status_leave_id',
        'start_date',
        'end_date',
        'description',
        'reason',
        'date_requested',
        'approved_at',
        'created_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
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
     * REQUEST BY 
    */
    public function user_request(){
        return $this->belongsTo(User::class, 'user_request_guid', 'guid');
    }

    /** 
     * APPROVED BY 
    */
        public function user_approved(){
        return $this->belongsTo(User::class,'approved_by_guid', 'guid');
    }

    /** 
     * STATUS TYPE OBJECT
    */
        public function type_leave(){
        return $this->belongsTo(ParameterDetail::class, 'type_leave_id');
    }

    /** 
     * STATUS LEAVE OBJECT
    */
        public function status_leave(){
        return $this->belongsTo(ParameterDetail::class, 'status_leave_id');
    }

}
