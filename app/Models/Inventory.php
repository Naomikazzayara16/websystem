<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class Inventory extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'inventories_name',
        'brand',
        'purchase_date',
        'price',
        'residual_value',
        'useful_life',
        'description',
        'status_inventories_id',
        'category_inventories_id',
        'user_guid',
        'room_guid',
        'img_url',
        'vendor_id',
        'vendor_guid',
        'existing_inventory_code',
        'dokumen_url',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $dates = ['purchase_date', 'created_at', 'updated_at', 'deleted_at'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->guid) {
                $model->guid = Str::uuid();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_inventories_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_inventories_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_guid', 'guid');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_guid', 'guid');
    }

    public function vendorLegacy()
    {
        return $this->belongsTo(ParameterDetail::class, 'vendor_id', 'id');
    }

    public function usageHistories()
    {
        return $this->hasMany(UsageHistory::class, 'inventory_guid', 'guid');
    }

    public function damageHistories()
    {
        return $this->hasMany(DamageHistory::class, 'inventory_guid', 'guid');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_guid', 'guid');
    }

    public function depreciations()
    {
        return $this->hasMany(InventoriesDepreciation::class, 'inventory_guid', 'guid');
    }

    /**
     * Get current book value based on time elapsed since purchase date
     */
    public function getCurrentBookValue()
    {
        if (!$this->purchase_date || $this->useful_life <= 0 || $this->price <= 0) {
            return $this->price;
        }

        $purchaseDate = new \DateTime($this->purchase_date);
        $currentDate = new \DateTime();
        
        // Calculate months elapsed since purchase
        $monthsElapsed = $purchaseDate->diff($currentDate)->format('%r%a') / 30.44; // Average days per month
        $yearsElapsed = $monthsElapsed / 12;
        
        // If asset is still in first year or no time elapsed
        if ($yearsElapsed <= 0) {
            return $this->price;
        }

        // If beyond useful life, return residual value
        if ($yearsElapsed >= $this->useful_life) {
            return $this->residual_value;
        }

        // Calculate depreciation based on time elapsed
        $totalDepreciableAmount = $this->price - $this->residual_value;
        $annualDepreciation = $totalDepreciableAmount / $this->useful_life;
        $accumulatedDepreciation = $annualDepreciation * $yearsElapsed;
        
        return $this->price - $accumulatedDepreciation;
    }

    /**
     * Get total accumulated depreciation based on time elapsed since purchase date
     */
    public function getCurrentAccumulatedDepreciation()
    {
        if (!$this->purchase_date || $this->useful_life <= 0 || $this->price <= 0) {
            return 0;
        }

        $purchaseDate = new \DateTime($this->purchase_date);
        $currentDate = new \DateTime();
        
        // Calculate months elapsed since purchase
        $monthsElapsed = $purchaseDate->diff($currentDate)->format('%r%a') / 30.44; // Average days per month
        $yearsElapsed = $monthsElapsed / 12;
        
        // If asset is still in first year or no time elapsed
        if ($yearsElapsed <= 0) {
            return 0;
        }

        // If beyond useful life, return total depreciation
        if ($yearsElapsed >= $this->useful_life) {
            return $this->price - $this->residual_value;
        }

        // Calculate accumulated depreciation based on time elapsed
        $totalDepreciableAmount = $this->price - $this->residual_value;
        $annualDepreciation = $totalDepreciableAmount / $this->useful_life;
        
        return $annualDepreciation * $yearsElapsed;
    }
}