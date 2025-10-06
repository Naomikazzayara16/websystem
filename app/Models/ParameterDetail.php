<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParameterDetail extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'integer';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parameter_master_id',
        'parent_id',
        'value1',
        'value2',
        'value3',
        'icon',
        'description',
        'order_number',
        'is_default'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [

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
     * PARENT
     */
    public function parent()
    {
        return $this->belongsTo(ParameterDetail::class, 'parent_id', 'id');
    }

    public function parameter_master()
    {
        return $this->belongsTo(ParameterMaster::class, 'parameter_master_id', 'id');
    }
    
    public function leads_type()
    {
        return $this->hasMany(Lead::class, 'type_leads_id', 'id');
    }

    public function leads_category()
    {
        return $this->hasMany(Lead::class, 'category_leads_id', 'id');
    }

    public function leads_status()
    {
        return $this->hasMany(Lead::class, 'status_leads_id', 'id');
    }

    public function product_category()
    {
        return $this->hasMany(Product::class, 'category_product_id', 'id');
    }

    public function task()
    {
        return $this->hasMany(Task::class, 'status_task_id', 'id');
    }
}
