<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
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
        'leads_number',
        'leads_name',
        'office_guid',
        'company_guid',
        'client_guid',
        'network_guid',
        'pic_guid',
        'type_leads_id',
        'category_leads_id',
        'top_leads_id',
        'description',
        'status_leads_id',
        'price',
        'quotation_number',
        'sender_guid',
        'quotation_publish',
        'portofolio_publish',
        'client_email',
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
    public function type()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_leads_id');
    }

     /**
     * PROJECT CATEGORY OBJECT
     */
    public function category()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_leads_id');
    }

     /**
     * PROJECT STATUS OBJECT
     */
    public function status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_leads_id');
    }

     /**
     * PROJECT TOP OBJECT
     */
    public function top()
    {
        return $this->belongsTo(ParameterDetail::class, 'top_leads_id');
    }

    /**
     * PM OBJECT
     */
    public function network()
    {
        return $this->belongsTo(Network::class, 'network_guid');
    }

     /**
     * PIC OBJECT
     */
    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_guid');
    }

    /**
     * SENDER OBJECT
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_guid');
    }

    /**
     * LEADS DETAIL OBJECT
     */
    // public function leads_detail()
    // {
    //     return $this->hasMany(LeadsDetail::class, 'leads_guid');
    // }
}
