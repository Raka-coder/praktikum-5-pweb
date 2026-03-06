# Dokumentasi Pengembangan Modul Mata Kuliah

Berikut adalah penjelasan teknis mengenai perubahan yang dilakukan pada bagian Database (Schema), Model, dan Controller.

## 1. Skema Database & Migrasi
Perubahan utama adalah penambahan field baru dan standarisasi penamaan kolom agar lebih deskriptif.

*   **File Migrasi Utama**: [2026_03_06_200134_update_matkuls_table.php](file:///c:/xampp/htdocs/kampus-app/database/migrations/2026_03_06_200134_update_matkuls_table.php)
*   **Perubahan Kolom**:
    *   `kode` diubah menjadi `kode_mk` (String, Unique).
    *   `nama` diubah menjadi `nama_mk` (String).
*   **Kolom Baru yang Ditambahkan**:
    *   `sks` (Integer): Jumlah beban SKS mata kuliah.
    *   `semester` (Integer): Semester berjalan untuk mata kuliah tersebut.
    *   `ruangan` (String, Nullable): Lokasi kelas.
    *   `dosen` (String, Nullable): Nama dosen pengampu.

## 2. Model Eloquent
Model telah diperbarui untuk mendukung *Mass Assignment* pada kolom-kolom baru.

*   **File Model**: [Matkul.php](file:///c:/xampp/htdocs/kampus-app/app/Models/Matkul.php)
*   **Properti `$fillable`**:
    ```php
    protected $fillable = [
        'kode_mk', 
        'nama_mk', 
        'sks', 
        'semester', 
        'jurusan', 
        'ruangan', 
        'dosen'
    ];
    ```

## 3. Controller Logic
Controller menangani logika CRUD (Create, Read, Update, Delete) dengan validasi data yang ketat.

*   **File Controller**: [MatkulController.php](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php)
*   **Fungsi Utama**:
    *   [index()](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#10-17): Mengambil semua data dari tabel `matkuls`.
    *   [store()](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#18-37): Memvalidasi data input (termasuk pengecekan `unique` pada `kode_mk`) sebelum menyimpannya ke database.
    *   [update()](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#38-56): Memperbarui data berdasarkan ID, dengan pengecualian validasi `unique` untuk data yang sedang diedit sendiri.
    *   [destroy()](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#56-63): Menghapus record mata kuliah secara permanen dari database.
*   **Validasi Contoh ([store](file:///c:/xampp/htdocs/kampus-app/app/Http/Controllers/MatkulController.php#18-37))**:
    ```php
    'kode_mk' => 'required|unique:matkuls,kode_mk|max:10',
    'sks' => 'required|integer|min:1|max:6',
    'semester' => 'required|integer|min:1|max:8',
    ```

---
**Catatan**: Pastikan untuk menjalankan `php artisan migrate` agar perubahan skema di atas diterapkan pada database lokal Anda.
