# DOKUMEN PANDUAN PENGEMBANGAN DAN INTEGRASI TIM
# TVS_STOK_SPAREPART
## Website Laravel, Mobile Flutter, REST API, dan Database Railway

**Nama Proyek:** TVS_STOK_SPAREPART  
**Nama Sistem:** Sistem Informasi Pengelolaan Sparepart Motor  
**Platform:** Website Laravel dan Android Flutter  
**Database:** MySQL Railway  
**Backend dan REST API:** Laravel  
**Mobile Framework:** Flutter  
**Repository GitHub:** `putrakhaeran/tvs-sparepart-inventory`  
**Branch utama:** `main`  
**Versi dokumen:** 1.0  
**Tujuan dokumen:** Pedoman teknis pengembangan, pembagian pekerjaan, dan integrasi seluruh anggota tim.

---

# BAB I. PENDAHULUAN

## 1.1 Latar Belakang

TVS_STOK_SPAREPART merupakan sistem informasi pengelolaan persediaan sparepart motor yang dikembangkan untuk membantu proses pengelolaan data sparepart, supplier, barang masuk, barang keluar, permintaan barang, serta monitoring persediaan.

Sistem dikembangkan dalam dua platform utama, yaitu website menggunakan Laravel dan aplikasi Android menggunakan Flutter.

Kedua platform menggunakan satu database MySQL yang dihosting melalui Railway. Website Laravel dapat mengakses database melalui konfigurasi koneksi database pada file `.env`, sedangkan aplikasi Flutter mengakses database melalui Laravel REST API yang telah dihosting secara online di Railway.

Dengan menggunakan arsitektur tersebut, seluruh anggota tim dapat mengembangkan fitur secara bersamaan tanpa perlu membuat database terpisah untuk masing-masing platform.

## 1.2 Tujuan Dokumen

Dokumen ini dibuat agar seluruh anggota tim memahami:

1. Cara mendapatkan kode proyek terbaru dari GitHub.
2. Cara menjalankan proyek website Laravel.
3. Cara menjalankan aplikasi mobile Flutter.
4. Cara menghubungkan website dengan database Railway.
5. Cara menghubungkan aplikasi mobile dengan Laravel REST API.
6. Cara mengetahui tabel dan struktur database.
7. Cara mengimplementasikan fungsi Create, Read, Update, dan Delete (CRUD).
8. Cara mengembangkan tampilan dan halaman tambahan.
9. Cara menambahkan endpoint API baru.
10. Cara melakukan perubahan database melalui migration.
11. Cara menggunakan Git dan GitHub untuk kolaborasi.
12. Aturan agar perubahan antaranggota tidak saling bertabrakan.

## 1.3 Prinsip Utama Pengembangan

Seluruh anggota wajib memahami prinsip berikut:

- Hanya terdapat satu database utama, yaitu MySQL Railway.
- Website dan mobile tidak diperbolehkan membuat database persediaan terpisah.
- Website Laravel menggunakan koneksi database langsung melalui konfigurasi `.env`.
- Mobile Flutter mengakses data melalui REST API Laravel.
- Flutter tidak diperbolehkan terhubung langsung ke MySQL.
- Seluruh validasi dan aturan bisnis penting harus dilakukan pada backend Laravel.
- Perubahan struktur database harus melalui migration yang diperiksa dan disetujui.
- Setiap anggota mengerjakan fitur melalui branch masing-masing.
- Seluruh perubahan harus melalui Pull Request sebelum digabungkan ke `main`.

---

# BAB II. ARSITEKTUR SISTEM

## 2.1 Gambaran Arsitektur

Sistem menggunakan arsitektur terintegrasi dengan Laravel sebagai backend utama.

Alur website:

Pengguna → Website Laravel → Model/Eloquent → MySQL Railway.

Alur mobile:

Pengguna → Flutter → Laravel REST API Railway → Model/Eloquent → MySQL Railway.

Dengan demikian, website dan mobile membaca serta mengubah data yang sama.

## 2.2 Pembagian Jalur Integrasi

### A. Website Laravel

Website berkomunikasi langsung dengan database Railway melalui konfigurasi:

- DB_CONNECTION
- DB_HOST
- DB_PORT
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD

Pengambilan data dilakukan menggunakan Laravel Eloquent ORM atau Query Builder.

Contoh:

```php
$spareparts = Sparepart::with('category')->get();
```

### B. Mobile Flutter

Mobile tidak mengakses MySQL secara langsung.

Flutter menggunakan alamat API:

```text
https://tvs-sparepart-inventory-production.up.railway.app/api
```

Contoh alur pengambilan data:

1. Flutter mengirim HTTP GET ke endpoint Laravel.
2. Laravel memeriksa autentikasi.
3. Controller mengambil data melalui Model.
4. Laravel mengembalikan response JSON.
5. Flutter membaca JSON dan menampilkan data.

---

# BAB III. PERSIAPAN PROYEK UNTUK SELURUH ANGGOTA

## 3.1 Repository GitHub

Seluruh anggota menggunakan repository yang sama:

```text
https://github.com/putrakhaeran/tvs-sparepart-inventory
```

Branch `main` merupakan branch utama yang berisi kode stabil dan hasil integrasi yang telah disetujui.

## 3.2 Mengambil Kode Proyek

### Anggota yang belum memiliki proyek

Buka PowerShell dan jalankan:

```powershell
git clone https://github.com/putrakhaeran/tvs-sparepart-inventory.git
```

Masuk ke folder proyek:

```powershell
cd tvs-sparepart-inventory
```

### Anggota yang sudah memiliki proyek

Pastikan tidak ada pekerjaan lokal yang belum disimpan. Kemudian:

```powershell
git switch main
git pull origin main
```

Jika terdapat perubahan lokal yang belum di-commit, jangan langsung melakukan reset atau membuang perubahan tersebut. Simpan dahulu menggunakan commit atau mekanisme Git yang sesuai.

## 3.3 Struktur Proyek

Secara umum, proyek memiliki dua bagian utama:

```text
tvs-sparepart-inventory/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   ├── Models/
│   │   └── Requests/
│   │
│   ├── database/
│   │   ├── migrations/
│   │   ├── factories/
│   │   └── seeders/
│   │
│   ├── resources/
│   │   └── views/
│   │
│   ├── routes/
│   │   ├── web.php
│   │   └── api.php
│   │
│   ├── .env.example
│   └── composer.json
│
└── mobile/
    └── ...
```

**Catatan:** Nama direktori aplikasi Flutter mengikuti struktur aktual repository. Temukan direktori yang memiliki file `pubspec.yaml` untuk mengetahui root proyek Flutter.

---

# BAB IV. PANDUAN KHUSUS ANGGOTA WEBSITE LARAVEL

## 4.1 Instalasi Dependency

Masuk ke direktori backend:

```powershell
cd backend
```

Instal dependency:

```powershell
composer install
```

## 4.2 Membuat File Environment

File `.env` tidak disimpan di GitHub karena berisi konfigurasi pribadi dan kredensial.

Buat file `.env` berdasarkan `.env.example`:

```powershell
Copy-Item .env.example .env
```

## 4.3 Mengatur Koneksi Database Railway

Buka:

```text
backend/.env
```

Cari konfigurasi database dan sesuaikan:

```env
DB_CONNECTION=mysql
DB_HOST=ballast.proxy.rlwy.net
DB_PORT=13139
DB_DATABASE=railway
DB_USERNAME=ISI_USERNAME_MYSQL
DB_PASSWORD=ISI_PASSWORD_MYSQL
```

Keterangan:

| Variabel | Fungsi |
|---|---|
| DB_CONNECTION | Jenis database |
| DB_HOST | Alamat TCP Proxy Railway |
| DB_PORT | Port TCP Proxy Railway |
| DB_DATABASE | Nama database |
| DB_USERNAME | Username MySQL Railway |
| DB_PASSWORD | Password MySQL Railway |

Username dan password menggunakan kredensial database Railway yang sama dengan anggota lain yang diberi akses.

Kredensial tidak boleh dimasukkan ke source code, GitHub, screenshot publik, atau dokumen yang dibagikan tanpa perlindungan.

## 4.4 Membuat Application Key

Jalankan:

```powershell
php artisan key:generate
```

Kemudian bersihkan konfigurasi:

```powershell
php artisan config:clear
```

## 4.5 Menjalankan Website

Jalankan:

```powershell
php artisan serve
```

Akses melalui browser:

```text
http://127.0.0.1:8000
```

Setiap anggota menjalankan website pada komputer masing-masing. Tidak perlu menyalakan komputer project lead.

## 4.6 Menguji Koneksi Database

Jalankan:

```powershell
php artisan tinker --execute="dump(DB::connection()->getPdo() !== null);"
```

Jika menghasilkan:

```text
true
```

Artinya koneksi database berhasil.

Untuk melihat data sparepart:

```powershell
php artisan tinker --execute="dump(DB::table('spareparts')->get());"
```

Jika data muncul, Laravel berhasil membaca database Railway.

## 4.7 Cara Mengembangkan Tampilan Website

Anggota yang mengerjakan tampilan website dapat mengubah file Blade, CSS, JavaScript, dan komponen antarmuka.

Lokasi utama:

```text
backend/resources/views/
```

Contoh:

```text
resources/views/
├── layouts/
│   └── app.blade.php
│
├── dashboard/
│   └── index.blade.php
│
├── sparepart/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
│
└── supplier/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php
```

Struktur tersebut merupakan contoh pengorganisasian. Jika folder atau halaman belum tersedia, anggota boleh membuatnya sesuai kebutuhan.

### Jika ingin mengubah tampilan yang sudah ada

Anggota dapat mengubah:

- Warna dan tema website.
- Sidebar.
- Navbar.
- Dashboard.
- Tabel data.
- Form input.
- Tombol tambah, edit, dan hapus.
- Modal konfirmasi.
- Pagination.
- Filter dan pencarian.
- Tampilan responsif.

### Jika ingin menambahkan halaman baru

Contoh ingin menambahkan halaman supplier:

1. Buat folder atau file Blade di `resources/views/supplier/`.
2. Buat route pada `routes/web.php`.
3. Buat controller jika diperlukan.
4. Buat Model jika belum tersedia.
5. Hubungkan halaman dengan data dari database.
6. Uji seluruh fungsi.

### Ketentuan penting

Jika anggota hanya mengubah tampilan, mereka tidak perlu mengubah struktur database.

Contohnya, mengubah warna tabel, ukuran tombol, posisi sidebar, atau layout dashboard tidak membutuhkan migration.

Namun, jika halaman baru memerlukan data yang belum tersedia, anggota perlu mengembangkan bagian backend yang diperlukan.

---

# BAB V. PANDUAN KHUSUS ANGGOTA MOBILE FLUTTER

## 5.1 Mengambil Dependency

Temukan folder yang memiliki `pubspec.yaml`.

Jalankan:

```powershell
flutter pub get
```

## 5.2 Memastikan Base URL API

Cari file `ApiService` atau file konfigurasi API.

Pastikan base URL menggunakan:

```dart
static const String baseUrl =
    'https://tvs-sparepart-inventory-production.up.railway.app/api';
```

Jika kode dari `main` sudah menggunakan URL tersebut, tidak perlu mengubah konfigurasi.

## 5.3 Menjalankan Aplikasi

Pastikan emulator atau perangkat Android terhubung.

Jalankan:

```powershell
flutter run
```

## 5.4 Cara Kerja Integrasi API

Contoh proses membaca data sparepart:

```text
Flutter Page
    |
    v
ApiService
    |
    v
HTTP GET Request
    |
    v
Laravel REST API
    |
    v
SparepartController
    |
    v
Sparepart Model
    |
    v
Railway MySQL
```

Laravel mengirimkan data dalam bentuk JSON dan Flutter mengubahnya menjadi objek Dart untuk ditampilkan.

## 5.5 Autentikasi Mobile

API menggunakan Laravel Sanctum.

Alur autentikasi:

1. Pengguna memasukkan username dan password.
2. Flutter mengirim request login.
3. Laravel memeriksa kredensial.
4. Laravel mengembalikan token.
5. Flutter menyimpan token untuk sesi aplikasi.
6. Request yang membutuhkan autentikasi menyertakan Bearer Token.
7. Logout mengakhiri sesi dan menghapus token lokal.

Contoh header:

```http
Authorization: Bearer TOKEN_PENGGUNA
Accept: application/json
```

Jangan menuliskan token secara permanen di source code.

## 5.6 Cara Mengembangkan Tampilan Mobile

Lokasi utama pengembangan Flutter adalah direktori `lib/`.

Contoh struktur:

```text
lib/
├── main.dart
│
├── models/
│
├── services/
│   └── api_service.dart
│
├── pages/
│   ├── login_page.dart
│   ├── dashboard_page.dart
│   ├── sparepart/
│   ├── supplier/
│   ├── inventory/
│   └── incoming/
│
├── widgets/
│
└── utils/
```

Struktur ini merupakan rekomendasi pengorganisasian. Sesuaikan dengan struktur yang telah tersedia di repository.

Anggota mobile boleh menambahkan:

- Halaman baru.
- Widget baru.
- Form input.
- Tabel atau daftar data.
- Bottom navigation.
- Drawer.
- Dialog.
- Modal.
- Halaman detail.
- Halaman edit.
- Pencarian dan filter.
- Loading state.
- Empty state.
- Error state.

Jika hanya mengubah tampilan, tidak perlu membuat endpoint baru.

Namun, jika tampilan membutuhkan data baru dari server, anggota harus memastikan endpoint yang dibutuhkan telah tersedia.

---

# BAB VI. DAFTAR DATABASE DAN CARA MEMAHAMI STRUKTURNYA

## 6.1 Prinsip Melihat Database

Semua anggota perlu memahami bahwa database merupakan sumber data utama.

Sebelum membuat fitur CRUD, anggota wajib memeriksa:

1. Apakah tabel yang dibutuhkan sudah tersedia?
2. Apa nama tabelnya?
3. Apa saja kolomnya?
4. Apakah terdapat primary key?
5. Apakah terdapat foreign key?
6. Apakah sudah tersedia Model Laravel?
7. Apakah sudah tersedia relasi antar-Model?
8. Apakah endpoint API sudah tersedia jika digunakan oleh mobile?

Jangan membuat tabel baru hanya karena belum mengetahui bahwa tabel tersebut sudah ada.

## 6.2 Tabel-Tabel Utama Sistem

Berikut kelompok tabel yang dirancang dan digunakan dalam pengembangan sistem.

| No. | Nama tabel | Fungsi |
|---|---|---|
| 1 | users | Data pengguna dan autentikasi |
| 2 | sparepart_categories | Master kategori sparepart |
| 3 | spareparts | Master data sparepart |
| 4 | suppliers | Data supplier |
| 5 | departments | Data departemen |
| 6 | motorcycles | Data jenis motor |
| 7 | sparepart_motorcycle | Relasi sparepart dengan motor |
| 8 | incoming_requests | Permintaan pengadaan barang |
| 9 | incoming_request_items | Detail sparepart dalam permintaan pengadaan |
| 10 | incoming_goods | Pencatatan barang masuk |
| 11 | incoming_validations | Validasi penerimaan barang |
| 12 | inventories | Data persediaan dan jumlah stok |
| 13 | outgoing_requests | Permintaan barang keluar |
| 14 | outgoing_request_items | Detail barang dalam permintaan keluar |
| 15 | stock_transactions | Riwayat perubahan stok |

**Catatan:** daftar di atas merupakan daftar entitas dan tabel yang digunakan sebagai acuan pengembangan proyek. Sebelum mengembangkan modul, periksa kondisi aktual database Railway karena implementasi, migration, dan perubahan skema dapat berkembang. Tabel tambahan bawaan Laravel seperti `migrations` dan `personal_access_tokens` juga dapat ditemukan.

## 6.3 Cara Melihat Semua Tabel Database

Dari direktori `backend`, jalankan:

```powershell
php artisan tinker --execute="dump(DB::select('SHOW TABLES'));"
```

Perintah tersebut menampilkan daftar tabel yang tersedia pada database yang sedang digunakan oleh konfigurasi `.env`.

## 6.4 Cara Melihat Kolom Sebuah Tabel

Contoh ingin mengetahui kolom pada tabel spareparts:

```powershell
php artisan tinker --execute="dump(DB::select('DESCRIBE spareparts'));"
```

Untuk tabel kategori:

```powershell
php artisan tinker --execute="dump(DB::select('DESCRIBE sparepart_categories'));"
```

Untuk tabel inventory:

```powershell
php artisan tinker --execute="dump(DB::select('DESCRIBE inventories'));"
```

Ganti nama tabel sesuai kebutuhan.

## 6.5 Cara Melihat Isi Tabel

Contoh:

```powershell
php artisan tinker --execute="dump(DB::table('spareparts')->get());"
```

Untuk melihat beberapa kolom saja:

```powershell
php artisan tinker --execute="dump(DB::table('spareparts')->select('id','part_number','name')->get());"
```

Untuk melihat data kategori:

```powershell
php artisan tinker --execute="dump(DB::table('sparepart_categories')->get());"
```

Perintah tersebut hanya membaca data dan tidak mengubah database.

## 6.6 Cara Memahami Relasi Antar-Tabel

Contoh relasi:

- `spareparts.category_id` mengarah ke `sparepart_categories.id`.
- `inventories.sparepart_id` mengarah ke `spareparts.id`.
- `incoming_validations.incoming_good_id` mengarah ke `incoming_goods.id`.
- `outgoing_request_items.outgoing_request_id` mengarah ke `outgoing_requests.id`.
- `outgoing_request_items.sparepart_id` mengarah ke `spareparts.id`.
- `stock_transactions.inventory_id` mengarah ke `inventories.id`.

Nama dan foreign key aktual harus dikonfirmasi melalui migration atau struktur database sebelum menulis query.

## 6.7 Cara Melihat Migration

Migration berada pada:

```text
backend/database/migrations/
```

Untuk melihat file migration:

```powershell
Get-ChildItem .\database\migrations
```

Untuk membaca salah satu file:

```powershell
Get-Content .\database\migrations\NAMA_FILE_MIGRATION.php
```

Migration merupakan sumber penting untuk mengetahui bagaimana tabel dibuat, kolom yang dimiliki, indeks, dan relasinya.

---

# BAB VII. PANDUAN IMPLEMENTASI CRUD WEBSITE LARAVEL

## 7.1 Pengertian CRUD

CRUD merupakan empat operasi utama pengelolaan data.

| Operasi | Fungsi | Contoh |
|---|---|---|
| Create | Menambahkan data | Tambah supplier |
| Read | Membaca data | Melihat daftar supplier |
| Update | Mengubah data | Edit supplier |
| Delete | Menghapus data | Hapus supplier |

## 7.2 Komponen yang Dibutuhkan

Implementasi CRUD pada Laravel umumnya terdiri dari:

1. Model.
2. Controller.
3. Route.
4. Form Request atau validasi.
5. Blade View.
6. Relasi Model jika dibutuhkan.

## 7.3 Contoh Struktur CRUD Supplier

Misalnya anggota mengerjakan modul supplier.

Struktur file:

```text
app/
├── Models/
│   └── Supplier.php
│
└── Http/
    └── Controllers/
        └── SupplierController.php

resources/
└── views/
    └── supplier/
        ├── index.blade.php
        ├── create.blade.php
        ├── edit.blade.php
        └── show.blade.php
```

## 7.4 Model

Model digunakan untuk berinteraksi dengan tabel database.

Contoh sederhana:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
    ];
}
```

**Penting:** contoh kolom di atas harus disesuaikan dengan migration tabel suppliers yang sebenarnya. Jangan menyalin contoh tanpa memeriksa struktur tabel.

## 7.5 Controller

Controller mengatur proses CRUD.

Contoh pola:

```php
public function index()
{
    $suppliers = Supplier::latest()->get();

    return view('supplier.index', compact('suppliers'));
}
```

Untuk penyimpanan:

```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
    ]);

    Supplier::create($validated);

    return redirect()
        ->route('supplier.index')
        ->with('success', 'Supplier berhasil ditambahkan.');
}
```

Untuk edit, gunakan validasi dan update berdasarkan data yang ditemukan.

Untuk delete, pastikan data tidak sedang digunakan oleh transaksi atau relasi lain.

## 7.6 Route

Contoh:

```php
Route::middleware('auth')->group(function () {
    Route::resource('suppliers', SupplierController::class);
});
```

Route resource dapat menyediakan route untuk index, create, store, show, edit, update, dan destroy.

## 7.7 Blade

Halaman Blade bertugas menampilkan data dan menyediakan form.

Contoh daftar supplier:

```blade
@foreach ($suppliers as $supplier)
    <tr>
        <td>{{ $supplier->name }}</td>
        <td>{{ $supplier->phone }}</td>
        <td>{{ $supplier->email }}</td>
    </tr>
@endforeach
```

Pastikan data ditampilkan menggunakan escaping Blade dan input divalidasi di backend.

## 7.8 Aturan CRUD

- Seluruh input wajib divalidasi.
- Jangan mempercayai data dari browser.
- Gunakan CSRF protection pada form web.
- Gunakan route dengan middleware autentikasi.
- Jangan menghapus data yang masih memiliki relasi tanpa kebijakan yang jelas.
- Operasi stok harus mengikuti aturan transaksi, bukan sekadar mengubah angka pada tabel.
- Gunakan pagination untuk data yang banyak.

---

# BAB VIII. PANDUAN IMPLEMENTASI REST API UNTUK MOBILE

## 8.1 Kondisi API Saat Ini

API yang sudah tersedia dalam pengembangan sebelumnya meliputi:

- Login.
- Logout.
- Informasi pengguna yang sedang login.
- CRUD sparepart.
- Pengambilan kategori sparepart.

Endpoint yang telah digunakan:

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | /api/login | Login |
| POST | /api/logout | Logout |
| GET | /api/user | Informasi pengguna |
| GET | /api/spareparts | Daftar sparepart |
| POST | /api/spareparts | Tambah sparepart |
| GET | /api/spareparts/{id} | Detail sparepart |
| PUT/PATCH | /api/spareparts/{id} | Edit sparepart |
| DELETE | /api/spareparts/{id} | Hapus sparepart |
| GET | /api/sparepart-categories | Daftar kategori |

Endpoint sparepart dan kategori yang dilindungi autentikasi harus mengirimkan Bearer Token.

Daftar endpoint wajib diperiksa kembali pada `backend/routes/api.php`, karena kode terbaru pada repository merupakan acuan utama.

## 8.2 Cara Melihat Semua Route API

Dari folder backend:

```powershell
php artisan route:list --path=api
```

Untuk melihat method, URL, controller, dan middleware, periksa hasil perintah tersebut.

Jangan menganggap endpoint tersedia sebelum benar-benar memeriksanya.

## 8.3 Jika Mobile Membutuhkan Endpoint Baru

Misalnya teman mobile mengerjakan halaman supplier, tetapi endpoint supplier belum tersedia.

Maka pekerjaan tidak cukup hanya membuat halaman Flutter.

Backend Laravel perlu menyediakan endpoint supplier terlebih dahulu.

Tahap pengerjaannya:

1. Periksa tabel suppliers.
2. Periksa Model Supplier.
3. Buat atau periksa SupplierController API.
4. Buat route API.
5. Tambahkan validasi request.
6. Lindungi endpoint dengan autentikasi.
7. Uji endpoint.
8. Deploy backend ke Railway.
9. Gunakan endpoint tersebut dari Flutter.

## 8.4 Contoh Struktur API

Contoh pola route:

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('suppliers', Api\SupplierController::class);
});
```

Contoh tersebut merupakan pola implementasi. Pastikan namespace dan controller disesuaikan dengan struktur proyek.

## 8.5 Contoh Operasi HTTP

| Method | Fungsi |
|---|---|
| GET | Membaca data |
| POST | Menambahkan data |
| PUT | Memperbarui seluruh data yang relevan |
| PATCH | Memperbarui sebagian data |
| DELETE | Menghapus data |

Contoh endpoint supplier:

```text
GET    /api/suppliers
POST   /api/suppliers
GET    /api/suppliers/{id}
PUT    /api/suppliers/{id}
DELETE /api/suppliers/{id}
```

Endpoint ini baru dapat digunakan setelah benar-benar dibuat dan di-deploy.

## 8.6 Format Request dan Response

API sebaiknya menggunakan JSON.

Contoh response sukses:

```json
{
    "message": "Data berhasil diambil",
    "data": [
        {
            "id": 1,
            "name": "Supplier A"
        }
    ]
}
```

Contoh response validasi:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": [
            "The name field is required."
        ]
    }
}
```

Gunakan status HTTP yang sesuai:

| Status | Keterangan |
|---|---|
| 200 | Berhasil |
| 201 | Data berhasil dibuat |
| 204 | Berhasil tanpa response body |
| 401 | Belum terautentikasi |
| 403 | Tidak memiliki izin |
| 404 | Data atau endpoint tidak ditemukan |
| 422 | Validasi gagal |
| 500 | Kesalahan server |

## 8.7 Integrasi pada Flutter

Flutter sebaiknya memisahkan:

- Model: representasi data.
- Service: komunikasi HTTP.
- Page: tampilan.
- Widget: komponen tampilan.

Contoh pola:

```dart
final response = await http.get(
  Uri.parse('$baseUrl/suppliers'),
  headers: {
    'Accept': 'application/json',
    'Authorization': 'Bearer $token',
  },
);
```

Setelah response diterima:

1. Periksa status code.
2. Decode JSON.
3. Ubah menjadi model Dart.
4. Tampilkan pada halaman.
5. Tampilkan pesan jika terjadi error.

Jangan menaruh semua proses HTTP, validasi, dan tampilan dalam satu file halaman.

---

# BAB IX. PANDUAN IMPLEMENTASI FUNGSI CRUD ANTARPLATFORM

## 9.1 Prinsip Integrasi

Jika suatu fitur tersedia pada website dan mobile, keduanya harus menggunakan sumber data yang sama.

Contoh modul sparepart:

Website:
- Menampilkan sparepart dari MySQL Railway.
- Menambahkan sparepart ke MySQL Railway.
- Mengedit sparepart pada MySQL Railway.
- Menghapus sparepart sesuai aturan relasi.

Mobile:
- Mengambil sparepart melalui API Laravel.
- Menambahkan sparepart melalui API Laravel.
- Mengedit sparepart melalui API Laravel.
- Menghapus sparepart melalui API Laravel.

Keduanya tidak menyimpan salinan database sendiri.

## 9.2 Contoh Alur Sinkronisasi

Misalnya admin menambahkan sparepart melalui website.

1. Website mengirim form ke Laravel.
2. Laravel memvalidasi data.
3. Model menyimpan data ke MySQL Railway.
4. Data tersimpan di database bersama.
5. Mobile melakukan GET ke API.
6. Mobile memperoleh data terbaru.

Sebaliknya, jika mobile menambahkan data melalui API, website akan dapat membaca data tersebut melalui query Laravel berikutnya.

**Catatan:** tampilan tidak otomatis berubah secara real-time jika aplikasi tidak melakukan refresh, polling, atau mekanisme push. Namun, data yang tersimpan tetap sama.

## 9.3 Aturan untuk CRUD Modul Stok

Modul stok memiliki aturan bisnis khusus.

Jangan mengubah jumlah stok secara sembarangan hanya melalui CRUD biasa.

Contoh:

- Barang masuk menambah stok setelah proses penerimaan dan persetujuan yang disepakati selesai.
- Barang keluar mengurangi stok setelah barang benar-benar dikeluarkan.
- Perubahan stok harus tercatat pada stock_transactions.
- Operasi stok harus menggunakan database transaction.
- Sistem harus mencegah stok menjadi negatif.
- Hindari pengurangan atau penambahan stok dua kali akibat request berulang.

---

# BAB X. PANDUAN PENGEMBANGAN TAMPILAN TAMBAHAN

## 10.1 Jika Anggota Ingin Menambahkan Tampilan Website

Anggota boleh menambahkan halaman dan komponen UI sesuai kebutuhan modul.

Contoh:

- Halaman dashboard.
- Halaman supplier.
- Halaman kategori.
- Halaman inventory.
- Halaman barang masuk.
- Halaman validasi barang.
- Halaman barang keluar.
- Halaman transaksi stok.
- Halaman laporan.

Sebelum membuat halaman baru, periksa apakah layout dan komponen serupa sudah tersedia agar tidak membuat duplikasi.

## 10.2 Jika Anggota Ingin Menambahkan Tampilan Mobile

Anggota boleh menambahkan:

- Dashboard.
- Halaman supplier.
- Halaman inventory.
- Halaman incoming goods.
- Halaman outgoing requests.
- Halaman detail.
- Form tambah dan edit.
- Halaman histori transaksi.

Gunakan komponen yang dapat dipakai ulang agar tampilan tetap konsisten.

## 10.3 Perbedaan UI dan Backend

| Jenis perubahan | Perlu mengubah database? | Perlu API baru? |
|---|---|---|
| Mengubah warna tombol | Tidak | Tidak |
| Mengubah ukuran tabel | Tidak | Tidak |
| Menambah sidebar | Tidak | Tidak |
| Menambah halaman detail dari data yang sudah tersedia | Tidak | Belum tentu |
| Menambah form untuk data yang sudah didukung backend | Tidak | Belum tentu |
| Menambah field baru ke database | Ya | Biasanya perlu penyesuaian |
| Menambah modul dengan tabel baru | Ya | Jika digunakan mobile, perlu API |
| Menambah filter dari kolom yang sudah tersedia | Tidak | Belum tentu |
| Menambah laporan dari data yang sudah tersedia | Tidak | Bisa memerlukan endpoint khusus untuk mobile |

---

# BAB XI. PANDUAN PERUBAHAN DATABASE DAN MIGRATION

## 11.1 Apa Itu Migration?

Migration adalah mekanisme Laravel untuk mendefinisikan perubahan struktur database melalui kode.

Contohnya:

- Membuat tabel baru.
- Menambahkan kolom.
- Mengubah indeks.
- Menambahkan foreign key.
- Menghapus kolom.

## 11.2 Kapan Migration Diperlukan?

Migration diperlukan jika fitur membutuhkan struktur database baru atau perubahan pada struktur yang telah tersedia.

Migration tidak diperlukan jika hanya mengubah tampilan atau menggunakan kolom yang sudah ada.

## 11.3 Aturan Pembuatan Migration

Jika membutuhkan tabel atau kolom baru:

1. Periksa apakah tabel atau kolom sudah ada.
2. Diskusikan perubahan dengan project lead.
3. Pastikan tidak ada anggota lain yang mengerjakan perubahan skema yang sama.
4. Buat migration pada branch fitur.
5. Periksa foreign key dan relasi.
6. Uji migration pada database pengujian terpisah.
7. Buat Pull Request.
8. Tunggu review dan persetujuan.
9. Project lead mengatur penerapan migration ke Railway.

## 11.4 Peringatan Penting

File `.env` lokal website menggunakan database Railway bersama.

Karena itu, perintah berikut dapat mengubah database bersama jika dijalankan dari konfigurasi tersebut:

```powershell
php artisan migrate
php artisan migrate:fresh
php artisan db:wipe
php artisan db:seed
```

**Anggota tim tidak boleh menjalankan perintah tersebut pada koneksi Railway tanpa persetujuan project lead.**

Khususnya:

- `migrate:fresh` dapat menghapus seluruh tabel dan membuatnya ulang.
- `db:wipe` dapat menghapus seluruh tabel.
- `db:seed` dapat memasukkan atau memperbarui data berdasarkan kode seeder.
- `migrate` dapat mengubah struktur database bersama.

Migration baru harus diterapkan melalui prosedur yang disetujui dan diuji terlebih dahulu.

## 11.5 Backup

Sebelum perubahan struktur database atau operasi data besar:

- Buat backup database.
- Periksa dampak perubahan.
- Pastikan foreign key tidak rusak.
- Pastikan data lama tetap dapat dibaca.
- Siapkan prosedur pemulihan jika terjadi kegagalan.

---

# BAB XII. PANDUAN GIT DAN GITHUB

## 12.1 Branch Utama

Branch utama:

```text
main
```

Jangan mengerjakan fitur langsung di branch main.

## 12.2 Contoh Nama Branch

```text
feat/supplier-module
feat/inventory-module
feat/incoming-goods
feat/outgoing-requests
feat/stock-transactions
feat/mobile-dashboard
feat/web-dashboard
fix/supplier-validation
```

## 12.3 Membuat Branch

Pastikan berada pada main terbaru:

```powershell
git switch main
git pull origin main
```

Buat branch:

```powershell
git switch -c feat/supplier-module
```

## 12.4 Menyimpan Perubahan

Periksa perubahan:

```powershell
git status
```

Tambahkan file:

```powershell
git add .
```

Commit:

```powershell
git commit -m "feat: add supplier module"
```

Push:

```powershell
git push -u origin feat/supplier-module
```

## 12.5 Pull Request

Setelah push:

1. Buka repository GitHub.
2. Pilih Create Pull Request.
3. Pastikan base adalah `main`.
4. Pastikan compare adalah branch fitur.
5. Jelaskan perubahan yang dilakukan.
6. Cantumkan hasil pengujian.
7. Minta review project lead.
8. Merge setelah disetujui.

## 12.6 Mengambil Perubahan Terbaru

Setelah fitur lain di-merge ke main:

```powershell
git switch main
git pull origin main
```

Kemudian kembali ke branch pekerjaan jika masih melanjutkan:

```powershell
git switch feat/nama-branch
```

Jika branch sudah lama tertinggal, sinkronkan dengan main menggunakan prosedur merge atau rebase yang disepakati tim. Jangan melakukan force push tanpa koordinasi.

---

# BAB XIII. PEMBAGIAN TANGGUNG JAWAB

## 13.1 Project Lead

Tanggung jawab:

- Mengelola repository GitHub.
- Menjaga branch main.
- Mengelola konfigurasi Railway.
- Menjaga kredensial database.
- Meninjau Pull Request.
- Mengatur perubahan migration.
- Mengatur deployment backend.
- Menjaga konsistensi struktur database.
- Menyelesaikan konflik integrasi.

## 13.2 Anggota Website Laravel

Tanggung jawab:

- Mengembangkan tampilan website.
- Membuat halaman dan komponen tambahan.
- Mengimplementasikan CRUD menggunakan Laravel.
- Menggunakan Model dan Eloquent ORM.
- Mengembangkan controller dan route.
- Melakukan validasi input.
- Menguji koneksi dan hasil CRUD.
- Menjaga konsistensi tampilan.

## 13.3 Anggota Mobile Flutter

Tanggung jawab:

- Mengembangkan tampilan mobile.
- Membuat halaman dan widget tambahan.
- Mengintegrasikan REST API.
- Membuat Model Dart.
- Mengembangkan ApiService.
- Menangani loading dan error.
- Menguji autentikasi.
- Menguji CRUD melalui API.

## 13.4 Anggota Backend/API Jika Ditugaskan

Tanggung jawab:

- Mengembangkan endpoint API baru.
- Membuat controller API.
- Mengembangkan validasi.
- Mengelola relasi Model.
- Menjaga autentikasi.
- Menguji response JSON.
- Menjaga konsistensi data.

---

# BAB XIV. ATURAN PENTING UNTUK MENCEGAH MISKOMUNIKASI

Seluruh anggota wajib mengikuti aturan berikut:

1. Jangan membuat database baru.
2. Jangan membuat konfigurasi MySQL sendiri tanpa mengikuti konfigurasi Railway yang telah disepakati.
3. Jangan membagikan password database melalui GitHub.
4. Jangan memasukkan file `.env` ke repository.
5. Jangan menghubungkan Flutter langsung ke MySQL.
6. Jangan membuat endpoint API duplikat tanpa memeriksa route yang sudah tersedia.
7. Jangan membuat tabel baru sebelum memeriksa tabel yang sudah ada.
8. Jangan mengubah migration yang sudah pernah diterapkan tanpa persetujuan.
9. Jangan menjalankan migration pada database Railway tanpa persetujuan.
10. Jangan menjalankan `migrate:fresh`, `db:wipe`, atau seeder pada database bersama.
11. Jangan menghapus data transaksi yang masih dibutuhkan.
12. Jangan mengubah aturan perhitungan stok tanpa koordinasi.
13. Jangan mengerjakan fitur langsung di main.
14. Jangan melakukan merge tanpa review.
15. Jangan menganggap endpoint tersedia sebelum memeriksa `route:list`.
16. Setiap fitur CRUD harus diuji dari sisi validasi, keberhasilan, dan kegagalan.
17. Jika perubahan backend memerlukan deployment, pastikan deployment berhasil sebelum mobile menguji endpoint baru.

---

# BAB XV. STANDAR PENGUJIAN FITUR

Setiap anggota harus menguji fitur yang dikerjakan.

## 15.1 Pengujian Create

- Data berhasil ditambahkan.
- Input wajib divalidasi.
- Data tersimpan pada database Railway.
- Data tidak terduplikasi tanpa alasan.

## 15.2 Pengujian Read

- Data berhasil ditampilkan.
- Relasi data tampil dengan benar.
- Data kosong ditangani dengan baik.
- Pencarian dan filter bekerja jika tersedia.

## 15.3 Pengujian Update

- Data berhasil diubah.
- Data yang tidak valid ditolak.
- Perubahan terlihat pada platform lain setelah data dimuat ulang.

## 15.4 Pengujian Delete

- Data dapat dihapus jika memang diperbolehkan.
- Sistem menolak penghapusan yang melanggar foreign key atau aturan bisnis.
- Pengguna memperoleh pesan yang sesuai.
- Data transaksi penting tidak terhapus secara tidak sengaja.

## 15.5 Pengujian Integrasi

Contoh pengujian:

1. Tambahkan sparepart melalui website.
2. Buka mobile.
3. Muat ulang daftar sparepart.
4. Pastikan data muncul.
5. Edit data melalui mobile.
6. Buka website.
7. Pastikan perubahan terlihat.

Pengujian ini memastikan kedua platform menggunakan database yang sama.

---

# BAB XVI. PEMECAHAN MASALAH

## 16.1 Website Tidak Dapat Terhubung ke Database

Periksa:

- Apakah Railway MySQL aktif?
- Apakah TCP Proxy masih aktif?
- Apakah DB_HOST benar?
- Apakah DB_PORT benar?
- Apakah username dan password benar?
- Apakah `.env` sudah disimpan?
- Apakah `php artisan config:clear` sudah dijalankan?

Jalankan:

```powershell
php artisan config:clear
```

Kemudian tes koneksi kembali.

## 16.2 Mobile Mendapatkan Error 401

Kemungkinan:

- Belum login.
- Token tidak tersedia.
- Token salah atau sudah tidak berlaku.
- Header Authorization tidak dikirim.
- Endpoint membutuhkan autentikasi.

Pastikan request menggunakan:

```http
Authorization: Bearer TOKEN
```

## 16.3 Mobile Mendapatkan Error 404

Periksa:

- URL API.
- Nama endpoint.
- HTTP method.
- Apakah route sudah dibuat.
- Apakah backend sudah di-deploy.

## 16.4 Mobile Mendapatkan Error 422

Periksa response JSON pada bagian `errors`.

Biasanya masalah berasal dari validasi input yang tidak terpenuhi atau format data yang tidak sesuai.

## 16.5 Data Tidak Muncul

Periksa:

- Apakah data benar-benar tersimpan?
- Apakah query menggunakan tabel yang benar?
- Apakah endpoint mengembalikan data?
- Apakah Flutter membaca struktur JSON dengan benar?
- Apakah ada filter atau pagination?

## 16.6 Endpoint Baru Belum Bisa Digunakan

Jika endpoint baru hanya dibuat pada komputer lokal, endpoint tersebut belum otomatis tersedia di Railway.

Endpoint harus melalui:

1. Commit.
2. Push.
3. Pull Request.
4. Review.
5. Merge ke main.
6. Deployment backend.
7. Pengujian endpoint online.

---

# BAB XVII. ACCEPTANCE CRITERIA KERJA SAMA TIM

Pekerjaan setiap anggota dapat dianggap siap diintegrasikan apabila:

- Kode mengikuti struktur repository.
- Tidak ada kredensial rahasia yang ikut di-commit.
- Fitur dapat dijalankan secara lokal.
- Data menggunakan database Railway yang telah disepakati.
- Validasi berjalan.
- Tidak merusak fitur anggota lain.
- Seluruh CRUD telah diuji.
- Tidak ada error yang belum dijelaskan.
- Pull Request memiliki deskripsi yang jelas.
- Hasil pengujian dicantumkan.
- Project lead telah menyetujui perubahan.

---

# BAB XVIII. KESIMPULAN

Pengembangan TVS_STOK_SPAREPART dilakukan melalui kolaborasi antara website Laravel dan aplikasi mobile Flutter yang terintegrasi dengan satu database MySQL Railway.

Anggota website menggunakan koneksi database melalui file `.env` masing-masing, sedangkan anggota mobile menggunakan REST API Laravel yang telah dihosting secara online.

Setiap anggota dapat mengembangkan tampilan, halaman, komponen, serta fungsi CRUD sesuai pembagian pekerjaan. Namun, perubahan yang berkaitan dengan struktur database, aturan bisnis, dan endpoint API harus dikoordinasikan agar tidak menimbulkan konflik atau merusak integrasi.

Dengan menerapkan prosedur pengembangan, standar GitHub, pengujian, dan pengelolaan database yang telah ditetapkan, seluruh anggota diharapkan dapat mengembangkan modul secara terpisah tetapi tetap menghasilkan satu sistem yang terintegrasi.

**Prinsip akhir: Satu repository utama, satu database bersama, satu backend Laravel, dua platform aplikasi, dan seluruh perubahan melalui proses integrasi yang terkontrol.**

---

**END OF DOCUMENT**