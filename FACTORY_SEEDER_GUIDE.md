# Factory dan Seeder Guide

## 📋 Overview

Aplikasi Pondok Pesantren ini sudah dilengkapi dengan factory dan seeder untuk testing dan development. Factory digunakan untuk membuat data dummy, sedangkan seeder digunakan untuk mengisi database dengan data awal.

## 🏭 Factory yang Tersedia

### 1. UserFactory

-   **File**: `database/factories/UserFactory.php`
-   **Model**: `App\Models\User`
-   **Fitur**: Membuat user dengan role yang berbeda (admin, ustadz, santri, orang_tua)

### 2. SantriFactory

-   **File**: `database/factories/SantriFactory.php`
-   **Model**: `App\Models\Santri`
-   **Fitur**:
    -   Membuat data santri lengkap
    -   State: `aktif()`, `alumni()`
    -   Data: NIS, nama, alamat, data orang tua, kesehatan, dll

### 3. UstadzFactory

-   **File**: `database/factories/UstadzFactory.php`
-   **Model**: `App\Models\Ustadz`
-   **Fitur**:
    -   Membuat data ustadz lengkap
    -   State: `aktif()`, `tetap()`
    -   Data: NIP, pendidikan, keahlian, gaji, dll

### 4. MuzakkiFactory

-   **File**: `database/factories/MuzakkiFactory.php`
-   **Model**: `App\Models\Muzakki`
-   **Fitur**:
    -   Membuat data muzakki lengkap
    -   State: `terverifikasi()`, `individu()`, `perusahaan()`
    -   Data: kode, nama, pekerjaan, penghasilan, dll

### 5. MustahikFactory

-   **File**: `database/factories/MustahikFactory.php`
-   **Model**: `App\Models\Mustahik`
-   **Fitur**:
    -   Membuat data mustahik lengkap
    -   State: `terverifikasi()`, `fakir()`, `miskin()`
    -   Data: kode, nama, kategori asnaf, kondisi ekonomi, dll

### 6. ZakatPaymentFactory

-   **File**: `database/factories/ZakatPaymentFactory.php`
-   **Model**: `App\Models\ZakatPayment`
-   **Fitur**:
    -   Membuat data pembayaran zakat
    -   State: `lunas()`, `fitrah()`, `mal()`
    -   Data: kode, jumlah, metode pembayaran, dll

### 7. ZakatDistributionFactory

-   **File**: `database/factories/ZakatDistributionFactory.php`
-   **Model**: `App\Models\ZakatDistribution`
-   **Fitur**:
    -   Membuat data distribusi zakat
    -   State: `terdistribusi()`, `uangTunai()`, `sembako()`
    -   Data: kode, jumlah, jenis bantuan, dll

### 8. FinancialTransactionFactory

-   **File**: `database/factories/FinancialTransactionFactory.php`
-   **Model**: `App\Models\FinancialTransaction`
-   **Fitur**:
    -   Membuat data transaksi keuangan
    -   State: `pemasukan()`, `pengeluaran()`, `spp()`, `gajiUstadz()`
    -   Data: kode, jenis, kategori, jumlah, dll

### 9. SubjectFactory

-   **File**: `database/factories/SubjectFactory.php`
-   **Model**: `App\Models\Subject`
-   **Fitur**:
    -   Membuat data mata pelajaran
    -   State: `alQuran()`, `hadits()`, `fiqih()`
    -   Data: kode, nama, kategori, jam pelajaran, dll

### 10. ScheduleFactory

-   **File**: `database/factories/ScheduleFactory.php`
-   **Model**: `App\Models\Schedule`
-   **Fitur**:
    -   Membuat data jadwal pelajaran
    -   State: `senin()`, `jumat()`, `pagi()`, `siang()`
    -   Data: kelas, mata pelajaran, ustadz, hari, jam, dll

### 11. AttendanceFactory

-   **File**: `database/factories/AttendanceFactory.php`
-   **Model**: `App\Models\Attendance`
-   **Fitur**:
    -   Membuat data kehadiran santri
    -   State: `hadir()`, `alpa()`, `sakit()`, `izin()`
    -   Data: santri, jadwal, status, jam masuk/keluar, dll

## 🌱 Seeder yang Tersedia

### 1. DatabaseSeeder

-   **File**: `database/seeders/DatabaseSeeder.php`
-   **Fungsi**: Seeder utama yang memanggil semua seeder lainnya
-   **Isi**: UserSeeder, ZakatTypeSeeder, AcademicYearSeeder, KelasSeeder, TestingSeeder

### 2. TestingSeeder

-   **File**: `database/seeders/TestingSeeder.php`
-   **Fungsi**: Membuat data dummy untuk testing
-   **Data**: Users, Santris, Ustadzs, Muzakkis, Mustahiks, ZakatTypes, ZakatPayments, ZakatDistributions, FinancialTransactions

### 3. SimpleTestingSeeder

-   **File**: `database/seeders/SimpleTestingSeeder.php`
-   **Fungsi**: Membuat data dummy dasar tanpa schedules dan attendances
-   **Data**: Semua data dasar untuk testing aplikasi

### 4. ScheduleAttendanceSeeder

-   **File**: `database/seeders/ScheduleAttendanceSeeder.php`
-   **Fungsi**: Membuat data schedules dan attendances (jika diperlukan)
-   **Data**: Schedules dan Attendances

## 🚀 Cara Penggunaan

### 1. Menjalankan Seeder Lengkap

```bash
php artisan db:seed
```

### 2. Menjalankan Seeder Tertentu

```bash
php artisan db:seed --class=TestingSeeder
php artisan db:seed --class=SimpleTestingSeeder
php artisan db:seed --class=ScheduleAttendanceSeeder
```

### 3. Reset Database dan Jalankan Seeder

```bash
php artisan migrate:fresh --seed
```

### 4. Menggunakan Factory di Tinker

```php
// Membuat 10 santri
App\Models\Santri::factory()->count(10)->create();

// Membuat santri aktif
App\Models\Santri::factory()->aktif()->create();

// Membuat ustadz tetap
App\Models\Ustadz::factory()->tetap()->create();

// Membuat pembayaran zakat lunas
App\Models\ZakatPayment::factory()->lunas()->create();
```

### 5. Menggunakan Factory di Seeder

```php
// Di dalam seeder
$santris = Santri::factory()->count(20)->aktif()->create();
$ustadzs = Ustadz::factory()->count(5)->tetap()->create();
$muzakkis = Muzakki::factory()->count(15)->terverifikasi()->create();
```

## 📊 Data yang Dihasilkan

Setelah menjalankan seeder, database akan berisi:

-   **Users**: 400+ user dengan berbagai role
-   **Santris**: 300+ santri dengan data lengkap
-   **Ustadzs**: 80+ ustadz dengan data lengkap
-   **Muzakkis**: 160+ muzakki dengan data lengkap
-   **Mustahiks**: 225+ mustahik dengan data lengkap
-   **Zakat Payments**: 210+ pembayaran zakat
-   **Zakat Distributions**: 120+ distribusi zakat
-   **Financial Transactions**: 300+ transaksi keuangan
-   **Subjects**: 6 mata pelajaran
-   **Classes**: 8 kelas
-   **Academic Years**: 2 tahun akademik

## 🔧 Kustomisasi

### Menambah Data Baru

1. Edit factory yang sesuai
2. Tambahkan state baru jika diperlukan
3. Jalankan seeder

### Mengubah Jumlah Data

1. Edit file seeder
2. Ubah parameter `count()` di factory
3. Jalankan seeder

### Menambah Seeder Baru

1. Buat file seeder baru: `php artisan make:seeder NamaSeeder`
2. Implementasikan method `run()`
3. Tambahkan ke `DatabaseSeeder.php`

## ⚠️ Catatan Penting

1. **Foreign Key Constraints**: Beberapa factory memerlukan data yang sudah ada (seperti classes, subjects, dll)
2. **Unique Constraints**: Factory menggunakan `unique()` untuk menghindari duplikasi
3. **Data Dependencies**: Pastikan data yang diperlukan sudah ada sebelum membuat data yang bergantung padanya
4. **Performance**: Untuk data dalam jumlah besar, pertimbangkan menggunakan `chunk()` atau `insert()`

## 🎯 Testing

Setelah menjalankan seeder, Anda dapat:

1. **Login ke Admin Panel**: http://localhost:8000/admin
2. **Username**: admin@ponpes.com
3. **Password**: password
4. **Test semua fitur** dengan data dummy yang sudah tersedia

## 📝 Contoh Penggunaan

```php
// Membuat 50 santri aktif
$santris = Santri::factory()->count(50)->aktif()->create();

// Membuat 20 pembayaran zakat fitrah
$payments = ZakatPayment::factory()->count(20)->fitrah()->create();

// Membuat 10 distribusi zakat sembako
$distributions = ZakatDistribution::factory()->count(10)->sembako()->create();

// Membuat 30 transaksi SPP
$transactions = FinancialTransaction::factory()->count(30)->spp()->create();
```

Dengan factory dan seeder ini, Anda dapat dengan mudah melakukan testing dan development aplikasi Pondok Pesantren dengan data yang realistis dan beragam.
