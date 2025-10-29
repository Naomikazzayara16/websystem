<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductFeature extends Model
{
    use HasFactory, SoftDeletes;
    /**
     * The primary key associated with the table.
     *
     * @var string
     */

    protected $primaryKey = "id";

    /**
     * The "type" of the primary key ID.
     *
     * @var integer
     */
    protected $keyType = 'integer';


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_guid',
        'parent_id',
        'level',
        'order_number',
        'feature_name',
        'description',
        'created_by',
        'updated_by',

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

    /**
     * FEATURE PARENT OBJECT
     */
    public function parent()
    {
        return $this->belongsTo(ProductFeature::class, 'parent_id');
    }

    /**
     * FEATURE SUB PARENT OBJECT
     */
    public function sub_feature()
    {
        return $this->hasMany(ProductFeature::class, 'parent_id');
    }

    /**
     * TYPE FEATURE OBJECT
     */
    public function type()
    {
        return $this->hasMany(ProductTypeFeature::class, 'feature_product_id');
    }


    /**
     * FEATURE PRODUCT OBJECT
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_guid');
    }
}
