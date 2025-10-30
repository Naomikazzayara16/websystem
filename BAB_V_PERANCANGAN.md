# BAB V PERANCANGAN

## V.1 Perancangan Sistem Secara Umum

Bab ini berisi rancangan sistem W System V2 yang dikembangkan untuk mendukung operasional internal PT Wahana Informasi dan Teknologi. Perancangan ini mencakup arsitektur sistem, teknologi yang digunakan, struktur database, dan komponen-komponen utama sistem. Metodologi yang digunakan dalam perancangan ini adalah parameter-driven architecture dan role-based access control (RBAC), di mana setiap elemen sistem dirancang berdasarkan kebutuhan bisnis dan standar keamanan yang ketat.

## V.2 Perancangan Sistem Secara Umum

### V.2.1 Arsitektur Sistem

W System V2 menggunakan arsitektur three-tier yang terdiri dari presentation layer (frontend), application layer (backend services), dan data layer (database). Sistem ini dirancang dengan pendekatan modular untuk meningkatkan skalabilitas dan maintainability.

```
[Frontend Layer] ↔ [Backend API] ↔ [Database Layer]
     ↑                    ↑              ↑
Blade Templates    Laravel Framework   MySQL Database
Tailwind CSS      REST API Endpoints   Parameter Tables
JavaScript        Business Logic       Audit Trail
```

**Komponen Arsitektur:**

1. **Presentation Layer (Frontend)**
   - Blade templating engine untuk rendering halaman
   - Tailwind CSS untuk styling konsisten
   - JavaScript dengan DataTables untuk interaktivitas
   - Responsive design untuk berbagai perangkat

2. **Application Layer (Backend)**
   - Laravel framework sebagai core application
   - REST API endpoints untuk komunikasi
   - Business logic dan validasi data
   - Role-based access control (RBAC)
   - Audit trail dan logging

3. **Data Layer (Database)**
   - MySQL sebagai primary database
   - Parameter-driven architecture
   - Optimized indexing untuk performa
   - Soft delete untuk data integrity

### V.2.2 Peran Sistem dalam Organisasi

W System V2 berperan sebagai platform internal yang mengintegrasikan berbagai proses bisnis PT WIT, khususnya dalam pengelolaan reimbursement dan inventory. Sistem ini menyediakan:

- **Standardisasi Proses**: Alur bisnis yang terstruktur dan konsisten
- **Kontrol Akses**: Pembatasan akses berdasarkan peran dan izin pengguna
- **Audit Trail**: Pelacakan perubahan data untuk compliance
- **Data Integrity**: Validasi berlapis untuk menjaga kualitas data
- **Performance Optimization**: Server-side processing untuk handling data besar

### V.2.3 Teknologi yang Digunakan

**Backend Technology Stack:**
- **Framework**: Laravel 10.x dengan fitur Eloquent ORM, Form Request Validation, dan Middleware
- **Database**: MySQL dengan optimasi indexing dan query performance
- **Security**: Spatie Permission untuk RBAC, CSRF protection, dan input sanitization
- **API**: RESTful API design dengan JSON response format

**Frontend Technology Stack:**
- **Template Engine**: Blade templating dengan komponen reusable
- **Styling**: Tailwind CSS untuk konsistensi design system
- **JavaScript**: jQuery dan DataTables untuk server-side processing
- **UI Components**: Modal, form validation, dan notification system

**Development Tools:**
- **Version Control**: GitLab untuk collaborative development
- **Database Management**: phpMyAdmin untuk database administration
- **Local Environment**: XAMPP untuk development dan testing
- **IDE**: Visual Studio Code dengan ekstensi PHP dan Laravel

## V.3 Perancangan Database

### V.3.1 Arsitektur Database

Database W System V2 dirancang dengan pendekatan parameter-driven architecture yang memungkinkan fleksibilitas dalam pengelolaan data referensi tanpa perlu modifikasi kode program.

**Struktur Utama:**
- **Master Tables**: ParameterMaster, ParameterDetail untuk enumerasi terpusat
- **Business Tables**: Reimbursement, ReimburseDetail, Inventory, Vendor, Room
- **Audit Tables**: UsageHistories, DamageHistories untuk tracking lifecycle
- **User Management**: Users, Roles, Permissions untuk RBAC

### V.3.2 Relasi Database

**Relasi Reimbursement:**
```
Reimbursement (1:N) ReimburseDetail
Reimbursement (N:1) ParameterDetail (kategori, status)
ReimburseDetail (N:1) ParameterDetail (tipe, status)
```

**Relasi Inventory:**
```
Inventory (N:1) Categories, Users, Vendors, Rooms
Inventory (1:N) UsageHistories, DamageHistories
UsageHistories (N:1) Users, Rooms
DamageHistories (N:1) Users, Vendors
```

### V.3.3 Optimasi Database

- **Indexing Strategy**: Index pada kolom yang frequently accessed (status, category, user_guid)
- **Query Optimization**: Penggunaan Eloquent ORM dengan eager loading
- **Data Integrity**: Foreign key constraints dan soft delete implementation
- **Performance**: Server-side processing untuk large datasets

## V.4 Perancangan Modul Reimbursement

### V.4.1 Alur Bisnis Reimbursement

**Status Flow:**
```
Draft → Submitted → Finish
```

**Detail Status Flow:**
```
Pending → Approved/Partial/Rejected
```

### V.4.2 Struktur Data Reimbursement

**Tabel Reimbursement:**
- guid (UUID, Primary Key)
- title (String, Judul reimbursement)
- category (String, Kategori pengeluaran)
- code (String, Kode unik)
- total_amount (Decimal, Total klaim)
- total_paid_amount (Decimal, Total yang dibayar)
- status_reimburse_id (FK, Status: Draft/Submitted/Finish)
- approved_by_guid (UUID, User yang menyetujui)
- approve_at (Timestamp, Waktu persetujuan)
- paid_by_guid (UUID, User yang memproses pembayaran)
- paid_at (Timestamp, Waktu pembayaran)
- created_by, updated_by (UUID, Audit trail)

**Tabel ReimburseDetail:**
- guid (UUID, Primary Key)
- reimbursement_guid (UUID, FK ke Reimbursement)
- description (Text, Deskripsi item)
- project (String, Nama project)
- type (String, Tipe pengeluaran)
- amount (Decimal, Nilai klaim)
- reimbursed_amount (Decimal, Nilai yang disetujui)
- status_reimburse_detail_id (Enum, Status detail)
- created_by, updated_by (UUID, Audit trail)

### V.4.3 Kontrol Akses Reimbursement

**Role-Based Permissions:**
- **User/Admin**: Create, Read, Update (status Draft), Submit
- **Approver/Finance**: Read, Approve, Reject, Mark as Paid
- **Super Admin**: Full access semua operasi

**Business Rules:**
- Hanya pemilik yang dapat edit status Draft
- Setelah Submitted, tidak dapat diubah oleh pemohon
- Status Finish bersifat final dan tidak dapat diubah
- Validasi: reimbursed_amount ≤ amount

## V.5 Perancangan Modul Inventory

### V.5.1 Struktur Data Inventory

**Tabel Inventories:**
- guid (UUID, Primary Key)
- inventory_name (String, Nama aset)
- brand (String, Merek aset)
- purchase_date (Date, Tanggal pembelian)
- price (Decimal, Harga pembelian)
- residual_value (Decimal, Nilai sisa)
- useful_life (Integer, Masa manfaat dalam tahun)
- depreciation (Decimal, Nilai penyusutan)
- description (Text, Deskripsi aset)
- status (Enum, Active/Damaged/Maintenance/Deleted)
- category_guid (UUID, FK ke Categories)
- user_guid (UUID, FK ke Users - penanggung jawab)
- room_guid (UUID, FK ke Rooms - lokasi)
- vendor_guid (UUID, FK ke Vendors - supplier)
- img_url (String, URL gambar aset)
- existing_inventory_code (String, Kode aset)

**Tabel Pendukung:**
- **Vendors**: vendor_name, contact, address, status
- **Rooms**: room_name, floor, office_guid, status
- **Categories**: category_name, description, status

### V.5.2 Lifecycle Management

**Usage Histories:**
- Tracking perpindahan aset antar user dan room
- Audit trail untuk accountability
- Status tracking untuk monitoring

**Damage Histories:**
- Recording kerusakan dan perbaikan
- Cost tracking untuk maintenance
- Vendor management untuk repair services

### V.5.3 CRUD Operations

**Create Operations:**
- Form validation dengan real-time feedback
- File upload untuk dokumentasi
- Auto-calculation untuk depreciation
- Reference data dari dropdown

**Read Operations:**
- Server-side processing dengan DataTables
- Multi-criteria filtering
- Export functionality
- Dashboard analytics

**Update Operations:**
- Status change tracking
- User assignment changes
- Location transfers
- Maintenance records

**Delete Operations:**
- Soft delete implementation
- Cascade handling untuk related data
- Audit trail preservation

## V.6 Perancangan Antarmuka Pengguna (UI/UX)

### V.6.1 Design System

**Color Palette:**
- Primary: Blue (#3B82F6)
- Secondary: Gray (#6B7280)
- Success: Green (#10B981)
- Warning: Yellow (#F59E0B)
- Danger: Red (#EF4444)

**Typography:**
- Headings: Inter font family
- Body text: System font stack
- Consistent sizing scale

**Components:**
- Buttons dengan hover states
- Form inputs dengan validation states
- Modal dialogs untuk detail/edit
- Notification system dengan SweetAlert

### V.6.2 Layout Structure

**Navigation:**
- Sidebar navigation dengan role-based menu
- Breadcrumb untuk page hierarchy
- User profile dropdown

**Content Areas:**
- Header dengan page title dan actions
- Main content dengan responsive grid
- Footer dengan system information

### V.6.3 Responsive Design

**Breakpoints:**
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

**Adaptive Features:**
- Collapsible sidebar pada mobile
- Stacked form layout pada small screens
- Touch-friendly button sizes

## V.6.4 Perancangan Halaman Inventory Item

### V.6.4.1 Layout Halaman Inventory Item

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Items
- Page title: "Inventory Items Management"
- Search bar dengan icon search
- Filter button untuk toggle filter panel
- Export button untuk export data
- Add Data button (dengan permission check)

**Filter Panel:**
- Category filter (dropdown dari categories table)
- Status filter (dropdown dari status options)
- User filter (dropdown dari users table - PIC)
- Vendor filter (dropdown dari vendors table)
- Type filter (dropdown dari types table)

**DataTable Section:**
- Server-side processing dengan pagination
- Columns: 
  - NO (row number)
  - NAME (inventory name + brand)
  - CODE (existing inventory code)
  - VENDOR (vendor name)
  - STATUS (status badge)
  - ACTION (action buttons)
- Status badges dengan color coding
- Quick action buttons per row: View Detail, Edit, Delete

### V.6.4.2 Form Create/Edit Inventory Item

**Section 1: Basic Information**
- Inventory Name (text input, required)
- Brand (text input, required)
- Purchase Date (date picker dengan flatpickr, required)
- Price (currency input dengan format Rupiah, required)
- Description (textarea, optional)

**Section 2: Category and Status**
- Category (dropdown dari categories table, required)
- Status (dropdown dari status options, required)
- Existing Inventory Code (text input, optional)

**Section 3: Assignment Information**
- User (dropdown dari users table - PIC, required)
- Room (dropdown dari rooms table, optional)
- Vendor (dropdown dari vendors table, required)

**Section 4: Financial Information**
- Useful Life (number input, tahun, required)
- Residual Value (currency input, optional)
- Depreciation (calculated field, readonly)

**Section 5: Documentation**
- Image (file upload, optional)
- Document (file upload, optional)

**Action Buttons:**
- Save (untuk create/update)
- Cancel (kembali ke list)

### V.6.4.3 Detail View Inventory Item

**Header Information (read-only):**
- Inventory Name, Brand, Category
- Current Status dengan color-coded badge
- Assigned User dan Room Location
- Purchase Information (Date, Price, Vendor)
- Asset Code dan Description

**Financial Information Display:**
- Current Book Value (calculated, readonly)
- Depreciation Information
- Useful Life dan Residual Value

**General Information Display:**
- Vendor Information
- Category Information
- User Assignment
- Brand Information
- Purchase Date

**Quick Actions:**
- Edit Information
- View Usage History
- View Damage History

## V.6.5 Perancangan Halaman Inventory Usage Histories

### V.6.5.1 Layout Halaman Usage Histories

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Usage Histories
- Page title: "Asset Usage Tracking"
- Action buttons: "Add New Transfer", "Export Report", "Generate Summary"
- Filter panel dengan dropdown:
  - Inventory Item (dropdown dari inventories table)
  - Old User (dropdown dari users table)
  - New User (dropdown dari users table)
  - Old Room (dropdown dari rooms table)
  - New Room (dropdown dari rooms table)
  - Date range picker untuk transfer date
  - Status (dropdown: Active, Maintenance, Damaged, Deleted)

**DataTable Section:**
- Server-side processing dengan pagination
- Columns:
  - Inventory Name, Old User, New User, Old Room, New Room, Transfer Date, Status, Actions
- Status badges dengan color coding
- Quick action buttons: View Detail, Edit, Delete

### V.6.5.2 Form Create/Edit Usage History

**Section 1: Asset Information**
- Inventory Item (dropdown dari inventories table, required)
- Current Status (readonly, dari inventory status)

**Section 2: Transfer Details**
- Old User (dropdown dari users table, required)
- New User (dropdown dari users table, required)
- Old Room (dropdown dari rooms table, required)
- New Room (dropdown dari rooms table, required)
- Transfer Date (date picker, required)
- Transfer Reason (textarea, optional)

**Section 3: Status Update**
- New Status (dropdown: Active, Maintenance, Damaged, required)
- Status Notes (textarea, optional)
- Effective Date (date picker, auto-filled dengan current date)

**Action Buttons:**
- Save Transfer
- Save and Create Another
- Cancel
- Preview Changes

### V.6.5.3 Detail View Usage History

**Header Information:**
- Inventory Item details
- Transfer information (from-to details)
- Transfer date dan reason
- Current status

**Timeline View:**
- Chronological history of all transfers
- User changes dengan timestamps
- Room changes dengan timestamps
- Status changes dengan reasons

**Related Information:**
- Current assignment details
- Previous assignments
- Future planned transfers (if any)

## V.6.6 Perancangan Halaman Inventory Damage Histories

### V.6.6.1 Layout Halaman Damage Histories

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Damage Histories
- Page title: "Asset Damage & Repair Tracking"
- Action buttons: "Report New Damage", "Export Report", "Generate Summary"
- Filter panel dengan dropdown:
  - Inventory Item (dropdown dari inventories table)
  - Damage Status (dropdown: Active, Maintenance, Damaged, Deleted)
  - Repair Status (dropdown: Pending, In Progress, Completed, Cancelled)
  - Vendor (dropdown dari vendors table)
  - Date range picker untuk damage date
  - Cost range filter untuk repair cost

**DataTable Section:**
- Server-side processing dengan pagination
- Columns:
  - Inventory Name, Damage Date, Description, Repair Cost, Status, Vendor, Completion Date, Actions
- Status badges dengan color coding:
  - Pending: Yellow badge
  - In Progress: Blue badge
  - Completed: Green badge
  - Cancelled: Red badge
- Quick action buttons: View Detail, Edit, Delete, Mark Complete

### V.6.6.2 Form Create/Edit Damage History

**Section 1: Asset Information**
- Inventory Item (dropdown dari inventories table, required)
- Current Status (readonly, dari inventory status)

**Section 2: Damage Details**
- Date of Damage (date picker, required)
- Damage Description (textarea, required)
- Damage Severity (dropdown: Minor, Moderate, Major, Critical, required)
- Damage Category (dropdown: Physical, Electrical, Software, Other, required)
- Reported By (dropdown dari users table, required)
- Damage Photos (multiple file upload, optional)

**Section 3: Repair Information**
- Repair Status (dropdown: Pending, In Progress, Completed, Cancelled, required)
- Assigned Vendor (dropdown dari vendors table, optional)
- Repair Cost (currency input, optional)
- Repair Description (textarea, optional)
- Repair Start Date (date picker, optional)
- Expected Completion Date (date picker, optional)
- Actual Completion Date (date picker, optional)

**Section 4: Documentation**
- Repair Photos (multiple file upload, optional)
- Repair Receipts (file upload, optional)
- Warranty Information (text input, optional)
- Additional Notes (textarea, optional)

**Action Buttons:**
- Save Damage Report
- Save and Create Another
- Mark as Completed
- Cancel
- Preview Report

### V.6.6.3 Detail View Damage History

**Header Information:**
- Inventory Item details
- Damage information (date, description, severity)
- Repair status dan progress
- Cost information

**Timeline View:**
- Damage report date
- Repair assignment date
- Repair start date
- Repair completion date
- Status changes dengan timestamps

**Related Information:**
- Vendor details dan contact
- Repair documentation
- Cost breakdown
- Warranty information

**Quick Actions:**
- Update Repair Status
- Add Repair Photos
- Generate Repair Report
- Close Damage Case

## V.6.7 Perancangan Halaman Room Management

### V.6.7.1 Layout Halaman Room Management

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Rooms
- Page title: "Room Management"
- Action buttons: "Add New Room", "Export Data", "Import Data"
- Filter panel dengan dropdown:
  - Office (dropdown dari offices table)
  - Floor (text input atau dropdown)
  - Status (dropdown: Active, Inactive, Deleted)
  - Room Type (dropdown: Office, Meeting Room, Storage, Other)

**DataTable Section:**
- Server-side processing dengan pagination
- Columns:
  - Room Name, Floor, Office, Room Type, Status, Capacity, Current Occupancy, Actions
- Status badges dengan color coding:
  - Active: Green badge
  - Inactive: Gray badge
  - Deleted: Red badge
- Quick action buttons per row: View Detail, Edit, Delete, View Inventory

### V.6.7.2 Form Create/Edit Room

**Section 1: Basic Information**
- Room Name (text input, required)
- Floor (text input, required)
- Office (dropdown dari offices table, required)
- Room Type (dropdown: Office, Meeting Room, Storage, Other, required)
- Description (textarea, optional)

**Section 2: Room Details**
- Capacity (number input, optional)
- Room Size (text input, optional)
- Room Number/Code (text input, optional)
- Status (dropdown: Active, Inactive, required)

**Section 3: Facilities**
- Available Facilities (checkbox list: AC, WiFi, Projector, Whiteboard, etc.)
- Special Requirements (textarea, optional)
- Access Control (dropdown: Public, Restricted, Private, required)

**Action Buttons:**
- Save Room
- Save and Add Another
- Cancel
- Preview

### V.6.7.3 Detail View Room

**Header Information:**
- Room Name, Floor, Office
- Room Type dan Status
- Capacity dan current occupancy
- Room facilities

**Tabs Navigation:**
- **Overview**: Basic information dan facilities
- **Inventory**: List of assets in this room
- **Usage History**: Room usage tracking
- **Maintenance**: Room maintenance records

**Quick Actions:**
- Edit Room Information
- View Room Inventory
- Generate Room Report
- Deactivate Room

## V.6.8 Perancangan Halaman Vendor Management

### V.6.8.1 Layout Halaman Vendor Management

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Vendors
- Page title: "Vendor Management"
- Action buttons: "Add New Vendor", "Export Data", "Import Data"
- Filter panel dengan dropdown:
  - Vendor Type (dropdown: Supplier, Service Provider, Repair Service, Other)
  - Status (dropdown: Active, Inactive, Deleted)
  - Location (text input untuk city/region)
  - Rating (dropdown: 1-5 stars)

**DataTable Section:**
- Server-side processing dengan pagination
- Columns:
  - Vendor Name, Contact Person, Phone, Email, Type, Status, Rating, Actions
- Status badges dengan color coding:
  - Active: Green badge
  - Inactive: Gray badge
  - Deleted: Red badge
- Quick action buttons per row: View Detail, Edit, Delete, View Transactions

### V.6.8.2 Form Create/Edit Vendor

**Section 1: Basic Information**
- Vendor Name (text input, required)
- Vendor Type (dropdown: Supplier, Service Provider, Repair Service, Other, required)
- Business Registration Number (text input, optional)
- Tax ID (text input, optional)
- Description (textarea, optional)

**Section 2: Contact Information**
- Contact Person (text input, required)
- Phone Number (text input, required)
- Email Address (email input, required)
- Website (url input, optional)
- Alternative Contact (text input, optional)

**Section 3: Address Information**
- Street Address (textarea, required)
- City (text input, required)
- State/Province (text input, required)
- Postal Code (text input, required)
- Country (text input, required)

**Section 4: Business Details**
- Payment Terms (dropdown: Net 30, Net 60, COD, Prepaid, required)
- Currency (dropdown: IDR, USD, EUR, required)
- Rating (number input 1-5, optional)
- Notes (textarea, optional)
- Status (dropdown: Active, Inactive, required)

**Action Buttons:**
- Save Vendor
- Save and Add Another
- Cancel
- Preview

### V.6.8.3 Detail View Vendor

**Header Information:**
- Vendor Name, Type, Status
- Contact information
- Business details
- Rating dan payment terms

**Tabs Navigation:**
- **Overview**: Basic information dan contact details
- **Transactions**: Purchase history dan transactions
- **Inventory**: Items supplied by this vendor
- **Repairs**: Repair services provided
- **Documents**: Contracts dan agreements

**Quick Actions:**
- Edit Vendor Information
- Add New Transaction
- View Purchase History
- Generate Vendor Report

## V.6.9 Perancangan Dashboard Inventory

### V.6.9.1 Layout Dashboard Inventory

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory
- Page title: "Inventory Dashboard"
- Analytics section dengan back button
- Action buttons: "Add New Item", "Generate Report", "Export Data"

**Main Content Sections:**

**Section 1: Key Metrics Cards**
- **Total Items**: Count dengan icon file-edit (purple card)
- **Total Asset Value**: Currency dengan icon coins (sky card)
- **Active Items**: Count dengan icon check-circle (emerald card)
- **Office-wise Distribution**: Dynamic cards untuk setiap office

**Section 2: Charts and Visualizations**
- **Inventory by Category**: Pie chart dengan legend
- **Inventory per Room**: Bar chart untuk distribusi per ruangan
- **Purchases Value per Month**: Area chart untuk trend 12 bulan
- **Initial vs Residual Value**: Stacked chart per kategori
- **Depreciation Trend**: Line chart untuk trend depresiasi
- **Vendors Analysis**: 
  - Top Vendors by Asset Count (chart)
  - Top Vendors by Purchase Value (chart)

**Section 3: Interactive Elements**
- Clickable charts untuk drill-down
- Responsive grid layout (xl:grid-cols-12)
- ApexCharts integration untuk visualizations
- Real-time data updates

### V.6.9.2 Dashboard Components

**Analytics Cards Structure:**
```html
<div class="xl:col-span-4 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
    <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
        <i data-lucide="file-edit"></i>
    </div>
    <div class="mt-4">
        <p class="text-slate-400 text-xs">Total</p>
        <h5>{{ $total }}</h5>
    </div>
</div>
```

**Chart Components:**
- **Category Chart**: Pie chart dengan ApexCharts
- **Room Bar Chart**: Bar chart untuk distribusi per room
- **Monthly Area Chart**: Area chart untuk trend pembelian
- **Stacked Value Chart**: Stacked chart untuk initial vs residual value
- **Depreciation Chart**: Line chart untuk trend depresiasi
- **Vendor Charts**: Multiple charts untuk analisis vendor

**Color Coding:**
- Purple: Total items
- Sky: Asset value
- Emerald: Active items
- Dynamic colors untuk office distribution

## V.6.10 Perancangan Dashboard Reimbursement

### V.6.10.1 Layout Dashboard Reimbursement

**Header Section:**
- Breadcrumb navigation: Dashboard > Finance > Reimbursement
- Page title: "Reimbursement Dashboard"
- Analytics section dengan back button
- Action buttons: "Add New Request", "Generate Report", "Export Data"

**Main Content Sections:**

**Section 1: Key Metrics Cards**
- **Total Reimbursement**: Count dengan icon wallet (purple card)
- **Approved Amount**: Currency dengan icon check-circle (green card)
- **Rejected Amount**: Currency dengan icon x-circle (red card)

**Section 2: Charts and Visualizations**
- **Category Breakdown**: Pie chart dengan legend untuk distribusi kategori
- **Status Breakdown**: Pie chart dengan legend untuk distribusi status

**Section 3: Interactive Elements**
- Clickable charts untuk drill-down
- Responsive grid layout (xl:grid-cols-12)
- ApexCharts integration untuk visualizations
- Real-time data updates

### V.6.10.2 Dashboard Components

**Analytics Cards Structure:**
```html
<div class="xl:col-span-4 flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-6">
    <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-10">
        <i data-lucide="wallet"></i>
    </div>
    <div class="mt-4">
        <p class="text-slate-400 text-xs font-medium">Total Reimbursement</p>
        <h5 class="text-2xl font-bold text-slate-800 dark:text-zink-100">{{ $total_reimbursements }}</h5>
    </div>
</div>
```

**Chart Components:**
- **Category Chart**: Pie chart dengan ApexCharts untuk breakdown kategori
- **Status Chart**: Pie chart dengan ApexCharts untuk breakdown status
- Chart legends dengan flex layout untuk responsive display

**Color Coding:**
- Purple: Total reimbursement
- Green: Approved amount
- Red: Rejected amount

### V.6.10.3 Form Create/Edit Reimbursement Request

**Section 1: Header Information**
- Title (text input, required)
- Category (dropdown dari categories table, required)
- Code (auto-generate, readonly)

**Section 2: Detail Items (Dynamic Form)**
- Add Detail button untuk menambah item
- Dynamic form untuk multiple items dengan fields:
  - Title/Description (text input, required)
  - Project (text input, optional)
  - Type (dropdown dari types table, required)
  - Amount (currency input dengan format Rupiah, required)
- Remove button untuk setiap item
- Total Amount (calculated, readonly)

**Section 3: Summary**
- Total Amount (calculated, readonly)
- Status indicator
- Action buttons: Save as Draft, Submit, Cancel

### V.6.10.4 Detail View Reimbursement Request

**Header Information (read-only):**
- Title, Category, Code
- Current Status dengan color-coded badge
- Total Amount dan Status
- Submission Information

**Detail Items Table:**
- List semua detail items
- Description, Project, Type, Amount
- Status per item (Pending, Approved, Partial, Rejected)

**Quick Actions:**
- Edit Information (jika status Draft)
- Submit (jika status Draft)
- View Approval History

## V.6.11 Perancangan Halaman Reimbursement Approval

### V.6.11.1 Layout Halaman Reimbursement Approval

**Header Section:**
- Breadcrumb navigation: Dashboard > Finance > Reimbursement > Approval
- Page title: "Reimbursement Approval"
- Search bar dengan icon search
- Filter button untuk toggle filter panel
- Export button untuk export data

**Filter Panel:**
- Category filter (dropdown dari categories table)
- Status filter (dropdown dari status options)
- PIC filter (dropdown dari users table)
- Type filter (dropdown dari types table)

**DataTable Section:**
- Server-side processing dengan pagination
- Columns: 
  - NO (row number)
  - TITLE (reimbursement title)
  - CATEGORY (category name)
  - STATUS (status badge)
  - AMOUNT (total amount)
  - ACTION (action buttons)
- Status badges dengan color coding
- Quick action buttons per row: View Detail, Approve, Reject

### V.6.11.2 Detail View untuk Approval

**Header Information (read-only):**
- Title, Category, Code
- Requester information
- Submission date
- Current status

**Detail Items Table:**
- Columns: Description, Project, Type, Amount, Reimbursed Amount, Status
- Editable fields untuk Approver:
  - Reimbursed Amount (dengan validasi ≤ Amount)
  - Status Detail (dropdown: Pending/Approved/Partial/Rejected)
  - Notes (textarea untuk catatan approval)

**Approval Actions:**
- Total Amount Claimed vs Total Approved
- Approve All button (set semua detail ke Approved)
- Reject All button (set semua detail ke Rejected)
- Final Approve button (mengubah header status ke Finish)
- Save Progress (menyimpan perubahan tanpa finalisasi)

## V.6.12 Perancangan Dashboard Usage Histories

### V.6.12.1 Layout Dashboard Usage Histories

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Usage Histories
- Page title: "Usage Histories Dashboard"
- Analytics section dengan back button
- Action buttons: "Add New Transfer", "Generate Report", "Export Data"

**Main Content Sections:**

**Section 1: Key Metrics Cards**
- **Total Items**: Count dengan icon package (purple card)
- **Total Asset Value**: Currency dengan icon coins (sky card)
- **Active Transfers**: Count dengan icon check-circle (emerald card)

**Section 2: Charts and Visualizations**
- **Transfer Trends**: Line chart untuk trend perpindahan
- **User Distribution**: Pie chart untuk distribusi per user
- **Room Distribution**: Bar chart untuk distribusi per room

**Section 3: Interactive Elements**
- Clickable charts untuk drill-down
- Responsive grid layout
- ApexCharts integration untuk visualizations
- Real-time data updates

### V.6.12.2 Dashboard Components

**Analytics Cards Structure:**
```html
<div class="analytics-card flex flex-col bg-purple-100 dark:bg-purple-500/20 rounded-md p-4">
    <div class="flex justify-center items-center bg-purple-500 text-white rounded-md size-8">
        <i data-lucide="package" class="size-4"></i>
    </div>
    <div class="mt-3">
        <p class="text-slate-400 text-xs">Total Items</p>
        <h5 class="truncate">{{ $total }}</h5>
    </div>
</div>
```

**Chart Components:**
- **Transfer Trends**: Line chart untuk analisis trend
- **User Distribution**: Pie chart untuk distribusi user
- **Room Distribution**: Bar chart untuk distribusi room

## V.6.13 Perancangan Dashboard Damage Histories

### V.6.13.1 Layout Dashboard Damage Histories

**Header Section:**
- Breadcrumb navigation: Dashboard > Human Resources > Inventory > Damage Histories
- Page title: "Damage Histories Dashboard"
- Analytics section dengan back button
- Action buttons: "Report New Damage", "Generate Report", "Export Data"

**Main Content Sections:**

**Section 1: Key Metrics Cards**
- **Total Damages**: Count dengan icon alert-triangle (orange card)
- **Repair Costs**: Currency dengan icon dollar-sign (red card)
- **Pending Repairs**: Count dengan icon clock (yellow card)
- **Completed Repairs**: Count dengan icon check-circle (green card)

**Section 2: Charts and Visualizations**
- **Damage Trends**: Line chart untuk trend kerusakan
- **Repair Status**: Pie chart untuk distribusi status perbaikan
- **Cost Analysis**: Bar chart untuk analisis biaya perbaikan
- **Vendor Performance**: Chart untuk performa vendor perbaikan

**Section 3: Interactive Elements**
- Clickable charts untuk drill-down
- Responsive grid layout
- ApexCharts integration untuk visualizations
- Real-time data updates

### V.6.13.2 Dashboard Components

**Analytics Cards Structure:**
```html
<div class="analytics-card flex flex-col bg-orange-100 dark:bg-orange-500/20 rounded-md p-4">
    <div class="flex justify-center items-center bg-orange-500 text-white rounded-md size-8">
        <i data-lucide="alert-triangle" class="size-4"></i>
    </div>
    <div class="mt-3">
        <p class="text-slate-400 text-xs">Total Damages</p>
        <h5 class="truncate">{{ $total_damages }}</h5>
    </div>
</div>
```

**Chart Components:**
- **Damage Trends**: Line chart untuk analisis trend kerusakan
- **Repair Status**: Pie chart untuk distribusi status
- **Cost Analysis**: Bar chart untuk analisis biaya
- **Vendor Performance**: Chart untuk performa vendor

**Color Coding:**
- Orange: Total damages
- Red: Repair costs
- Yellow: Pending repairs
- Green: Completed repairs

## V.7 Perancangan Alur Kerja Sistem

### V.7.1 Login dan Autentikasi

**Login Flow:**
1. User mengakses halaman login
2. Input kredensial (username/password)
3. Sistem validasi melalui Laravel Auth
4. Session creation dengan role assignment
5. Redirect ke dashboard berdasarkan role
6. Permission check untuk setiap akses halaman

### V.7.2 Reimbursement Workflow

**Submit Process:**
1. User membuat reimbursement baru (status: Draft)
2. Menambahkan detail items dengan validasi
3. Submit mengubah status ke Submitted
4. Notifikasi ke approver
5. Approver review dan approve/reject items
6. Final approval mengubah status ke Finish
7. Payment processing dan audit trail

### V.7.3 Inventory Management Workflow

**Asset Lifecycle:**
1. **Acquisition**: Input data inventory baru
2. **Assignment**: Penetapan penanggung jawab dan lokasi
3. **Usage Tracking**: Monitoring penggunaan aset
4. **Maintenance**: Recording perbaikan dan maintenance
5. **Disposal**: Soft delete atau status change

**CRUD Operations:**
1. **Create**: Form input dengan validasi real-time
2. **Read**: DataTables dengan server-side processing
3. **Update**: Modal edit dengan status tracking
4. **Delete**: Soft delete dengan confirmation

### V.7.4 Dashboard dan Reporting

**Dashboard Components:**
- Summary cards untuk key metrics
- Charts untuk data visualization
- Recent activities feed
- Quick action buttons

**Reporting Features:**
- Export data ke Excel/PDF
- Filter berdasarkan periode dan kategori
- Summary statistics
- Audit trail reports

## V.8 Perancangan Keamanan dan Kontrol Akses

### V.8.1 Role-Based Access Control (RBAC)

**Role Hierarchy:**
- **Super Admin**: Full system access
- **Admin**: Module management access
- **Approver/Finance**: Approval and payment access
- **User**: Basic CRUD operations

**Permission Matrix:**
- **Read**: View data dan reports
- **Create**: Add new records
- **Update**: Modify existing data
- **Delete**: Remove records (soft delete)
- **Approve**: Approval workflows
- **Export**: Data export functionality

### V.8.2 Data Security

**Input Validation:**
- Server-side validation dengan Form Request
- Client-side validation dengan JavaScript
- SQL injection prevention dengan Eloquent ORM
- XSS protection dengan output escaping

**Session Management:**
- Secure session configuration
- CSRF token protection
- Session timeout handling
- Multi-device session control

### V.8.3 Audit Trail

**Tracking Requirements:**
- User actions logging
- Data change history
- System access logs
- Error logging dan monitoring

**Compliance Features:**
- Data retention policies
- Privacy protection
- Regulatory compliance
- Backup dan recovery procedures

## V.9 Perancangan Performa dan Optimasi

### V.9.1 Database Optimization

**Indexing Strategy:**
- Primary key indexing
- Foreign key indexing
- Composite indexes untuk frequent queries
- Query optimization dengan EXPLAIN

**Query Performance:**
- Eager loading untuk N+1 problem prevention
- Query caching untuk repeated operations
- Database connection pooling
- Slow query monitoring

### V.9.2 Frontend Optimization

**Loading Performance:**
- Asset minification dan compression
- CDN untuk static resources
- Lazy loading untuk large datasets
- Progressive loading untuk better UX

**DataTables Optimization:**
- Server-side processing untuk large datasets
- Pagination untuk memory management
- Search dan filter optimization
- AJAX loading untuk dynamic content

### V.9.3 Caching Strategy

**Application Caching:**
- Route caching untuk performance
- Config caching untuk settings
- View caching untuk compiled templates
- Query result caching untuk frequent data

**Database Caching:**
- Query result caching
- Session data caching
- Configuration caching
- Temporary data caching

## V.10 Perancangan Testing dan Quality Assurance

### V.10.1 Testing Strategy

**Unit Testing:**
- Model testing untuk business logic
- Controller testing untuk API endpoints
- Service testing untuk complex operations
- Validation testing untuk data integrity

**Integration Testing:**
- Database integration testing
- API endpoint testing
- Authentication flow testing
- Permission system testing

**User Acceptance Testing:**
- Workflow testing dengan real scenarios
- UI/UX testing untuk usability
- Performance testing dengan large datasets
- Security testing untuk vulnerabilities

### V.10.2 Quality Assurance

**Code Quality:**
- PSR coding standards compliance
- Code review process
- Documentation standards
- Version control best practices

**System Quality:**
- Performance monitoring
- Error tracking dan logging
- User feedback collection
- Continuous improvement process

---

*Bab V ini menjelaskan perancangan komprehensif W System V2 yang mencakup aspek teknis, fungsional, dan non-fungsional untuk memastikan sistem dapat beroperasi dengan optimal sesuai kebutuhan bisnis PT Wahana Informasi dan Teknologi.*
