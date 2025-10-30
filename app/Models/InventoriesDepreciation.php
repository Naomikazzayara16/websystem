<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoriesDepreciation extends Model
{
    protected $table = 'inventories_depreciation';
    
    protected $fillable = [
        'inventory_guid',
        'year_number',
        'depreciation_amount',
        'accumulated_depreciation',
        'book_value',
    ];

    protected $casts = [
        'year_number' => 'integer',
        'depreciation_amount' => 'integer',
        'accumulated_depreciation' => 'integer',
        'book_value' => 'integer',
    ];

    /**
     * Relationship to inventory
     */
    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_guid', 'guid');
    }

    /**
     * Get current depreciation info based on time elapsed since purchase date
     */
    public static function getCurrentDepreciationInfo($inventoryGuid)
    {
        $inventory = Inventory::where('guid', $inventoryGuid)->first();
        if (!$inventory || !$inventory->purchase_date || $inventory->useful_life <= 0) {
            return null;
        }

        $purchaseDate = new \DateTime($inventory->purchase_date);
        $currentDate = new \DateTime();
        
        // Calculate months elapsed since purchase
        $monthsElapsed = $purchaseDate->diff($currentDate)->format('%r%a') / 30.44;
        $yearsElapsed = $monthsElapsed / 12;
        
        if ($yearsElapsed <= 0) {
            return [
                'years_elapsed' => 0,
                'current_book_value' => $inventory->price,
                'accumulated_depreciation' => 0,
                'annual_depreciation' => ($inventory->price - $inventory->residual_value) / $inventory->useful_life
            ];
        }

        $totalDepreciableAmount = $inventory->price - $inventory->residual_value;
        $annualDepreciation = $totalDepreciableAmount / $inventory->useful_life;
        
        if ($yearsElapsed >= $inventory->useful_life) {
            return [
                'years_elapsed' => $inventory->useful_life,
                'current_book_value' => $inventory->residual_value,
                'accumulated_depreciation' => $totalDepreciableAmount,
                'annual_depreciation' => $annualDepreciation
            ];
        }

        $accumulatedDepreciation = $annualDepreciation * $yearsElapsed;
        $currentBookValue = $inventory->price - $accumulatedDepreciation;

        return [
            'years_elapsed' => $yearsElapsed,
            'current_book_value' => $currentBookValue,
            'accumulated_depreciation' => $accumulatedDepreciation,
            'annual_depreciation' => $annualDepreciation
        ];
    }

    /**
     * Calculate and generate depreciation records for an inventory
     */
    public static function generateDepreciationRecords($inventoryGuid)
    {
        $inventory = Inventory::where('guid', $inventoryGuid)->first();
        if (!$inventory || $inventory->useful_life <= 0) {
            return false;
        }

        // Delete existing depreciation records
        self::where('inventory_guid', $inventoryGuid)->delete();

        $price = $inventory->price;
        $residualValue = $inventory->residual_value;
        $usefulLife = $inventory->useful_life;

        // Calculate annual depreciation
        $annualDepreciation = ($price - $residualValue) / $usefulLife;

        // Generate records for each year
        for ($year = 1; $year <= $usefulLife; $year++) {
            $accumulatedDepreciation = $annualDepreciation * $year;
            $bookValue = $price - $accumulatedDepreciation;

            self::create([
                'inventory_guid' => $inventoryGuid,
                'year_number' => $year,
                'depreciation_amount' => (int) $annualDepreciation,
                'accumulated_depreciation' => (int) $accumulatedDepreciation,
                'book_value' => (int) $bookValue,
            ]);
        }

        return true;
    }
}




