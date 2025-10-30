<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Room extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'room_name',
        'floor',
        'office_guid',
        'status_room_id',
        'created_by',
        'updated_by',
    ];

    protected $dates = ['created_at', 'updated_at', 'deleted_at'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->guid) {
                $model->guid = Str::uuid();
            }
        });
    }

    /**
     * Get the office that owns the room.
     */
    public function office()
    {
        return $this->belongsTo(Office::class, 'office_guid', 'guid');
    }

    /**
     * Get the status room parameter detail.
     */
    public function statusRoom()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_room_id', 'id');
    }
}

