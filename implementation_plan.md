# Implementation Plan - Enhance Mata Kuliah CRUD & Styling

Enhance the Mata Kuliah (Course) CRUD functionality by adding missing fields and implementing a modern, responsive UI using Tailwind CSS 4, as specified in [agent-rules.md](file:///c:/xampp/htdocs/kampus-app/agent-rules.md).

## Proposed Changes

### Database & Model

#### [NEW] [2024_03_06_update_matkuls_table.php](file:///c:/xampp/htdocs/kampus-app/database/migrations/2026_03_06_195615_update_matkuls_table.php)
- Rename `kode` to `kode_mk`.
- Rename `nama` to `nama_mk`.
- Add columns: `sks` (integer), `semester` (integer), `ruangan` (string), `dosen` (string).

#### [MODIFY] [Matkul.php](file:///c:/xampp/htdocs/kampus-app/app/Models/Matkul.php)
- Update `$fillable` to include `kode_mk`, `nama_mk`, `sks`, `semester`, `jurusan`, `ruangan`, `dosen`.

### Logic

#### [MODIFY] [MatkulController.php](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php)
- Update [store](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#18-33) validation to include all new fields.
- Update [update](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#34-39) validation and logic.

### Styling & View

#### [MODIFY] [app.css](file:///c:/xampp/htdocs/kampus-app/resources/css/app.css)
- Incorporate the custom color palette and theme from [agent-rules.md](file:///c:/xampp/htdocs/kampus-app/agent-rules.md).

#### [MODIFY] [index.blade.php](file:///c:/xampp/htdocs/kampus-app/resources/views/matkul/index.blade.php)
- Completely rewrite the view using Tailwind CSS.
- Implement "Add Data" and "Edit Data" modals.
- Use Vanilla JavaScript for modal toggling and pre-filling edit data.
- Implement delete confirmation alert.

## Verification Plan

### Automated Tests
- Run `php artisan test` to ensure no regressions (if applicable).
- I will create a simple feature test `MatkulCrudTest.php` to verify the new fields and CRUD operations.
  - Run with: `php artisan test --filter MatkulCrudTest`

### Manual Verification
- Open the `/matkul` page in the browser.
- Verify the responsive table layout.
- Click "Tambah Data" and verify the modal appears.
- Submit "Tambah Data" and check for success message.
- Click "Edit" and verify the modal is pre-filled with correct data.
- Click "Hapus" and verify the confirmation alert.
- Verify the UI matches the color palette from [agent-rules.md](file:///c:/xampp/htdocs/kampus-app/agent-rules.md).
