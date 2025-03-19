<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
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
        'code',
        'company_name',
        'institute',
        'address',
        'phone_number',
        'email',
        'url_image',
        'npwp',
        'url_website',
        'url_legal',
        'country_id',
        'city_id',
        'province_id',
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

    public function client(){
        return $this->hasMany(Client::class, 'company_guid', 'guid');
    }

    public function city(){
        return $this->belongsTo(Region::class, 'city_id', 'id');
    }

    public function province(){
        return $this->belongsTo(Region::class, 'province_id', 'id');
    }

    public function country(){
        return $this->belongsTo(Region::class, 'country_id', 'id');
    }
}
