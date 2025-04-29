<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model
{
    use HasFactory, Uuid, SoftDeletes;
    /**
     * The primary key associated with the table.
     *
     * @var string
     */

    protected $primaryKey = "guid";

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
        'code',
        'office_name',
        'country_id',
        'province_id',
        'city_id',
        'address',
        'phone',
        'website',
        'socmed1',
        'socmed2',
        'socmed3',
        'latitude',
        'longitude',
        'created_by',
        'updated_by',
        'url_image'

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        // 'created_at',
        // 'updated_at'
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

    public function country()
    {
        return $this->belongsTo(Region::class, 'country_id');
    }

    public function province()
    {
        return $this->belongsTo(Region::class, 'province_id');
    }

    public function city()
    {
        return $this->belongsTo(Region::class, 'city_id');
    }
}
