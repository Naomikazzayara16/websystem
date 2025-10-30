<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\InventoriesDepreciation;
use App\Models\ParameterDetail;
use App\Models\User;
use App\Models\Room;
use App\Models\Vendor;
use Illuminate\Support\Str;

class InventoryTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get required reference data
        $category = ParameterDetail::where('parameter_master_id', config('constant.inventory_category_master', 35))
            ->first();
        $status = ParameterDetail::where('parameter_master_id', config('constant.inventory_status_master', 36))
            ->first();
        $user = User::where('status_user_id', config('constant.employee_status_active', 1))
            ->first();
        $room = Room::first();
        $vendor = Vendor::first();

        if (!$category || !$status || !$user) {
            $this->command->warn('Required reference data not found. Please run other seeders first.');
            return;
        }

        // Create test inventory items with varied purchase dates for testing depreciation logic
        $inventories = [
            [
                'inventories_name' => 'Laptop Dell Inspiron 15',
                'brand' => 'Dell',
                'purchase_date' => '2023-01-15', // ~2 years ago
                'price' => 15000000, // 15 million
                'residual_value' => 3000000, // 3 million
                'useful_life' => 5,
                'description' => 'Laptop untuk keperluan kantor - dibeli 2 tahun lalu',
                'existing_inventory_code' => 'IT-LAP-001',
            ],
            [
                'inventories_name' => 'Printer HP LaserJet Pro',
                'brand' => 'HP',
                'purchase_date' => '2024-06-20', // ~4 months ago
                'price' => 8000000, // 8 million
                'residual_value' => 1000000, // 1 million
                'useful_life' => 7,
                'description' => 'Printer laser untuk dokumen kantor - dibeli 4 bulan lalu',
                'existing_inventory_code' => 'IT-PRT-001',
            ],
            [
                'inventories_name' => 'Monitor Samsung 27 inch',
                'brand' => 'Samsung',
                'purchase_date' => '2022-11-10', // ~2+ years ago
                'price' => 4500000, // 4.5 million
                'residual_value' => 500000, // 0.5 million
                'useful_life' => 6,
                'description' => 'Monitor untuk workstation - dibeli lebih dari 2 tahun lalu',
                'existing_inventory_code' => 'IT-MON-001',
            ],
            [
                'inventories_name' => 'Meja Kantor Kayu Jati',
                'brand' => 'Furniture Co',
                'purchase_date' => '2021-08-05', // ~3+ years ago
                'price' => 12000000, // 12 million
                'residual_value' => 2000000, // 2 million
                'useful_life' => 10,
                'description' => 'Meja kantor dari kayu jati solid - dibeli lebih dari 3 tahun lalu',
                'existing_inventory_code' => 'FUR-DSK-001',
            ],
            [
                'inventories_name' => 'AC Sharp 1.5 PK',
                'brand' => 'Sharp',
                'purchase_date' => date('Y-m-d', strtotime('-1 month')), // 1 month ago
                'price' => 6000000, // 6 million
                'residual_value' => 500000, // 0.5 million
                'useful_life' => 8,
                'description' => 'AC untuk ruang meeting - dibeli 1 bulan lalu',
                'existing_inventory_code' => 'AC-001',
            ],
        ];

        foreach ($inventories as $inventoryData) {
            $inventory = Inventory::create([
                'guid' => Str::uuid(),
                'inventories_name' => $inventoryData['inventories_name'],
                'brand' => $inventoryData['brand'],
                'purchase_date' => $inventoryData['purchase_date'],
                'price' => $inventoryData['price'],
                'residual_value' => $inventoryData['residual_value'],
                'useful_life' => $inventoryData['useful_life'],
                'description' => $inventoryData['description'],
                'status_inventories_id' => $status->id,
                'category_inventories_id' => $category->id,
                'user_guid' => $user->guid,
                'room_guid' => $room ? $room->guid : null,
                'vendor_guid' => $vendor ? $vendor->guid : null,
                'existing_inventory_code' => $inventoryData['existing_inventory_code'],
            ]);

            // Generate depreciation records
            InventoriesDepreciation::generateDepreciationRecords($inventory->guid);

            // Display current depreciation info for debugging
            $currentBookValue = $inventory->getCurrentBookValue();
            $currentAccumulatedDepreciation = $inventory->getCurrentAccumulatedDepreciation();
            
            $purchaseDate = new \DateTime($inventory->purchase_date);
            $currentDate = new \DateTime();
            $monthsElapsed = $purchaseDate->diff($currentDate)->format('%r%a') / 30.44;
            $yearsElapsed = round($monthsElapsed / 12, 2);
            
            $this->command->info("Created inventory: {$inventory->inventories_name}");
            $this->command->info("  Purchase Date: {$inventory->purchase_date} ({$yearsElapsed} years elapsed)");
            $this->command->info("  Current Book Value: Rp " . number_format($currentBookValue, 0, ',', '.'));
            $this->command->info("  Accumulated Depreciation: Rp " . number_format($currentAccumulatedDepreciation, 0, ',', '.'));
            $this->command->info("  ---");
        }

        $this->command->info('Inventory test data seeded successfully!');
    }
}




