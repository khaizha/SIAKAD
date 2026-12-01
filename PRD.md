# Product Requirements Document (PRD)
**Nama Produk:** Sistem Informasi Akademik (SIAKAD) Terintegrasi  
**Konteks Institusi:** Universitas Jenderal Achmad Yani (UNJANI) — Tugas Besar Implementasi Perangkat Lunak (IPL)  
**Platform:** Aplikasi Web Responsif (Desktop & Mobile Browser)  
**Tech Stack:** Laravel 11/12 (PHP 8.2+), Laravel Blade, Bootstrap 5.3, Vanilla JavaScript, MySQL  

---

## 1. Latar Belakang & Tujuan Produk

### 1.1 Masalah yang Diselesaikan (Problem Statement)
Pengelolaan administrasi akademik secara manual atau melalui sistem yang terpisah menyebabkan keterlambatan pemrosesan data, risiko duplikasi dan kesalahan input (seperti jadwal kuliah bentrok atau salah hitung batas SKS), serta lambatnya akses informasi nilai, Kartu Rencana Studi (KRS), dan Kartu Hasil Studi (KHS) bagi mahasiswa maupun dosen.

### 1.2 Tujuan Utama (Product Objectives)
1. **Sentralisasi Data:** Mengintegrasikan data mahasiswa, dosen, kurikulum, kelas, mata kuliah, jadwal, KRS, dan nilai ke dalam satu database MySQL terpusat.
2. **Otomatisasi Alur Akademik:** Mendigitalisasi pengisian dan verifikasi KRS, deteksi bentrok jadwal kuliah, serta kalkulasi nilai akhir, Indeks Prestasi Semester (IPS), dan Indeks Prestasi Kumulatif (IPK).
3. **Transparansi Real-Time:** Menyediakan dashboard khusus sesuai peran (*role*) agar Admin, Dosen/Dosen Wali, dan Mahasiswa dapat memantau aktivitas akademik secara langsung.
4. **Pelaporan Siap Cetak:** Menghasilkan dokumen KHS, Transkrip Nilai Sementara, dan rekap laporan akademik dalam format digital maupun siap cetak/PDF.

### 1.3 Metrik Keberhasilan (Success Metrics)
* Validasi pengisian KRS mampu mencegah kelebihan batas SKS maupun bentrok jam kuliah secara otomatis ($0\%$ kesalahan jadwal pada KRS yang diajukan).
* Validasi penjadwalan kuliah mampu mencegah bentrok ruangan dan dosen pengampu secara otomatis.
* Waktu respons sistem untuk proses utama (login, simpan KRS, input nilai, muat KHS) di bawah $3\text{ detik}$.
* Seluruh fitur antar-modul (Autentikasi, Database, Admin, Jadwal, Mahasiswa, dan Dosen) terintegrasi mulus tanpa konflik tampilan maupun struktur data.

---

## 2. Target Pengguna & Pembagian Modul Tim

Sistem menggunakan mekanisme autentikasi terpusat dengan pembagian hak akses berbasis peran (*Role-Based Access Control*) sesuai pembagian tanggung jawab tim:

| Modul / Lapisan Sistem | PIC Anggota | Hak Akses & Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **Autentikasi & Kerangka Utama** | **Izha** | Setup proyek Laravel, master layout Blade + Bootstrap 5, *routing* utama, Login/Logout, *middleware* hak akses (`admin`, `dosen`, `mahasiswa`), kerangka awal dashboard, dan integrasi akhir. |
| **Arsitektur Database** | **Dilla** | Perancangan ERD, relasi antar-tabel, pembuatan seluruh file *Laravel Migrations*, dan koordinasi kebutuhan kolom data tiap modul. |
| **Modul Admin (Master Data)** | **Ali** | Dashboard Admin, CRUD Data Mahasiswa, Data Dosen, Mata Kuliah, Kurikulum, Kelas, dan Manajemen Akun Pengguna. |
| **Modul Jadwal & Laporan** | **Rofid** | CRUD Jadwal Perkuliahan (MK, dosen, kelas, ruang, hari, jam), validasi jadwal anti-bentrok, serta laporan dan rekap akademik siap cetak. |
| **Modul Mahasiswa** | **Dika** | Dashboard Mahasiswa, profil & status akademik, pengisian KRS + validasi SKS & bentrok jadwal, status persetujuan KRS, jadwal kuliah mahasiswa, rincian nilai (Tugas, UTS, UAS, Akhir), halaman KHS, Transkrip Nilai Sementara, dan fitur cetak/unduh hasil studi. |
| **Modul Dosen & Dosen Wali** | **Rendi** | Dashboard Dosen, jadwal mengajar, daftar MK & kelas yang diajar, daftar mahasiswa per kelas, daftar mahasiswa bimbingan, persetujuan/penolakan KRS, input/ubah nilai (Tugas, UTS, UAS) + kalkulasi nilai akhir, serta riwayat nilai. |

---

## 3. Spesifikasi Tech Stack & Standar Teknis Tim

Agar kode dari seluruh anggota tim dapat digabungkan tanpa bentrok (*merge conflict*) dan memiliki tampilan yang seragam, seluruh anggota wajib mengikuti standar berikut:

* **Backend Framework:** Laravel 11 / 12 (PHP 8.2+)
* **Frontend Templating:** Laravel Blade (`@extends('layouts.app')` dan `@section('content')`)
* **UI Framework & Icons:** **Bootstrap 5.3** + **Bootstrap Icons** *(Gunakan satu framework Bootstrap 5 secara konsisten di seluruh halaman)*
* **Client-Side Interactivity:** Vanilla JavaScript (untuk kalkulasi total SKS secara *live* saat centang KRS dan kalkulasi nilai akhir)
* **Database:** MySQL (menggunakan Eloquent ORM, Migrations, dan Seeders)
* **Cetak / Ekspor PDF:** `barryvdh/laravel-dompdf` atau CSS `@media print` untuk mencetak KHS, Transkrip Sementara, dan Laporan Akademik.

---

## 4. Spesifikasi Fitur Fungsional Per Modul

### 4.1 Modul Autentikasi & Kerangka Layout (PIC: Izha)
* **Login Multi-Role (`/login`):** Pengguna masuk menggunakan **NIM** (Mahasiswa) atau **NIDN/NIP/Username** (Dosen & Admin) beserta *password*.
* **Logout (`/logout`):** Menghapus sesi autentikasi pengguna dan mengarahkan kembali ke halaman login.
* **Middleware Hak Akses:** Proteksi grup rute `/admin/*`, `/dosen/*`, dan `/mahasiswa/*` menggunakan *middleware* peran masing-masing agar pengguna tidak dapat mengakses halaman di luar hak aksesnya.
* **Master Layout (`resources/views/layouts/app.blade.php`):** Menyediakan kerangka antarmuka utama (*Sidebar* navigasi kiri dan *Navbar* atas berbasis Bootstrap 5) yang menyesuaikan menu navigasi berdasarkan peran pengguna yang sedang login.

### 4.2 Modul Admin — Master Data (PIC: Ali)
* **Dashboard Admin (`/admin/dashboard`):** Menampilkan ringkasan statistik jumlah mahasiswa aktif/nonaktif, jumlah dosen, jumlah mata kuliah, jumlah kelas, serta pintasan pengelolaan data akademik.
* **Manajemen Data Mahasiswa (`/admin/mahasiswa`):** Tambah, lihat detail, ubah, hapus, pencarian (NIM/nama), filter (prodi/angkatan), serta pengaturan Dosen Wali, Kelas, dan Status Akademik mahasiswa.
* **Manajemen Data Dosen (`/admin/dosen`):** Tambah, lihat, ubah, dan hapus data dosen beserta penugasan status Dosen Wali.
* **Manajemen Kurikulum (`/admin/kurikulum`):** Tambah, ubah, hapus, dan aktifkan/nonaktifkan data kurikulum akademik.
* **Manajemen Mata Kuliah (`/admin/matakuliah`):** Tambah, ubah, dan hapus data mata kuliah (kode MK, nama MK, SKS, semester, kategori wajib/pilihan, serta relasi ke kurikulum).
* **Manajemen Kelas (`/admin/kelas`):** Tambah, ubah, dan hapus data kelas perkuliahan (kode kelas, nama kelas, program studi, angkatan, kapasitas).
* **Manajemen Akun Pengguna (`/admin/users`):** Pengelolaan akun login, penetapan peran (`admin`, `dosen`, `mahasiswa`), dan reset kata sandi pengguna.

### 4.3 Modul Jadwal & Laporan Akademik (PIC: Rofid)
* **Pengelolaan Jadwal Perkuliahan (`/admin/jadwal`):**
  * Fitur tambah, lihat, ubah, hapus, serta filter jadwal berdasarkan hari, ruangan, atau kelas.
  * Mengatur kombinasi **Mata Kuliah, Dosen Pengampu, Kelas, Ruangan, Hari, dan Jam Mulai–Selesai**.
  * **Validasi Anti-Bentrok:** Sistem menolak penyimpanan jadwal apabila terdapat **ruangan yang sama** atau **dosen pengampu yang sama** pada hari dan rentang jam yang beririsan.
* **Laporan & Rekap Data Akademik (`/admin/laporan`):**
  * Menampilkan rekap data mahasiswa, rekap jadwal perkuliahan, rekap distribusi nilai per mata kuliah/kelas, dan statistik akademik.
  * Menyediakan fitur cetak atau ekspor laporan sesuai kebutuhan bagian akademik.

### 4.4 Modul Mahasiswa (PIC: Dika)
* **Dashboard Mahasiswa (`/mahasiswa/dashboard`):**
  * Menampilkan profil lengkap mahasiswa (Nama, NIM, Prodi, Angkatan, Semester Aktif, Dosen Wali, dan Status Akademik).
  * Menampilkan ringkasan **IPK Kumulatif**, **IPS Semester Terakhir**, **Total SKS Lulus**, **Status KRS Semester Ini**, serta jadwal kuliah hari berjalan.
* **Pengisian & Status KRS (`/mahasiswa/krs`):**
  * Menampilkan daftar mata kuliah dan jadwal kelas yang dibuka beserta batas maksimal SKS mahasiswa.
  * **Validasi Pengisian KRS:** Menghitung total SKS secara *real-time*, menolak pengajuan jika total SKS melebihi batas maksimal, mencegah pemilihan mata kuliah ganda, dan mencegah pemilihan dua mata kuliah dengan jadwal hari/jam yang bentrok.
  * Menampilkan status persetujuan KRS (`draft`, `menunggu`, `disetujui`, `ditolak`) beserta catatan revisi dari Dosen Wali jika ditolak.
* **Jadwal Perkuliahan Mahasiswa (`/mahasiswa/jadwal`):**
  * Menampilkan jadwal kuliah semester berjalan berdasarkan KRS yang telah disetujui lengkap dengan hari, jam, ruangan, kelas, dan dosen pengampu.
* **Rincian Nilai, KHS, & Transkrip Sementara (`/mahasiswa/nilai`, `/mahasiswa/khs`, `/mahasiswa/transkrip`):**
  * Menampilkan rincian komponen **Nilai Tugas, Nilai UTS, Nilai UAS, Nilai Akhir, dan Grade** per semester.
  * Menampilkan halaman **Kartu Hasil Studi (KHS)** per semester lengkap dengan perhitungan **IPS**:
    $$\text{IPS} = \frac{\sum (\text{SKS}_i \times \text{Bobot}_i)}{\sum \text{SKS}_i}$$
  * Menampilkan **Transkrip Nilai Sementara** lintas semester lengkap dengan perhitungan **IPK Kumulatif**:
    $$\text{IPK} = \frac{\sum (\text{SKS}_{\text{total}} \times \text{Bobot}_{\text{total}})}{\sum \text{SKS}_{\text{total}}}$$
  * Menyediakan tombol **Cetak / Unduh PDF** untuk KHS dan Transkrip Nilai Sementara.

### 4.5 Modul Dosen & Dosen Wali (PIC: Rendi)
* **Dashboard Dosen (`/dosen/dashboard`):**
  * Menampilkan ringkasan profil dosen (NIDN, jabatan, prodi), jadwal mengajar hari ini, daftar mata kuliah yang diampu, serta jumlah pengajuan KRS mahasiswa bimbingan yang menunggu verifikasi.
* **Jadwal Mengajar & Daftar Kelas (`/dosen/jadwal`, `/dosen/kelas`):**
  * Menampilkan jadwal mengajar dosen serta daftar mata kuliah dan kelas yang diampu.
  * Menampilkan daftar peserta mahasiswa di setiap kelas yang diajar.
* **Perwalian & Persetujuan KRS (`/dosen/perwalian`):**
  * Menampilkan daftar mahasiswa bimbingan akademik beserta status KRS masing-masing.
  * Fitur melihat detail mata kuliah yang diambil mahasiswa lalu **Menyetujui (`disetujui`)** atau **Menolak (`ditolak`)** KRS dengan kolom catatan revisi.
* **Input & Riwayat Nilai Mahasiswa (`/dosen/nilai`):**
  * Form input dan ubah komponen **Nilai Tugas, Nilai UTS, dan Nilai UAS** untuk mahasiswa pada kelas yang diampu.
  * **Kalkulasi Otomatis Nilai Akhir & Grade:**
    $$\text{Nilai Akhir} = (0.10 \times \text{Tugas}) + (0.30 \times \text{UTS}) + (0.60 \times \text{UAS})$$
    Konversi huruf mutu: $A \ge 80$ ($4.00$), $A- \ge 75$ ($3.75$), $B+ \ge 70$ ($3.50$), $B \ge 65$ ($3.00$), $C \ge 55$ ($2.00$), $D \ge 40$ ($1.00$), $E < 40$ ($0.00$).
  * Menampilkan riwayat nilai mahasiswa yang telah diinput.

---

## 5. Desain Skema Database (MySQL / Laravel Migrations — PIC: Dilla)

Struktur tabel relasional yang menjadi acuan bersama seluruh tim:

1. **`users`**
   * `id` (PK, BigInt Auto Increment)
   * `username` (String, Unique — NIM untuk mahasiswa, NIDN/NIP untuk dosen/admin)
   * `name` (String)
   * `email` (String, Unique)
   * `password` (String, Hashed)
   * `role` (Enum: `'admin'`, `'dosen'`, `'mahasiswa'`)
   * `avatar` (String, Nullable)
   * `timestamps`

2. **`kurikulums`**
   * `id` (PK, BigInt Auto Increment)
   * `kode_kurikulum` (String, Unique)
   * `nama_kurikulum` (String)
   * `tahun_mulai` (Year)
   * `is_aktif` (Boolean, Default: `true`)
   * `timestamps`

3. **`kelas`**
   * `id` (PK, BigInt Auto Increment)
   * `kode_kelas` (String, Unique)
   * `nama_kelas` (String)
   * `program_studi` (String)
   * `angkatan` (Integer)
   * `kapasitas` (Integer, Default: `40`)
   * `timestamps`

4. **`dosens`**
   * `nidn` (PK, String)
   * `user_id` (FK $\rightarrow$ `users.id`, Cascade Delete)
   * `nama` (String)
   * `email` (String)
   * `no_hp` (String, Nullable)
   * `jabatan` (String)
   * `program_studi` (String)
   * `is_wali` (Boolean, Default: `true`)
   * `timestamps`

5. **`mahasiswas`**
   * `nim` (PK, String)
   * `user_id` (FK $\rightarrow$ `users.id`, Cascade Delete)
   * `dosen_wali_nidn` (FK $\rightarrow$ `dosens.nidn`, Nullable)
   * `kelas_id` (FK $\rightarrow$ `kelas.id`, Nullable)
   * `kurikulum_id` (FK $\rightarrow$ `kurikulums.id`, Nullable)
   * `nama` (String)
   * `tanggal_lahir` (Date, Nullable)
   * `jenis_kelamin` (Enum: `'L'`, `'P'`)
   * `alamat` (Text, Nullable)
   * `no_hp` (String, Nullable)
   * `program_studi` (String)
   * `angkatan` (Integer)
   * `semester_aktif` (Integer, Default: `1`)
   * `jatah_sks` (Integer, Default: `24`)
   * `status_akademik` (Enum: `'Aktif'`, `'Cuti'`, `'Nonaktif'`, `'Lulus'`, Default: `'Aktif'`)
   * `timestamps`

6. **`mata_kuliahs`**
   * `kode_mk` (PK, String)
   * `kurikulum_id` (FK $\rightarrow$ `kurikulums.id`, Cascade Delete)
   * `nama_mk` (String)
   * `sks` (Integer)
   * `semester` (Integer)
   * `program_studi` (String)
   * `kategori` (Enum: `'Wajib'`, `'Pilihan'`, Default: `'Wajib'`)
   * `timestamps`

7. **`jadwals`**
   * `id` (PK, BigInt Auto Increment)
   * `kode_mk` (FK $\rightarrow$ `mata_kuliahs.kode_mk`, Cascade Delete)
   * `nidn` (FK $\rightarrow$ `dosens.nidn`, Cascade Delete)
   * `kelas_id` (FK $\rightarrow$ `kelas.id`, Cascade Delete)
   * `hari` (Enum: `'Senin'`, `'Selasa'`, `'Rabu'`, `'Kamis'`, `'Jumat'`, `'Sabtu'`)
   * `jam_mulai` (Time)
   * `jam_selesai` (Time)
   * `ruangan` (String)
   * `tahun_ajaran` (String)
   * `timestamps`

8. **`krs`**
   * `id` (PK, BigInt Auto Increment)
   * `nim` (FK $\rightarrow$ `mahasiswas.nim`, Cascade Delete)
   * `semester` (Integer)
   * `tahun_ajaran` (String)
   * `total_sks` (Integer, Default: `0`)
   * `status` (Enum: `'draft'`, `'menunggu'`, `'disetujui'`, `'ditolak'`, Default: `'draft'`)
   * `catatan_wali` (Text, Nullable)
   * `verified_at` (Timestamp, Nullable)
   * `timestamps`

9. **`krs_details`**
   * `id` (PK, BigInt Auto Increment)
   * `krs_id` (FK $\rightarrow$ `krs.id`, Cascade Delete)
   * `jadwal_id` (FK $\rightarrow$ `jadwals.id`, Cascade Delete)
   * `kode_mk` (FK $\rightarrow$ `mata_kuliahs.kode_mk`, Cascade Delete)
   * `timestamps`

10. **`nilais`**
    * `id` (PK, BigInt Auto Increment)
    * `nim` (FK $\rightarrow$ `mahasiswas.nim`, Cascade Delete)
    * `kode_mk` (FK $\rightarrow$ `mata_kuliahs.kode_mk`, Cascade Delete)
    * `krs_detail_id` (FK $\rightarrow$ `krs_details.id`, Cascade Delete)
    * `nilai_tugas` (Decimal `5,2`, Default: `0`)
    * `nilai_uts` (Decimal `5,2`, Default: `0`)
    * `nilai_uas` (Decimal `5,2`, Default: `0`)
    * `nilai_akhir` (Decimal `5,2`, Default: `0`)
    * `nilai_huruf` (String `2`, Nullable)
    * `bobot` (Decimal `3,2`, Default: `0.00`)
    * `timestamps`

---

## 6. Panduan Antarmuka Pengguna (UI/UX Guidelines — Bootstrap 5)

* **Skema Warna SIAKAD:**
  * **Sidebar & Primary Accent:** Navy Tua (`#0F294A`) dikombinasikan dengan komponen Bootstrap 5 (`btn-primary`).
  * **Background Halaman:** Abu-abu terang (`#F4F6F9`).
  * **Card Konten:** `card border-0 shadow-sm rounded-3 bg-white`.
  * **Status Badge Bootstrap:**
    * Disetujui / Aktif / Lulus: `badge bg-success-subtle text-success border border-success-subtle`
    * Menunggu / Cuti: `badge bg-warning-subtle text-warning-emphasis border border-warning-subtle`
    * Ditolak / Nonaktif: `badge bg-danger-subtle text-danger border border-danger-subtle`
* **Komponen Standar:**
  * Gunakan `table-responsive` dan `table table-hover align-middle` untuk seluruh tabel data.
  * Sertakan aturan `@media print` atau template PDF khusus tanpa *sidebar* dan *navbar* pada halaman cetak KHS, Transkrip Nilai, dan Rekap Laporan.

---

## 7. Alur Kerja & Tahapan Implementasi Tim

1. **Fase 1 — Fondasi Sistem (Izha & Dilla):**
   * Inisialisasi proyek Laravel, penyusunan seluruh *migration* tabel dan *model* relasi, pemasangan master layout Bootstrap 5, fitur Login/Logout, *middleware* hak akses, serta *seeder* akun awal (`admin`, `dosen`, `mahasiswa`).
2. **Fase 2 — Master Data & Penjadwalan (Ali & Rofid):**
   * Pembangunan modul Admin (CRUD Mahasiswa, Dosen, Kurikulum, Mata Kuliah, Kelas, Akun) serta modul Pengelolaan Jadwal (CRUD Jadwal anti-bentrok) dan Rekap Laporan Akademik.
3. **Fase 3 — Siklus Akademik Mahasiswa & Dosen (Dika & Rendi):**
   * Pembangunan modul Mahasiswa (Dashboard, Pengisian KRS + validasi SKS/jadwal, Jadwal Kuliah, Nilai, KHS, Transkrip Sementara) serta modul Dosen/Dosen Wali (Dashboard, Jadwal Mengajar, Persetujuan KRS, Input & Kalkulasi Nilai Akhir).
4. **Fase 4 — Integrasi & Pengujian End-to-End (Seluruh Tim):**
   * Penggabungan seluruh *branch* fitur ke *branch* utama, pengujian alur penuh (Admin buat data & jadwal $\rightarrow$ Mahasiswa isi KRS $\rightarrow$ Dosen Wali setujui KRS $\rightarrow$ Dosen input nilai $\rightarrow$ Mahasiswa cetak KHS & Transkrip), dan perbaikan bug sebelum presentasi.