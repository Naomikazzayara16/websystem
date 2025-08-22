<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ProductCommercial extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Laravel would correctly guess "product_commercials", but it's good practice to be explicit.
     *
     * @var string
     */
    protected $table = 'product_commercials';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'guid';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically create a UUID for new records
        static::creating(function ($model) {
            if (empty($model->guid)) {
                $model->guid = (string) Str::uuid();
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     * This now perfectly matches your migration file.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'guid',
        'name',
        'category_product_id', 
        'code',
        'status_product_id',   
        'description',
        'deck_file_url',
        'top_price',
        'bottom_price',
        'version',
        'pic_guid',
        'product_owner_guid',
        'created_by',
        'updated_by',
        'publish_date',
        'view_count',
        'deal_count',
        'url_demo',            
        'username_demo',       
        'password_demo',       
        'url_image',           
        'url_video',           
    ];

    /**
     * The attributes that should be cast.
     * Added casts for numeric types for better handling.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'publish_date' => 'date',
        'top_price'    => 'decimal:2',
        'bottom_price' => 'decimal:2',
        'view_count'   => 'integer',
        'deal_count'   => 'integer',
    ];


    public function guidelines()
    {
        return $this->hasMany(ProductCommercialGuideline::class, 'product_commercial_guid', 'guid');
    }

    public function category()
    {
        // Corrected the foreign key to match the migration
        return $this->belongsTo(ParameterDetail::class, 'category_product_id');
    }

    public function status()
    {
        // Corrected the foreign key to match the migration
        return $this->belongsTo(ParameterDetail::class, 'status_product_id');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_guid', 'guid');
    }

    public function product_owner()
    {
        return $this->belongsTo(User::class, 'product_owner_guid', 'guid');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'guid');
    }

    public function teamMembers()
    {    
        return $this->belongsToMany(
            User::class, 
            'product_commercial_members', 
            'product_commercial_guid', 
            'user_guid', 
            'guid', 
            'guid'
        );
    }
}