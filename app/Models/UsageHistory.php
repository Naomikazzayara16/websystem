<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class UsageHistory extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'old_user_guid',
        'new_user_guid',
        'old_room_guid',
        'new_room_guid',
        'date',
        'status_usage_id',
        'inventory_guid',
        'created_by',
        'updated_by',
    ];

    protected $dates = ['date', 'created_at', 'updated_at', 'deleted_at'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->guid) {
                $model->guid = Str::uuid();
            }
        });
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_guid', 'guid');
    }

    public function oldUser()
    {
        return $this->belongsTo(User::class, 'old_user_guid', 'guid');
    }

    public function newUser()
    {
        return $this->belongsTo(User::class, 'new_user_guid', 'guid');
    }

    public function oldRoom()
    {
        return $this->belongsTo(Room::class, 'old_room_guid', 'guid');
    }

    public function newRoom()
    {
        return $this->belongsTo(Room::class, 'new_room_guid', 'guid');
    }

    public function statusUsage()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_usage_id', 'id');
    }
}

