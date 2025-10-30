# Usage Histories Fix Documentation

## Masalah yang Diperbaiki

1. **Data usage yang ditambahkan tidak tersimpan dengan baik dan tersimpan secara berulang (looping)**
2. **Staging mechanism tidak bekerja dengan benar**
3. **Data yang sudah tersimpan di database ikut tersimpan lagi saat form di-save**

## Perbaikan yang Dilakukan

### 1. Frontend (resources/views/dashboard/humanresources/inventory/usage_histories/index.blade.php)

#### a. Reset Staging Array
- **Baris 1264-1265**: Menambahkan reset `stagedUsageHistories = []` saat form edit dibuka
- **Baris 1679-1680**: Menambahkan reset saat form di-cancel
- **Baris 1677-1679**: Menambahkan reset setelah form berhasil di-submit

#### b. Duplicate Prevention
- **Baris 1490-1508**: Menambahkan pengecekan duplikat sebelum menambahkan data baru ke staging array
- Mengecek berdasarkan: date, old_user_guid, new_user_guid, old_room_guid, new_room_guid, status_usage_id

#### c. Debug Logging
- **Baris 1337**: Log saat loading existing usage histories
- **Baris 1354**: Log staged usage histories setelah loading
- **Baris 1397**: Log saat sync ke hidden field
- **Baris 1512-1513**: Log saat menambahkan usage history baru

### 2. Backend (app/Http/Controllers/InventoryController.php)

#### a. Enhanced Logging
- **Baris 285**: Log JSON yang diterima dari frontend
- **Baris 288**: Log jumlah items yang akan diproses
- **Baris 293**: Log saat skip existing data (yang memiliki guid)
- **Baris 315**: Log saat skip duplicate data
- **Baris 319**: Log saat membuat usage history baru

#### b. Existing Logic Validation
- Memastikan logic untuk skip data yang sudah ada (memiliki guid) tetap berfungsi
- Memastikan duplicate guard tetap berfungsi

## Flow yang Diperbaiki

### 1. Saat Form Edit Dibuka
1. Reset `stagedUsageHistories = []`
2. Load existing usage histories dari database
3. Map data ke format staging dengan `guid` yang ada
4. Render preview table

### 2. Saat Menambahkan Usage History Baru
1. Validate input (date required)
2. Check duplicate dalam staging array
3. Jika tidak duplikat, tambahkan ke staging array (tanpa guid)
4. Render ulang preview table

### 3. Saat Form Di-Save
1. Sync staging array ke hidden JSON field
2. Submit form ke backend
3. Backend hanya memproses item tanpa guid (data baru)
4. Backend skip item dengan guid (data existing)
5. Backend check duplicate di database sebelum insert

### 4. Saat Form Di-Cancel
1. Reset `stagedUsageHistories = []`
2. Navigate back ke list page

## Testing Flow

1. **Add usage -> save**: Data baru tersimpan
2. **Edit again**: Data existing muncul di preview table
3. **Add more usage**: Data baru ditambahkan ke staging
4. **Save**: Hanya data baru yang tersimpan, existing tidak duplikat
5. **Cancel**: Data baru tidak tersimpan, existing tetap ada

## Catatan Penting

- Data existing (yang sudah tersimpan di database) memiliki `guid`
- Data baru (yang belum tersimpan) tidak memiliki `guid` atau `guid: null`
- Backend menggunakan keberadaan `guid` untuk menentukan apakah data sudah ada atau baru
- Duplicate prevention dilakukan di 2 level: frontend (staging) dan backend (database)







