# PANDUAN 2 — Penyelesaian Proyek TVS Sparepart Inventory

**Baseline:** branch `main`, commit `b4a4368` (sesuaikan dengan main terbaru sebelum mulai).  
**Tujuan:** menyempurnakan UI Barang Masuk dan menyelesaikan integrasi Barang Keluar tanpa merusak fitur yang sudah berjalan.

## 1. Ringkasan progres

### Sudah dikerjakan
- Backend Laravel, API, autentikasi, dashboard dan master sparepart tersedia.
- Database MySQL Railway dan deployment backend tersedia.
- AI service OCR/RAG untuk invoice Barang Masuk tersedia.
- Barang Masuk sudah terintegrasi antara website Laravel, Flutter dan database Railway; alur pengajuan dan validasi telah diuji.
- Upload dan kamera invoice, pembacaan supplier/invoice/item, matching Matched/Unmatched dan validasi admin telah dikerjakan.
- Stok masuk diperbarui setelah validasi admin, bukan saat OCR membaca invoice.
- PR #23 telah di-merge ke main; commit terakhir yang dikonfirmasi `b4a4368`.

### Masih menjadi PR
- Penyempurnaan UI Barang Masuk website dan terutama Flutter: informasi dan alur Flutter harus jelas serta konsisten dengan website.
- Integrasi Barang Keluar belum selesai dan belum diuji menyeluruh. Periksa kode yang sudah ada sebelum menambah fitur; keberadaan file bukan bukti fitur selesai.
- Pengujian akhir lintas platform dan dokumentasi bukti.

## 2. Batasan kerja

Jangan membuat ulang Barang Masuk, OCR, RAG, login, atau database. Jangan mengubah kontrak API yang sudah dipakai tanpa koordinasi. Supplier berasal dari OCR, bukan dropdown yang tidak diperlukan. Status **Matched/Unmatched per item** harus tetap terlihat; status matching berbeda dari status validasi pengajuan. Jangan menambah stok sebelum admin menyetujui.

Website dan Flutter memakai backend Laravel dan database Railway yang sama. Flutter tidak boleh mengakses MySQL secara langsung. Pengujian Laravel lokal dengan `php artisan serve` boleh memakai database Railway jika konfigurasi benar; server lokal tidak berarti database lokal. Jangan menyimpan kredensial dalam Git atau membagikannya di grup.

## 3. Pembagian tugas

| Penanggung jawab | Fokus | Hasil wajib |
|---|---|---|
| Team lead | UI Barang Masuk, review, integrasi akhir | UI konsisten, PR direview, bukti uji |
| Anggota backend | Barang Keluar Laravel/API/database | Alur pengajuan, validasi, stok dan riwayat |
| Anggota web | Barang Keluar website | Halaman dan aksi terhubung ke backend |
| Anggota Flutter | Barang Keluar Flutter | Halaman dan aksi memakai API yang sama |

Koordinasikan kontrak API sebelum web/Flutter mengintegrasikan. Jangan mengubah file milik anggota lain tanpa koordinasi. Jika ada perubahan bersama seperti `api.service.dart`, beri tahu anggota lain sebelum mengedit.

## 4. PR team lead — UI Barang Masuk

Jadikan website acuan informasi dan alur bisnis, bukan menyalin layout desktop ke layar HP. Pertahankan integrasi yang sudah berhasil.

### Checklist
- [ ] Bandingkan daftar dan detail Barang Masuk web dengan Flutter.
- [ ] Tampilkan nomor/tanggal invoice, supplier, item, quantity, harga jika tersedia, dan status pengajuan.
- [ ] Tampilkan Matched/Unmatched per item; jangan hilangkan status ketika menghapus dropdown.
- [ ] Bedakan status matching dengan status validasi admin.
- [ ] Pastikan upload, kamera, preview, dan proses OCR tetap berfungsi.
- [ ] Pastikan loading, data kosong, error API, dan navigasi kembali jelas.
- [ ] Gunakan data API, bukan data dummy; periksa overflow pada layar kecil.
- [ ] Uji kembali pengajuan, validasi, dan tampilan lintas platform setelah perubahan UI.

## 5. Barang Keluar — alur bisnis yang disepakati

1. Pengguna mengajukan sparepart, jumlah, departemen dan catatan bila diperlukan.
2. Backend memvalidasi barang dan jumlah; pengajuan berstatus menunggu.
3. Admin memeriksa detail dan memilih Approve atau Reject.
4. Approve memeriksa stok terkini, mengurangi stok dan mencatat transaksi secara atomik.
5. Reject tidak mengubah stok dan mencatat alasan.
6. Website, Flutter, dashboard dan database menampilkan hasil yang konsisten.

### Aturan wajib
- Quantity bilangan bulat positif dan tidak melebihi stok tersedia.
- Barang harus terdaftar di master sparepart.
- Pengajuan tidak langsung mengurangi stok.
- Stok tidak boleh negatif; periksa ulang saat approve untuk menangani transaksi bersamaan.
- Satu pengajuan tidak boleh diproses dua kali. Gunakan database transaction dan penguncian yang sesuai.
- Catat riwayat stok, pemohon, validator, waktu dan status sesuai struktur yang ada.
- Hanya admin boleh memvalidasi. Jangan mengandalkan pembatasan UI saja; backend wajib memeriksa otorisasi.
- Periksa model, migration, controller dan route existing sebelum membuat tabel atau endpoint baru. Ikuti nama kolom yang sudah ada.

### Backend
- [ ] Audit model, migration, route dan controller Barang Keluar yang sudah ada.
- [ ] Sepakati endpoint, payload, response, status dan aturan error dengan anggota web/Flutter.
- [ ] Selesaikan pengajuan, daftar/detail, approve/reject, pengurangan stok dan riwayat.
- [ ] Uji API dan dokumentasikan contoh request/response tanpa token rahasia.

### Website
- [ ] Daftar, form pengajuan, pilihan sparepart dan stok tersedia.
- [ ] Detail, status, catatan, approve/reject khusus admin.
- [ ] Hubungkan ke backend yang sama; tampilkan pesan sukses/gagal.
- [ ] Uji pengajuan dan validasi dari website.

### Flutter
- [ ] Daftar dan detail pengajuan dari API.
- [ ] Form pengajuan dengan master sparepart, stok, quantity dan departemen.
- [ ] Status dan hasil validasi tampil jelas; loading, error, empty state dan refresh.
- [ ] Tidak menggunakan data dummy sebagai pengganti API.
- [ ] Uji pengajuan dari Flutter dan hasil validasi dari website.

## 6. Git dan aturan kolaborasi

Mulai dari repository masing-masing. Pastikan perubahan lokal sudah disimpan sebelum berpindah branch. Jika `git status` menunjukkan perubahan yang belum dipahami, berhenti dan koordinasikan; jangan pakai reset atau hapus paksa.

```powershell
git status
git switch main
git pull origin main
```

Buat branch sesuai tugas (pilih satu):

```powershell
git switch -c feat/barang-keluar-backend
# atau feat/barang-keluar-web
# atau feat/barang-keluar-flutter
# atau fix/ui-barang-masuk
```

Setelah selesai:

```powershell
git status
git diff --stat
git diff --check
# git add hanya file yang benar-benar dikerjakan
git add <path-file>
git commit -m "Deskripsi perubahan"
git push -u origin <nama-branch>
```

Buat Pull Request ke `main`, sertakan ringkasan perubahan, cara uji, hasil dan screenshot. Jangan push langsung ke main, jangan commit `.env`, token, password atau file backup. Team lead mereview dan menguji sebelum merge. Jangan menjalankan `migrate:fresh`, menghapus data Railway, atau menjalankan migration produksi tanpa persetujuan team lead.

## 7. Skenario pengujian wajib

| Skenario | Hasil yang diharapkan |
|---|---|
| Pengajuan valid | Tercatat pending, stok tetap |
| Quantity 0/negatif/melebihi stok | Ditolak backend |
| Approve | Stok berkurang sekali, riwayat tercatat |
| Reject | Stok tetap, alasan tercatat |
| Approve dua kali | Tidak ada pengurangan kedua |
| Stok berubah sebelum approve | Validasi ulang; tidak negatif |
| Pengajuan Flutter | Terlihat di website dan database |
| Validasi website | Status dan stok sesuai di Flutter |
| Dashboard | Angka sesuai transaksi |
| Regresi Barang Masuk | OCR, matching, validasi dan stok tetap berjalan |

Gunakan data uji yang disepakati; catat stok sebelum/sesudah, ID pengajuan, hasil API, screenshot web/Flutter dan bukti database. Jangan menguji dengan mengubah atau menghapus data nyata sembarangan.

## 8. Kriteria selesai

- [ ] UI Barang Masuk jelas dan konsisten di web/Flutter.
- [ ] Barang Keluar berjalan dari pengajuan sampai validasi.
- [ ] Stok dan riwayat benar di database Railway.
- [ ] Website dan Flutter menampilkan data yang sama setelah refresh.
- [ ] Skenario gagal dan validasi otorisasi diuji.
- [ ] Tidak ada regresi Barang Masuk.
- [ ] PR direview, bukti pengujian tersedia, lalu merge ke main.

## 9. Urutan kerja

1. Team lead membandingkan UI Barang Masuk web dan Flutter.
2. Backend mengaudit kode Barang Keluar dan menyepakati kontrak API.
3. Web dan Flutter mengerjakan sesuai kontrak; koordinasikan perubahan bersama.
4. Uji tiap bagian, lalu uji lintas platform dan database.
5. Review PR, merge bertahap, uji ulang dan dokumentasikan hasil.

**Prinsip akhir:** jangan menganggap fitur selesai hanya karena tampilannya ada. Selesai berarti alur bisnis, API, database, web dan Flutter terbukti konsisten.

---

## 10. Panduan akses server: lokal, port 8001, dan Railway

### 10.1 Pahami arsitektur proyek

Ada tiga komponen berbeda: server Laravel, database MySQL, dan AI service. Lokasi server Laravel tidak otomatis menentukan lokasi database. Server Laravel yang berjalan di laptop dapat menggunakan MySQL Railway jika konfigurasi koneksinya benar dan jaringan mengizinkan.

- Website Laravel: antarmuka web dan backend/API.
- Flutter: aplikasi mobile yang mengakses API Laravel, bukan MySQL langsung.
- MySQL Railway: database bersama untuk pengujian terkoordinasi.
- AI service: layanan Python untuk OCR/RAG, dipanggil oleh Laravel melalui `AI_SERVICE_URL`.

### 10.2 Perbedaan alamat dan port

| Alamat | Fungsi | Siapa yang dapat mengakses? |
|---|---|---|
| `http://127.0.0.1:8001` | Laravel lokal saat dijalankan dengan port 8001 | Laptop yang menjalankan server |
| `http://127.0.0.1:8000` | AI Python lokal jika dijalankan pada port 8000 | Laptop yang menjalankan AI |
| `https://tvs-sparepart-inventory-production.up.railway.app` | Website Laravel yang di-deploy di Railway | Pengguna yang memiliki akses/login sesuai aturan aplikasi |
| `https://tvs-sparepart-inventory-production.up.railway.app/api` | Base URL API Laravel Railway | Klien API yang memiliki autentikasi sesuai endpoint |
| `https://tvs-ai-service-production.up.railway.app` | AI service Railway | Backend yang dikonfigurasi untuk mengaksesnya; periksa endpoint yang tersedia |
| MySQL Railway | Penyimpanan data bersama | Backend atau pengelola berizin, bukan Flutter langsung |

Port 8001 bukan port database dan bukan alamat website Railway. Port ini hanya dipilih agar server Laravel lokal berjalan di laptop. Railway menyediakan URL HTTPS sendiri; jangan menambahkan `:8001` ke URL Railway. Port internal Railway ditentukan platform melalui konfigurasi deployment.

### 10.3 Cara menjalankan Laravel lokal di port 8001

Di PowerShell, dari root repository:

```powershell
cd C:\Laravel-Github\tvs-sparepart-inventory\backend
php artisan serve --host=127.0.0.1 --port=8001
```

Biarkan terminal terbuka. Buka `http://127.0.0.1:8001` di browser laptop. Untuk menghentikan server tekan Ctrl+C. Jika port sedang digunakan, hentikan proses yang memang milik sendiri atau pilih port lain dan sesuaikan alamat akses. Tidak perlu menjalankan `npm run migrate` untuk sekadar membuka website.

Server lokal menggunakan kode dan konfigurasi lokal. Pastikan dependensi proyek sudah terpasang dan `backend/.env` sudah disiapkan secara aman. Periksa `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dan `AI_SERVICE_URL`. Minta konfigurasi yang benar kepada team lead melalui kanal aman; jangan menyalin kredensial ke Git atau grup. Untuk akses MySQL Railway dari laptop, gunakan host dan port koneksi eksternal yang diberikan Railway; hostname internal Railway belum tentu dapat diakses dari laptop. Jangan menganggap koneksi sudah benar hanya karena halaman login terbuka.

Jika konfigurasi `.env` berubah, jalankan dari folder backend:

```powershell
php artisan config:clear
```

Hentikan dan jalankan ulang server lokal. Jika AI lokal digunakan, jalankan AI service secara terpisah dan arahkan `AI_SERVICE_URL` ke `http://127.0.0.1:8000` dari Laravel lokal. Jika memakai AI Railway, arahkan ke URL AI Railway yang disepakati. Laravel lokal dapat memakai database Railway sekaligus AI Railway.

### 10.4 Cara mengakses website dan API Railway

1. Buka `https://tvs-sparepart-inventory-production.up.railway.app` di browser.
2. Login dengan akun pengujian yang berizin.
3. Untuk Flutter, gunakan base URL API `https://tvs-sparepart-inventory-production.up.railway.app/api` sesuai konfigurasi aplikasi.
4. Jangan menambahkan `/api` dua kali jika path endpoint sudah ditambahkan oleh kode.
5. Periksa deployment dan log Railway bila perubahan di GitHub belum terlihat. Pastikan service memakai branch dan commit yang diharapkan.

Website Railway tidak memerlukan `php artisan serve` di laptop. Menutup laptop atau terminal lokal tidak menghentikan service Railway. Namun ketersediaannya tetap bergantung pada status deployment dan layanan Railway.

### 10.5 Matriks pilihan pengujian

| Skenario | Laravel | Database | AI |
|---|---|---|---|
| Uji kode lokal | Laptop:8001 | Sesuai `.env` lokal | Lokal atau Railway sesuai `.env` |
| Uji website online | Railway | MySQL Railway | AI Railway jika dikonfigurasi |
| Uji Flutter bersama tim | API Railway | MySQL Railway melalui Laravel | AI melalui Laravel |

Jika Laravel lokal diarahkan ke MySQL Railway, perubahan data dari website lokal dapat langsung terlihat di website Railway dan Flutter yang memakai database yang sama. **Ini bukan berarti kode lokal sudah ter-deploy.** Kode lokal dan kode Railway bisa berbeda walaupun datanya sama. Untuk menguji perubahan kode terbaru di website Railway, perubahan harus masuk branch deployment dan deployment harus berhasil.

### 10.6 Akses Flutter

- Untuk pengujian tim dan lintas platform, gunakan API Railway sebagai default.
- `127.0.0.1` pada HP atau emulator bukan otomatis laptop. Pada Android Emulator standar, `10.0.2.2` dapat mengarah ke host laptop jika server dan jaringan mengizinkan; gunakan hanya untuk pengujian lokal yang disepakati.
- HP fisik memerlukan alamat IP LAN laptop, jaringan yang sama, konfigurasi bind/firewall yang sesuai, dan pengaturan keamanan HTTP development bila diperlukan. Jangan membuka port ke internet tanpa pengamanan.
- Jangan mengubah base URL bersama tanpa koordinasi. Setelah menguji lokal, kembalikan konfigurasi ke URL yang disepakati sebelum commit.

### 10.7 Aturan keamanan pengujian

- Database Railway bersama berarti pengujian lokal dapat mengubah data bersama secara nyata. Koordinasikan data uji dan catat ID serta stok sebelum/sesudah.
- Jangan menjalankan `migrate:fresh`, `db:wipe`, seeder destruktif, atau menghapus data tanpa persetujuan.
- Jangan commit `.env`, password, token, atau dump database. Gunakan `.env.example` tanpa rahasia.
- Jangan menjalankan migration produksi tanpa review dan persetujuan team lead.
- Jika API gagal, periksa URL, status server/deployment, autentikasi dan log sebelum mengubah database.

### 10.8 Checklist bukti pengujian

- [ ] Catat commit/branch kode yang diuji.
- [ ] Catat apakah akses melalui localhost:8001 atau URL Railway.
- [ ] Catat apakah database dan AI menggunakan Railway atau lokal, tanpa mencatat rahasia.
- [ ] Catat ID pengajuan, stok sebelum/sesudah, hasil web dan Flutter.
- [ ] Pastikan tidak ada kredensial dalam screenshot atau laporan.
