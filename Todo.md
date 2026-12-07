# DEVELOPMENT TODO

# TVS_STOK_SPAREPART

**Versi:** 1.0
**Acuan:** PRD.md
**Repository:** tvs-sparepart-inventory

Dokumen ini digunakan sebagai panduan pengembangan proyek TVS_STOK_SPAREPART.

Setiap pekerjaan harus diselesaikan dan diverifikasi sebelum dinyatakan selesai.

Status:

- [ ] Belum dikerjakan.
- [ ] Sudah selesai dan diverifikasi.

---

# PHASE 1 — PROJECT INITIALIZATION & ARCHITECTURE

## 1.1 Repository Preparation

- [ ] Memastikan repository GitHub tersedia.
- [ ] Memastikan struktur folder utama tersedia.
- [ ] Memastikan .gitignore sudah benar.
- [ ] Memastikan file environment tidak masuk repository.
- [ ] Memastikan vendor dan node_modules tidak masuk repository.

## 1.2 Project Structure

- [ ] Memastikan folder backend tersedia.
- [ ] Memastikan folder mobile tersedia.
- [ ] Memastikan folder machine-learning tersedia.
- [ ] Memastikan folder docs tersedia.

## 1.3 Documentation

- [ ] Membuat PRD.md.
- [ ] Membuat TODO.md.
- [ ] Menyiapkan dokumentasi teknis.
- [ ] Menyiapkan dokumentasi API.

**Acceptance Criteria:**
Struktur repository sudah benar dan setiap bagian proyek memiliki lokasi masing-masing.

---

# PHASE 2 — DATABASE DESIGN & MIGRATION

## 2.1 Database Preparation

- [ ] Menentukan nama database.
- [ ] Mengonfigurasi koneksi MySQL.
- [ ] Memastikan koneksi Laravel ke MySQL berhasil.

## 2.2 Database Design

- [ ] Merancang tabel users.
- [ ] Merancang tabel suppliers.
- [ ] Merancang tabel departments.
- [ ] Merancang tabel spareparts.
- [ ] Merancang tabel motorcycles.
- [ ] Merancang tabel sparepart_motorcycle.
- [ ] Merancang tabel incoming_requests.
- [ ] Merancang tabel incoming_request_items.
- [ ] Merancang tabel incoming_validations.
- [ ] Merancang tabel incoming_goods.
- [ ] Merancang tabel outgoing_requests.
- [ ] Merancang tabel outgoing_request_items.
- [ ] Merancang tabel stock_transactions.

## 2.3 Database Implementation

- [ ] Membuat migration.
- [ ] Membuat model.
- [ ] Membuat relasi antar-model.
- [ ] Membuat seeder kategori sparepart.
- [ ] Membuat seeder kategori motor.
- [ ] Membuat seeder departemen.
- [ ] Membuat seeder admin.
- [ ] Menjalankan seluruh migration.
- [ ] Memverifikasi relasi database.

**Acceptance Criteria:**
Database berhasil dibuat dan seluruh relasi berjalan sesuai rancangan.

---

# PHASE 3 — AUTHENTICATION & AUTHORIZATION

## 3.1 Backend

- [ ] Membuat autentikasi login.
- [ ] Membuat proses logout.
- [ ] Membuat validasi username dan password.
- [ ] Membuat hashing password.
- [ ] Membuat middleware autentikasi.
- [ ] Menyiapkan autentikasi API menggunakan token.

## 3.2 Web

- [ ] Membuat halaman login.
- [ ] Membuat validasi form login.
- [ ] Membuat redirect ke dashboard.
- [ ] Membuat proteksi halaman.
- [ ] Membuat tombol logout.

## 3.3 Mobile

- [ ] Membuat halaman login Flutter.
- [ ] Mengintegrasikan login dengan API.
- [ ] Menyimpan token secara aman.
- [ ] Membuat logout.
- [ ] Membuat proteksi halaman setelah login.

**Acceptance Criteria:**
Admin dapat login dan logout melalui web maupun Android.

---

# PHASE 4 — DASHBOARD

## 4.1 Backend

- [ ] Membuat Dashboard Controller.
- [ ] Membuat perhitungan total jenis sparepart.
- [ ] Membuat perhitungan total stok.
- [ ] Membuat perhitungan barang masuk.
- [ ] Membuat perhitungan barang keluar.
- [ ] Membuat perhitungan permintaan pending.
- [ ] Membuat API dashboard.
- [ ] Membuat API statistik bulanan.

## 4.2 Web

- [ ] Membuat layout dashboard.
- [ ] Membuat sidebar navigasi.
- [ ] Membuat navbar.
- [ ] Membuat kartu statistik.
- [ ] Membuat grafik barang masuk.
- [ ] Membuat grafik barang keluar.
- [ ] Membuat grafik perkembangan stok.

## 4.3 Mobile

- [ ] Membuat halaman dashboard.
- [ ] Membuat kartu statistik.
- [ ] Mengintegrasikan data dashboard dengan API.
- [ ] Membuat grafik statistik.
- [ ] Membuat navigasi utama.

**Acceptance Criteria:**
Dashboard web dan Android menampilkan data yang bersumber dari database yang sama.

---

# PHASE 5 — MASTER DATA SPAREPART & SUPPLIER

## 5.1 Sparepart Backend

- [ ] Membuat Sparepart Controller.
- [ ] Membuat API daftar sparepart.
- [ ] Membuat API detail sparepart.
- [ ] Membuat API tambah sparepart.
- [ ] Membuat API edit sparepart.
- [ ] Membuat API hapus sparepart.
- [ ] Membuat validasi input.
- [ ] Membuat upload gambar.
- [ ] Membuat pagination dan pencarian.

## 5.2 Motorcycle Compatibility

- [ ] Membuat data lima jenis motor.
- [ ] Membuat relasi sparepart dengan motor.
- [ ] Membuat fitur pengelolaan kompatibilitas.

## 5.3 Supplier Backend

- [ ] Membuat Supplier Controller.
- [ ] Membuat API daftar supplier.
- [ ] Membuat API detail supplier.
- [ ] Membuat API tambah supplier.
- [ ] Membuat API edit supplier.
- [ ] Membuat API hapus supplier.

## 5.4 Web Implementation

- [ ] Membuat halaman daftar sparepart.
- [ ] Membuat halaman tambah sparepart.
- [ ] Membuat halaman edit sparepart.
- [ ] Membuat halaman detail sparepart.
- [ ] Membuat halaman daftar supplier.
- [ ] Membuat halaman tambah supplier.
- [ ] Membuat halaman edit supplier.

## 5.5 Mobile Implementation

- [ ] Membuat halaman daftar sparepart.
- [ ] Membuat halaman tambah sparepart.
- [ ] Membuat halaman edit sparepart.
- [ ] Membuat halaman detail sparepart.
- [ ] Membuat halaman daftar supplier.
- [ ] Membuat halaman tambah supplier.
- [ ] Membuat halaman edit supplier.
- [ ] Mengintegrasikan seluruh CRUD dengan API.

**Acceptance Criteria:**
Admin dapat melakukan CRUD sparepart dan supplier melalui kedua platform.

---

# PHASE 6 — BARANG MASUK

## 6.1 Incoming Request Backend

- [ ] Membuat Incoming Request Controller.
- [ ] Membuat API permintaan supplier.
- [ ] Membuat API daftar permintaan.
- [ ] Membuat API detail permintaan.
- [ ] Membuat API persetujuan permintaan.
- [ ] Membuat API penolakan permintaan.
- [ ] Membuat pengelolaan status permintaan.

## 6.2 Incoming Goods

- [ ] Membuat proses pencatatan barang diterima.
- [ ] Membuat detail barang masuk.
- [ ] Membuat validasi jumlah barang.
- [ ] Membuat pencatatan tanggal penerimaan.
- [ ] Membuat riwayat barang masuk.

## 6.3 Web Implementation

- [ ] Membuat halaman permintaan supplier.
- [ ] Membuat halaman tambah permintaan.
- [ ] Membuat halaman detail permintaan.
- [ ] Membuat tombol approve.
- [ ] Membuat tombol reject.
- [ ] Membuat halaman pencatatan barang diterima.

## 6.4 Mobile Implementation

- [ ] Membuat halaman permintaan supplier.
- [ ] Membuat halaman tambah permintaan.
- [ ] Membuat halaman detail permintaan.
- [ ] Membuat fitur approve dan reject.
- [ ] Membuat halaman pencatatan barang masuk.

**Acceptance Criteria:**
Admin dapat mengelola permintaan supplier dan mencatat barang yang diterima.

---

# PHASE 7 — MACHINE LEARNING DEVELOPMENT

## 7.1 ML Environment

- [ ] Menyiapkan environment Python.
- [ ] Membuat requirements.txt.
- [ ] Menyiapkan struktur proyek ML.
- [ ] Menyiapkan struktur penyimpanan dataset.

## 7.2 Dataset Preparation

- [ ] Menentukan format dataset.
- [ ] Menyiapkan dataset Ban.
- [ ] Menyiapkan dataset Rantai.
- [ ] Menyiapkan dataset Kampas Rem.
- [ ] Menyiapkan dataset Filter Udara.
- [ ] Menyiapkan dataset Busi.
- [ ] Melakukan pemeriksaan kualitas gambar.
- [ ] Melakukan preprocessing dataset.
- [ ] Membagi dataset training, validation, dan testing.

## 7.3 Model Development

- [ ] Menentukan arsitektur model klasifikasi.
- [ ] Membuat pipeline preprocessing.
- [ ] Membuat proses training.
- [ ] Melakukan evaluasi model.
- [ ] Mengukur accuracy, precision, recall, dan F1-score.
- [ ] Membuat confusion matrix.
- [ ] Menyimpan model hasil training.
- [ ] Melakukan pengujian prediksi gambar baru.

## 7.4 ML Service

- [ ] Membuat service menggunakan FastAPI.
- [ ] Membuat endpoint prediksi gambar.
- [ ] Membuat validasi format gambar.
- [ ] Membuat response kategori prediksi.
- [ ] Membuat response confidence score.
- [ ] Membuat error handling.
- [ ] Menguji service secara mandiri.

**Acceptance Criteria:**
Model mampu melakukan klasifikasi terhadap lima kategori sparepart dan dapat digunakan melalui API Python.

---

# PHASE 8 — MACHINE LEARNING INTEGRATION & VALIDATION

## 8.1 Laravel Integration

- [ ] Membuat konfigurasi ML Service.
- [ ] Membuat ML Validation Controller.
- [ ] Membuat komunikasi Laravel dengan FastAPI.
- [ ] Membuat pengiriman gambar.
- [ ] Menerima hasil klasifikasi.
- [ ] Menyimpan hasil prediksi.
- [ ] Menyimpan confidence score.
- [ ] Membuat error handling apabila ML Service tidak tersedia.

## 8.2 Validation Workflow

- [ ] Membuat halaman upload gambar.
- [ ] Membuat fitur kamera atau upload foto.
- [ ] Menampilkan hasil klasifikasi.
- [ ] Menampilkan confidence score.
- [ ] Membuat tombol foto ulang.
- [ ] Membuat tombol accept.
- [ ] Membuat pemeriksaan kategori.
- [ ] Membuat pemilihan kode sparepart.
- [ ] Membuat pemilihan kompatibilitas motor.
- [ ] Membuat proses validasi admin.
- [ ] Menghubungkan hasil validasi dengan barang masuk.

## 8.3 Stock Integration

- [ ] Memastikan barang belum tervalidasi tidak menambah stok.
- [ ] Memastikan barang yang sudah divalidasi tetap membutuhkan persetujuan penerimaan.
- [ ] Menambahkan stok setelah penerimaan selesai.
- [ ] Mencatat transaksi barang masuk.
- [ ] Memastikan tidak terjadi penambahan stok ganda.

## 8.4 Mobile Integration

- [ ] Membuat halaman ML Validation.
- [ ] Mengintegrasikan kamera Android.
- [ ] Mengirim gambar ke Laravel API.
- [ ] Menampilkan hasil prediksi.
- [ ] Membuat fitur foto ulang.
- [ ] Membuat fitur accept.
- [ ] Membuat proses validasi melalui Android.

**Acceptance Criteria:**
Admin dapat mengambil foto sparepart, mendapatkan hasil klasifikasi, melakukan validasi, dan menyimpan barang masuk melalui web maupun Android.

---

# PHASE 9 — BARANG KELUAR

## 9.1 Backend

- [ ] Membuat Outgoing Request Controller.
- [ ] Membuat API permintaan departemen.
- [ ] Membuat API daftar permintaan.
- [ ] Membuat API detail permintaan.
- [ ] Membuat API approve.
- [ ] Membuat API reject.
- [ ] Membuat validasi stok.
- [ ] Membuat proses pengeluaran barang.
- [ ] Membuat pengurangan stok.
- [ ] Membuat riwayat barang keluar.
- [ ] Mencegah pengeluaran stok ganda.

## 9.2 Web

- [ ] Membuat halaman barang keluar.
- [ ] Membuat halaman permintaan departemen.
- [ ] Membuat form permintaan.
- [ ] Membuat halaman detail permintaan.
- [ ] Membuat tombol approve.
- [ ] Membuat tombol reject.
- [ ] Membuat halaman riwayat barang keluar.

## 9.3 Mobile

- [ ] Membuat halaman barang keluar.
- [ ] Membuat halaman permintaan departemen.
- [ ] Membuat form permintaan.
- [ ] Membuat halaman detail permintaan.
- [ ] Membuat fitur approve.
- [ ] Membuat fitur reject.
- [ ] Membuat halaman riwayat barang keluar.

**Acceptance Criteria:**
Admin dapat mengelola permintaan departemen dan mengeluarkan stok sesuai jumlah yang disetujui serta benar-benar dikirim.

---

# PHASE 10 — MONITORING & REPORTING

## 10.1 Backend

- [ ] Membuat API monitoring stok.
- [ ] Membuat API statistik barang masuk.
- [ ] Membuat API statistik barang keluar.
- [ ] Membuat API perkembangan stok bulanan.
- [ ] Membuat filter berdasarkan bulan.
- [ ] Membuat filter berdasarkan tahun.

## 10.2 Web

- [ ] Membuat halaman monitoring.
- [ ] Membuat grafik barang masuk.
- [ ] Membuat grafik barang keluar.
- [ ] Membuat grafik perkembangan stok.
- [ ] Membuat ringkasan stok berdasarkan kategori.
- [ ] Membuat filter periode.

## 10.3 Mobile

- [ ] Membuat halaman monitoring.
- [ ] Membuat grafik statistik.
- [ ] Membuat ringkasan stok.
- [ ] Membuat filter periode.

**Acceptance Criteria:**
Monitoring menampilkan perkembangan stok berdasarkan transaksi yang tersimpan di database.

---

# PHASE 11 — REST API FINALIZATION

- [ ] Memeriksa seluruh endpoint.
- [ ] Memeriksa HTTP method.
- [ ] Memeriksa request validation.
- [ ] Memeriksa response JSON.
- [ ] Memeriksa HTTP status code.
- [ ] Memeriksa authentication middleware.
- [ ] Memeriksa authorization.
- [ ] Menguji seluruh endpoint menggunakan Postman.
- [ ] Membuat dokumentasi API.
- [ ] Menguji integrasi Android dengan API.
- [ ] Menguji integrasi Laravel dengan FastAPI.

**Acceptance Criteria:**
Seluruh endpoint utama dapat digunakan dan memiliki dokumentasi yang jelas.

---

# PHASE 12 — MOBILE APPLICATION FINALIZATION

- [ ] Memeriksa struktur proyek Flutter.
- [ ] Memeriksa seluruh halaman.
- [ ] Memeriksa navigasi.
- [ ] Memeriksa autentikasi.
- [ ] Memeriksa seluruh fitur CRUD.
- [ ] Memeriksa integrasi API.
- [ ] Memeriksa kamera.
- [ ] Memeriksa proses ML Validation.
- [ ] Memeriksa barang masuk.
- [ ] Memeriksa barang keluar.
- [ ] Memeriksa monitoring.
- [ ] Memeriksa tampilan pada berbagai ukuran layar.
- [ ] Memeriksa penanganan koneksi internet.
- [ ] Menguji aplikasi pada Android Emulator.

**Acceptance Criteria:**
Aplikasi Android dapat menjalankan seluruh fitur utama sesuai PRD.

---

# PHASE 13 — INTEGRATION TESTING

## 13.1 Backend Testing

- [ ] Menguji authentication.
- [ ] Menguji CRUD sparepart.
- [ ] Menguji CRUD supplier.
- [ ] Menguji barang masuk.
- [ ] Menguji validasi ML.
- [ ] Menguji barang keluar.
- [ ] Menguji monitoring.
- [ ] Menguji konsistensi stok.

## 13.2 Integration Testing

- [ ] Menguji komunikasi Laravel dengan MySQL.
- [ ] Menguji komunikasi Laravel dengan FastAPI.
- [ ] Menguji komunikasi Flutter dengan Laravel.
- [ ] Menguji kesesuaian data web dan Android.
- [ ] Menguji proses barang masuk dari awal sampai selesai.
- [ ] Menguji proses barang keluar dari awal sampai selesai.

## 13.3 Error Testing

- [ ] Menguji login dengan kredensial salah.
- [ ] Menguji input data tidak valid.
- [ ] Menguji gambar dengan format tidak didukung.
- [ ] Menguji ML Service tidak tersedia.
- [ ] Menguji permintaan melebihi stok.
- [ ] Menguji pengiriman transaksi berulang.
- [ ] Menguji akses endpoint tanpa autentikasi.

**Acceptance Criteria:**
Seluruh alur utama berjalan dengan benar dan tidak menyebabkan inkonsistensi data.

---

# PHASE 14 — DOCUMENTATION & FINALIZATION

## 14.1 Documentation

- [ ] Melengkapi README.md.
- [ ] Melengkapi dokumentasi instalasi backend.
- [ ] Melengkapi dokumentasi instalasi mobile.
- [ ] Melengkapi dokumentasi Machine Learning.
- [ ] Melengkapi dokumentasi REST API.
- [ ] Memeriksa PRD.
- [ ] Menyusun atau memperbarui SRS.
- [ ] Menyusun atau memperbarui SDD.
- [ ] Memastikan implementasi sesuai SRS.
- [ ] Memastikan implementasi sesuai SDD.

## 14.2 Final Testing

- [ ] Melakukan pengujian web.
- [ ] Melakukan pengujian Android.
- [ ] Melakukan pengujian Machine Learning.
- [ ] Melakukan pengujian integrasi.
- [ ] Memperbaiki bug.
- [ ] Memastikan seluruh acceptance criteria terpenuhi.

## 14.3 GitHub Finalization

- [ ] Memeriksa commit history.
- [ ] Memeriksa seluruh branch.
- [ ] Memeriksa seluruh Pull Request.
- [ ] Memastikan perubahan sudah masuk main.
- [ ] Memastikan repository memiliki dokumentasi lengkap.

**Acceptance Criteria:**
Proyek selesai, teruji, terdokumentasi, dan siap untuk demonstrasi tugas besar.

---

# GLOBAL DEVELOPMENT RULES

1. Seluruh implementasi harus mengikuti PRD.
2. Jangan mengembangkan fitur di luar scope tanpa persetujuan.
3. Laravel menjadi pusat pengelolaan data.
4. Flutter menggunakan REST API Laravel.
5. Machine Learning hanya memberikan hasil klasifikasi dan tidak mengubah stok secara langsung.
6. Setiap transaksi stok harus memiliki riwayat.
7. Setiap perubahan database harus menggunakan migration.
8. Setiap fitur harus diuji sebelum dinyatakan selesai.
9. Jangan menghapus fitur yang sudah selesai tanpa alasan teknis yang jelas.
10. Jangan mengubah struktur proyek utama tanpa persetujuan.
11. Jangan memasukkan kredensial atau file .env ke GitHub.
12. Setiap pekerjaan harus memiliki commit yang jelas.
13. Gunakan branch terpisah untuk pengembangan fitur.
14. Perubahan ke main dilakukan melalui Pull Request dan review.

---

**END OF TODO**
