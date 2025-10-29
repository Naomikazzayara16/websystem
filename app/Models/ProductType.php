<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductType extends Model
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
     * @var string
     */
    protected $keyType = 'integer';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_guid',
        'type_product_id',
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
     * TYPE OBJECT
     */
    public function type()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_product_id');
    }

    /**
     * PRODUCT OBJECT
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_guid');
    }

    /**
     * FEATURE OBJECT
     */
    public function feature()
    {
        return $this->hasMany(ProductTypeFeature::class, 'type_product_id');
    }
}
