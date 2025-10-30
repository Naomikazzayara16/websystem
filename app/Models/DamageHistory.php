<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DamageHistory extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'repair_date',
        'repair_cost',
        'description',
        'date_of_damage',
        'status_damage_id',
        'completion_date_of_repair',
        'inventory_guid',
        'user_repair_guid',
        'user_last_guid',
        'vendor_id',
        'vendor_guid',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'repair_date',
        'date_of_damage',
        'completion_date_of_repair',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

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

    public function userRepair()
    {
        return $this->belongsTo(User::class, 'user_repair_guid', 'guid');
    }

    public function userLast()
    {
        return $this->belongsTo(User::class, 'user_last_guid', 'guid');
    }

    public function statusDamage()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_damage_id', 'id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_guid', 'guid');
    }

    public function vendorLegacy()
    {
        return $this->belongsTo(ParameterDetail::class, 'vendor_id', 'id');
    }
}

