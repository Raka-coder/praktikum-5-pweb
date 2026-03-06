# Walkthrough - Matkul CRUD Enhancement

I have successfully updated the Mata Kuliah (Course) module with a modern design and enhanced functionality.

## Changes Made

### 1. Database Schema
Created a new migration [2026_03_06_200134_update_matkuls_table.php](file:///c:/xampp/htdocs/kampus-app/database/migrations/2026_03_06_200134_update_matkuls_table.php) to:
- Rename `kode` to `kode_mk` and `nama` to `nama_mk`.
- Add fields: `sks`, `semester`, `ruangan`, `dosen`.
- Updated the [Matkul.php](file:///c:/xampp/htdocs/kampus-app/app/Models/Matkul.php) model with the new `$fillable` attributes.

### 2. Backend Logic
Updated [MatkulController.php](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php):
- Added validation for all new fields in [store](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#18-37) and [update](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#38-56).
- Implemented the [destroy](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#56-63) method for record deletion.
- Updated [web.php](file:///c:/xampp/htdocs/kampus-app/routes/web.php) with the new `DELETE` route.

### 3. Modern UI
Completely redesigned [index.blade.php](file:///c:/xampp/htdocs/kampus-app/resources/views/matkul/index.blade.php):
- **Tailwind CSS 4**: Implemented a responsive layout with the custom color palette from [agent-rules.md](file:///c:/xampp/htdocs/kampus-app/agent-rules.md).
- **Modals**: Added "Tambah Data" and "Edit Data" modals using Vanilla JavaScript.
- **Interactions**:
    - Pre-filling edit forms using JS.
    - Delete confirmation alerts.
    - Success/Error message notifications.
- **Design**: Premium look with Glassmorphism-style overlays and Lucide icons.

## Verification Required

As requested, please run the following commands in your terminal to finalize the update:

```powershell
# 1. Update the database schema
php artisan migrate

# 2. Compile the new styles
npm run build
```

Once running, you can visit the `/matkul` route to see the new dashboard.
