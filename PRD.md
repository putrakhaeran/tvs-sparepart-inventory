# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# TVS_STOK_SPAREPART

**Nama Proyek:** TVS_STOK_SPAREPART  
**Jenis Sistem:** Web Application & Android Mobile Application  
**Versi Dokumen:** 1.0  
**Status:** Initial Development  
**Tujuan:** Tugas Besar Mobile Programming, Pemrograman Web Lanjut, dan Implementasi Perangkat Lunak.

---

# 1. Project Overview

TVS_STOK_SPAREPART merupakan sistem informasi pengelolaan dan monitoring persediaan sparepart untuk lingkungan perusahaan PT TVS.

Sistem dikembangkan untuk membantu admin gudang dalam mengelola data sparepart, melakukan pencatatan barang masuk dan keluar, mengelola permintaan barang, serta memantau ketersediaan stok secara terstruktur.

Sistem memiliki fitur tambahan berupa Machine Learning berbasis Computer Vision untuk membantu mengidentifikasi jenis sparepart berdasarkan gambar yang diambil oleh admin.

Sistem dikembangkan dalam dua platform utama:
1. Web Application menggunakan Laravel.
2. Android Application menggunakan Flutter dan Dart.

Kedua platform menggunakan backend Laravel dan database MySQL yang sama melalui REST API.

# 2. Background & Problem Statement

Pengelolaan stok sparepart membutuhkan pencatatan yang akurat agar ketersediaan barang dapat dipantau dan dikendalikan.

Beberapa permasalahan yang ingin diselesaikan:
- Pencatatan barang masuk dan keluar yang belum terintegrasi.
- Kesulitan mengetahui jumlah stok setiap jenis sparepart.
- Proses identifikasi sparepart yang membutuhkan pemeriksaan manual.
- Pengelolaan permintaan barang dari departemen yang membutuhkan persetujuan admin.
- Kesulitan memantau perkembangan stok dari bulan ke bulan.

Oleh karena itu, diperlukan sistem terintegrasi untuk membantu pengelolaan persediaan sparepart.

# 3. Project Objectives

1. Membuat sistem pengelolaan stok sparepart berbasis web.
2. Membuat aplikasi Android dengan fungsi utama yang setara dengan web.
3. Menyediakan REST API menggunakan Laravel.
4. Mengimplementasikan Machine Learning untuk klasifikasi gambar sparepart.
5. Mempermudah proses validasi barang masuk.
6. Mengelola permintaan barang dari supplier dan departemen.
7. Menyediakan monitoring stok dan statistik persediaan.

# 4. Target User & User Roles

## 4.1 Admin Gudang

Admin gudang merupakan pengguna utama sistem dan memiliki tanggung jawab untuk:
- Login dan logout.
- Mengelola data sparepart.
- Mengelola data supplier.
- Membuat permintaan barang kepada supplier.
- Mencatat barang yang diterima.
- Melakukan validasi sparepart menggunakan Machine Learning.
- Menyetujui atau menolak barang masuk.
- Menyetujui atau menolak permintaan barang keluar.
- Mengelola data departemen.
- Memantau stok dan statistik.

## 4.2 Supplier

Supplier tidak memiliki akun untuk mengakses sistem.

Seluruh proses komunikasi dan pencatatan permintaan supplier dikelola oleh admin gudang.

## 4.3 Departemen

Terdapat tiga departemen yang dapat menjadi sumber permintaan barang:

1. Produksi.
2. QC.
3. Painting.

Untuk versi awal, permintaan departemen dicatat dan dikelola oleh admin. Departemen tidak memerlukan akun login tersendiri.

# 5. Scope & Limitations

## 5.1 In Scope

- Web application berbasis Laravel.
- Android application berbasis Flutter.
- Database MySQL.
- REST API.
- Authentication.
- CRUD data sparepart.
- CRUD supplier.
- Pengelolaan barang masuk.
- Pengelolaan barang keluar.
- Persetujuan dan penolakan permintaan.
- Machine Learning image classification.
- Monitoring stok.
- Statistik bulanan.
- Integrasi antarplatform.

## 5.2 Out of Scope

Untuk pengembangan versi awal, hal berikut tidak menjadi prioritas:
- Supplier melakukan login secara mandiri.
- Departemen melakukan login secara mandiri.
- Integrasi dengan sistem ERP perusahaan.
- Pembayaran dan transaksi keuangan.
- Prediksi kebutuhan stok menggunakan AI.
- Pengadaan barang secara otomatis.
- Implementasi multi-gudang.

# 6. Product Structure

Sistem memiliki modul utama sebagai berikut:

1. Authentication
2. Dashboard
3. Data Sparepart
4. Data Supplier
5. Barang Masuk
6. Machine Learning Validation
7. Permintaan Supplier
8. Barang Keluar
9. Permintaan Departemen
10. Monitoring Stok
11. REST API

# 7. Functional Requirements

## 7.1 Authentication

- Sistem menyediakan halaman login.
- Admin login menggunakan username dan password.
- Sistem melakukan pemeriksaan kredensial melalui database.
- Sistem menyediakan logout.
- Halaman utama hanya dapat diakses setelah autentikasi berhasil.
- Password harus disimpan menggunakan hashing.
- Web menggunakan mekanisme autentikasi yang sesuai untuk Laravel.
- Android menggunakan autentikasi berbasis token melalui API.

## 7.2 Dashboard

Dashboard menampilkan:
- Total jenis sparepart.
- Total stok sparepart.
- Jumlah barang masuk.
- Jumlah barang keluar.
- Jumlah permintaan yang menunggu persetujuan.
- Grafik barang masuk setiap bulan.
- Grafik barang keluar setiap bulan.
- Ringkasan perkembangan stok.

Statistik dapat difilter berdasarkan periode.

## 7.3 Data Sparepart

Sistem menyediakan CRUD data sparepart.

Informasi sparepart meliputi:
- ID sparepart.
- Kode sparepart / SKU.
- Nama sparepart.
- Kategori sparepart.
- Deskripsi.
- Jumlah stok.
- Satuan.
- Daftar motor yang kompatibel.
- Foto sparepart.

Terdapat lima kategori sparepart:

1. Ban.
2. Rantai.
3. Kampas Rem.
4. Filter Udara.
5. Busi.

Terdapat lima kategori motor:

1. TVS Ntorq 125.
2. TVS Apache RTR 160.
3. TVS Apache RTR 200 4V.
4. TVS Raider 125.
5. TVS Dazz.

Hubungan sparepart dengan kategori motor menggunakan relasi yang memungkinkan satu sparepart kompatibel dengan lebih dari satu jenis motor.

## 7.4 Data Supplier

Sistem menyediakan CRUD data supplier.

Informasi supplier:
- ID supplier.
- Nama supplier.
- Alamat.
- Nomor telepon.
- Email.
- Informasi tambahan.

Supplier hanya dikelola oleh admin.

## 7.5 Barang Masuk

Barang masuk merupakan proses penerimaan sparepart dari supplier.

Alur:
1. Admin memilih supplier.
2. Admin membuat permintaan pengadaan barang.
3. Admin mencatat barang yang diterima.
4. Admin memasukkan foto sparepart.
5. Sistem mengirim gambar ke Machine Learning.
6. Sistem menerima hasil klasifikasi.
7. Admin melakukan pemeriksaan hasil.
8. Admin menyetujui atau melakukan foto ulang.
9. Setelah validasi selesai, admin menyetujui penerimaan barang.
10. Sistem menambahkan stok melalui transaksi barang masuk.

Barang yang belum divalidasi dan disetujui tidak boleh menambah stok utama.

## 7.6 Machine Learning Validation

Machine Learning digunakan untuk melakukan klasifikasi citra sparepart.

Kategori klasifikasi:
- Ban.
- Rantai.
- Kampas Rem.
- Filter Udara.
- Busi.

Input:
- Foto sparepart.

Output:
- Prediksi kategori sparepart.
- Confidence score.
- Informasi hasil klasifikasi.

Ketentuan:
- Sistem menggunakan model Machine Learning berbasis Computer Vision.
- Model dikembangkan menggunakan Python.
- Laravel berkomunikasi dengan layanan Machine Learning melalui API.
- Hasil klasifikasi ditampilkan kepada admin.
- Admin tetap menjadi pihak yang menentukan apakah hasil klasifikasi benar.
- Jika hasil tidak sesuai, admin dapat melakukan pengambilan gambar ulang.
- Jika hasil sesuai, admin dapat melanjutkan validasi.
- Kode sparepart dan kompatibilitas motor harus diperiksa atau ditentukan berdasarkan data referensi, bukan diasumsikan oleh model klasifikasi.

Machine Learning tidak memiliki kewenangan untuk menambahkan stok secara langsung.

## 7.7 Permintaan Supplier

Sistem menyediakan pengelolaan permintaan pengadaan barang kepada supplier.

Informasi permintaan:
- Nomor permintaan.
- Supplier.
- Tanggal permintaan.
- Daftar sparepart.
- Jumlah permintaan.
- Status permintaan.

Status:
- Pending.
- Approved.
- Rejected.
- Completed.

Admin dapat menyetujui atau menolak permintaan.

## 7.8 Barang Keluar

Barang keluar merupakan proses pengeluaran stok untuk memenuhi kebutuhan departemen.

Terdapat tiga departemen:
- Produksi.
- QC.
- Painting.

Informasi permintaan:
- Nomor permintaan.
- Departemen.
- Jenis sparepart.
- Jumlah permintaan.
- Tanggal permintaan.
- Status.

Alur:
1. Admin mencatat permintaan departemen.
2. Sistem memeriksa ketersediaan stok.
3. Admin memeriksa permintaan.
4. Jika stok mencukupi, admin dapat menyetujui permintaan.
5. Jika stok tidak mencukupi, permintaan tidak dapat diproses sebagai pengeluaran yang disetujui.
6. Setelah disetujui dan barang benar-benar dikeluarkan, sistem mengurangi stok.
7. Sistem mencatat riwayat pengeluaran.

Status:
- Pending.
- Approved.
- Rejected.
- Completed.

Persetujuan dan pengeluaran fisik merupakan dua proses yang harus dibedakan agar stok tidak berkurang sebelum barang benar-benar dikeluarkan.

## 7.9 Monitoring Stok

Sistem menyediakan monitoring perkembangan stok.

Informasi:
- Total stok.
- Barang masuk.
- Barang keluar.
- Stok akhir.
- Statistik bulanan.

Contoh perhitungan:

Stok akhir = Stok awal + Barang masuk - Barang keluar.

Grafik menampilkan perkembangan stok dari bulan ke bulan.

## 7.10 Android Application

Aplikasi Android dikembangkan menggunakan Flutter dan Dart.

Aplikasi menyediakan fitur utama yang setara dengan web:
- Login dan logout.
- Dashboard.
- CRUD data sparepart.
- CRUD supplier.
- Pengelolaan barang masuk.
- Pengambilan foto sparepart.
- Machine Learning Validation.
- Pengelolaan permintaan supplier.
- Pengelolaan barang keluar.
- Pengelolaan permintaan departemen.
- Monitoring stok.
- Statistik bulanan.

Seluruh data Android diperoleh dan dikelola melalui REST API Laravel.

Tidak diperbolehkan membuat database stok terpisah untuk Android.

# 8. Non-Functional Requirements

## 8.1 Security
- Password menggunakan hashing.
- Endpoint API dilindungi autentikasi.
- Validasi input dilakukan pada backend.
- Admin hanya dapat mengakses sistem setelah login.
- File gambar divalidasi sebelum disimpan.

## 8.2 Performance
- Sistem memberikan respons yang wajar pada proses CRUD.
- Data dalam jumlah besar menggunakan pagination.
- Gambar dikompresi atau dioptimalkan sebelum penyimpanan jika diperlukan.
- Proses Machine Learning tidak boleh menghambat seluruh layanan aplikasi.

## 8.3 Reliability
- Sistem harus menjaga konsistensi stok.
- Transaksi stok menggunakan database transaction.
- Permintaan yang sama tidak boleh menyebabkan pengurangan stok ganda.
- Kegagalan layanan ML tidak boleh mengakibatkan barang otomatis disetujui.

## 8.4 Maintainability
- Struktur kode terorganisasi.
- Pemisahan backend, mobile, dan machine-learning.
- Dokumentasi API tersedia.
- Implementasi mengikuti SRS dan SDD.

# 9. Database Requirements

Database utama menggunakan MySQL.

Entitas yang direncanakan:

1. users
2. suppliers
3. departments
4. spareparts
5. motorcycles
6. sparepart_motorcycle
7. incoming_requests
8. incoming_request_items
9. incoming_validations
10. incoming_goods
11. outgoing_requests
12. outgoing_request_items
13. stock_transactions

Ketentuan database:
- Setiap sparepart memiliki kode unik.
- Relasi sparepart dan motor menggunakan tabel penghubung.
- Barang masuk dan barang keluar memiliki riwayat transaksi.
- Stok utama tidak bertambah sebelum barang masuk disetujui dan diterima.
- Stok utama tidak berkurang sebelum barang keluar benar-benar dilakukan.
- Seluruh perubahan stok harus tercatat.

Struktur final tabel dan kolom ditetapkan melalui proses database design dan SDD.

# 10. API Requirements

Laravel menyediakan REST API untuk kebutuhan aplikasi Android dan integrasi Machine Learning.

Kelompok endpoint yang dibutuhkan:

- Authentication API.
- Dashboard API.
- Sparepart API.
- Supplier API.
- Incoming Goods API.
- ML Validation API.
- Supplier Request API.
- Outgoing Goods API.
- Department Request API.
- Monitoring API.

API menggunakan format JSON.

Setiap endpoint harus memiliki:
- HTTP method.
- URL endpoint.
- Request parameters.
- Response format.
- Validasi.
- HTTP status code.
- Authentication requirements.

# 11. Machine Learning Integration Requirements

Machine Learning dikembangkan sebagai service terpisah menggunakan Python.

Arsitektur integrasi:

Flutter / Web → Laravel Backend → Python ML Service → Laravel Backend → Database.

Tugas Python ML Service:
- Menerima gambar.
- Melakukan preprocessing.
- Menjalankan model klasifikasi.
- Menghasilkan prediksi kategori.
- Menghasilkan confidence score.
- Mengirimkan hasil ke Laravel.

Laravel bertanggung jawab terhadap:
- Validasi request.
- Penyimpanan foto.
- Pemanggilan ML Service.
- Penyimpanan hasil prediksi.
- Proses persetujuan admin.
- Pengelolaan data dan stok.

Model ML tidak boleh menulis langsung ke database utama.

# 12. Technology Stack

| Komponen | Teknologi |
|---|---|
| Web Backend | PHP Laravel |
| Database | MySQL |
| Web Frontend | Blade, Bootstrap/CSS dan JavaScript |
| REST API | Laravel API |
| Mobile | Flutter & Dart |
| ML Service | Python |
| ML API | FastAPI |
| Computer Vision | Model klasifikasi citra |
| Version Control | Git & GitHub |

Versi teknologi mengikuti konfigurasi proyek dan kompatibilitas dependency yang digunakan.

# 13. Acceptance Criteria

Proyek dinyatakan memenuhi kebutuhan utama apabila:

1. Admin dapat login dan logout.
2. Dashboard menampilkan informasi stok.
3. Admin dapat melakukan CRUD sparepart.
4. Admin dapat melakukan CRUD supplier.
5. Admin dapat membuat dan mengelola permintaan supplier.
6. Barang masuk dapat melalui proses klasifikasi ML.
7. Admin dapat memeriksa hasil klasifikasi.
8. Barang masuk hanya menambah stok setelah disetujui dan diterima.
9. Admin dapat mengelola permintaan barang keluar.
10. Stok berkurang sesuai barang yang benar-benar dikeluarkan.
11. Monitoring menampilkan statistik barang masuk dan keluar.
12. REST API dapat digunakan oleh aplikasi Android.
13. Aplikasi Android dapat menjalankan fitur utama yang setara dengan web.
14. Machine Learning dapat terintegrasi dengan Laravel.
15. Seluruh proses transaksi tercatat dalam database.

---

**END OF PRD**