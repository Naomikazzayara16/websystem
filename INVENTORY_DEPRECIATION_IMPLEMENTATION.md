# Inventory Depreciation System Implementation

## Overview
Implementasi sistem depresiasi inventory yang mengoptimalkan perhitungan nilai aset berdasarkan konsep akuntansi straight-line depreciation.

## 🔄 Perubahan Struktur Database

### Tabel `inventories` (Updated)
Menyimpan **informasi dasar** yang tidak berubah otomatis:

**Field yang dipertahankan:**
- `guid` (PK) → ID unik aset
- `inventories_name`, `brand`, `description` → informasi umum
- `purchase_date` → tanggal pembelian
- `price` → harga beli
- `residual_value` → nilai sisa (manual input)
- `useful_life` → masa manfaat (tahun)
- `status_inventories_id`, `category_inventories_id` → FK status & kategori
- `user_guid`, `room_guid` → FK user & lokasi
- `vendor_id`, `vendor_guid` → FK vendor (legacy & new)
- `img_url`, `dokumen_url` → dokumentasi
- `existing_inventory_code` → kode inventory
- Timestamps dan soft deletes

**Field yang dihapus dari fillable:**
- `depreciation` → tidak lagi digunakan
- `price_in_year_1`, `price_in_year_2`, `price_in_year_3`, `price_in_year_4` → diganti dengan sistem depresiasi

### Tabel `inventories_depreciation` (New)
Menyimpan **hasil perhitungan depresiasi per periode**:

- `id` (PK)
- `inventory_guid` (FK → inventories.guid)
- `year_number` → tahun ke-n (1, 2, … sesuai `useful_life`)
- `depreciation_amount` → beban depresiasi tiap tahun = (harga – residual) ÷ useful_life
- `accumulated_depreciation` → total depresiasi sampai tahun itu
- `book_value` → nilai buku (harga – accumulated_depreciation)
- `created_at`, `updated_at`

## 📋 Model Changes

### 1. InventoriesDepreciation Model (New)
**Location:** `app/Models/InventoriesDepreciation.php`

**Key Features:**
- Relationship dengan Inventory model
- Method `getCurrentYearDepreciation()` untuk mendapatkan depresiasi tahun berjalan
- Method `generateDepreciationRecords()` untuk generate otomatis records depresiasi
- Casting untuk integer fields

### 2. Inventory Model (Updated)
**Location:** `app/Models/Inventory.php`

**Changes:**
- Removed deprecated fields dari fillable array
- Added relationship `depreciations()` dengan InventoriesDepreciation
- Added relationship `room()` dengan Room model
- Added method `getCurrentBookValue()` untuk nilai buku saat ini
- Added method `getCurrentAccumulatedDepreciation()` untuk akumulasi depresiasi

## 🎛️ Controller Changes

### InventoryController (Updated)
**Location:** `app/Http/Controllers/InventoryController.php`

**New Features:**
1. **Auto-generate depreciation records** saat create/update inventory
2. **Updated analytics** menggunakan data dari tabel depreciation
3. **New methods:**
   - `getDepreciationData($guid)` → mendapatkan data depresiasi
   - `regenerateDepreciation($guid)` → regenerate depreciation records
4. **Enhanced DataTable** dengan current_book_value dan current_accumulated_depreciation
5. **Updated viewData()** include depreciation data

## 🛣️ Routes Changes

**Added routes:**
```php
// Depreciation routes
Route::get('/{guid}/depreciation', [InventoryController::class, 'getDepreciationData'])
    ->name('finance-inventory-depreciation-data');
Route::post('/{guid}/depreciation/regenerate', [InventoryController::class, 'regenerateDepreciation'])
    ->name('finance-inventory-depreciation-regenerate');
```

## 🎨 View Changes

### Form Add (Updated)
**Added fields:**
- `residual_value` → Input nilai sisa dengan format currency
- `useful_life` → Input masa manfaat (tahun) dengan number type
- `user_guid` → Dropdown untuk responsible user

### Form Edit (Updated)
**Replaced old price_in_year fields with:**
- `residual_value_edit` → Edit nilai sisa
- `useful_life_edit` → Edit masa manfaat
- **Depreciation Summary (Read-only):**
  - Current Book Value display
  - Accumulated Depreciation display
- **Depreciation Schedule Table:**
  - Expandable table showing year-by-year depreciation
  - Toggle view dengan button "View Details"

### JavaScript Enhancements
**Added functions:**
- `loadDepreciationTable()` → populate depreciation table
- `formatCurrency()` → format currency display
- Toggle functionality untuk depreciation table
- Auto-populate current depreciation values saat edit

## 🔄 Business Logic

### Depreciation Calculation
**Formula:** `Annual Depreciation = (Purchase Price - Residual Value) / Useful Life`

**Example:**
Laptop seharga Rp 15,000,000 dengan residual value Rp 3,000,000 dan useful life 5 tahun:
- Annual Depreciation = (15,000,000 - 3,000,000) / 5 = Rp 2,400,000/tahun

**Depreciation Schedule:**
| Year | Depreciation | Accumulated | Book Value |
|------|-------------|-------------|------------|
| 1    | 2,400,000   | 2,400,000   | 12,600,000 |
| 2    | 2,400,000   | 4,800,000   | 10,200,000 |
| 3    | 2,400,000   | 7,200,000   | 7,800,000  |
| 4    | 2,400,000   | 9,600,000   | 5,400,000  |
| 5    | 2,400,000   | 12,000,000  | 3,000,000  |

### Auto-Generation Logic
1. **Saat Create:** Jika `useful_life > 0` dan `price > 0`, otomatis generate depreciation records
2. **Saat Update:** Jika ada perubahan pada `price`, `residual_value`, atau `useful_life`, hapus records lama dan generate ulang
3. **Current Values:** Perhitungan book value dan accumulated depreciation berdasarkan tahun saat ini

## 🧪 Testing

### Test Data Seeder
**Location:** `database/seeders/InventoryTestSeeder.php`

**Sample Data:**
- Laptop Dell Inspiron 15 (5 tahun, Rp 15M → Rp 3M)
- Printer HP LaserJet Pro (7 tahun, Rp 8M → Rp 1M)  
- Monitor Samsung 27" (6 tahun, Rp 4.5M → Rp 0.5M)
- Meja Kantor Kayu Jati (10 tahun, Rp 12M → Rp 2M)

**Run seeder:**
```bash
php artisan db:seed --class=InventoryTestSeeder
```

## 🔧 API Endpoints

### New Endpoints
1. **GET** `/finance-inventory/{guid}/depreciation`
   - Mendapatkan data depresiasi untuk inventory tertentu
   - Returns: depreciation records, current book value, accumulated depreciation

2. **POST** `/finance-inventory/{guid}/depreciation/regenerate`
   - Regenerate depreciation records
   - Useful untuk recalculation jika ada perubahan manual

### Enhanced Endpoints
1. **GET** `/finance-inventory/{guid}` (viewData)
   - Now includes depreciation data dan computed values

2. **GET** `/finance-inventory/datatable` (DataTable)
   - Added `current_book_value` dan `current_accumulated_depreciation` columns

## ✅ Benefits

1. **Automated Calculation:** Tidak perlu input manual price per tahun
2. **Accurate Depreciation:** Menggunakan formula akuntansi standard
3. **Real-time Values:** Current book value selalu akurat berdasarkan tanggal
4. **Audit Trail:** History lengkap depreciation per tahun
5. **Flexible:** Mudah adjust residual value dan useful life
6. **Analytics Ready:** Data terstruktur untuk reporting dan analytics

## 🚀 Usage Instructions

### Adding New Inventory
1. Fill basic information (name, brand, purchase date, etc.)
2. Set **Purchase Price** (harga perolehan)
3. Set **Residual Value** (nilai sisa setelah masa manfaat)
4. Set **Useful Life** (masa manfaat dalam tahun)
5. System akan otomatis generate depreciation schedule

### Editing Existing Inventory
1. Edit basic information as needed
2. Jika mengubah price/residual/useful life → system otomatis recalculate
3. View depreciation schedule dengan click "View Details"
4. Current book value dan accumulated depreciation otomatis terupdate

### Viewing Depreciation Data
- **In Edit Form:** Expandable depreciation table
- **API Access:** `/finance-inventory/{guid}/depreciation`
- **DataTable:** Current book value columns available

## 🔮 Future Enhancements

1. **Monthly Depreciation:** Extend ke perhitungan bulanan untuk akurasi lebih tinggi
2. **Different Methods:** Support declining balance atau sum-of-years-digits method
3. **Depreciation Reports:** Dedicated reporting module
4. **Batch Operations:** Bulk recalculation untuk multiple assets
5. **Integration:** Link dengan accounting system untuk journal entries

---

## 📞 Support

Jika ada pertanyaan atau issues terkait implementasi ini, silakan hubungi development team atau create issue di repository.





