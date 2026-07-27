# SIM PAUDQU

Sistem Informasi Penerimaan Peserta Didik Baru (PPDB) PAUD berbasis web yang dikembangkan sebagai proyek UAS mata kuliah Pemrograman Web.

Aplikasi ini dirancang untuk mempermudah proses pendaftaran siswa baru secara online mulai dari pengisian data, upload dokumen, verifikasi administrasi, pembayaran, hingga pembuatan laporan.

---

## Preview

Dashboard
<img width="1519" height="690" alt="image" src="https://github.com/user-attachments/assets/eee17c53-98f4-4aae-ae56-60b0c26af139" />

Login user
<img width="1536" height="690" alt="image" src="https://github.com/user-attachments/assets/2346d7bd-64b0-4a04-847a-a6aacdc1fc92" />

Daftar user
<img width="1516" height="687" alt="image" src="https://github.com/user-attachments/assets/c6686814-430c-4ae0-a48f-c1006bd85ee6" />

Dashboard Wali Murid
<img width="1536" height="693" alt="image" src="https://github.com/user-attachments/assets/e6c3f8e8-165f-4751-9064-0f3d7a3557ff" />

---

# Fitur

## Wali Murid

- Registrasi akun
- Login
- Mengisi data orang tua
- Mengisi data anak
- Upload dokumen persyaratan
- Melihat status pendaftaran
- Upload bukti pembayaran
- Melihat status pembayaran
- Edit profil

---

## Admin

- Login Admin
- Dashboard
- Verifikasi data pendaftaran
- Verifikasi pembayaran
- Mengelola data siswa
- Mengelola akun pengguna
- Cetak laporan
- Monitoring seluruh proses PPDB

---

## Kepala PAUD

- Dashboard monitoring
- Melihat seluruh laporan
- Memberikan catatan
- Cetak laporan siswa
- Cetak laporan pembayaran

---

# Teknologi yang Digunakan

- PHP Native
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap
- XAMPP

---

# Struktur Folder

```
SIM_PAUDQU
│
├── admin/
├── auth/
├── config/
├── kepala/
├── wali/
├── assets/
├── index.php
└── register.php
```

---

# Instalasi

1. Clone repository

```bash
git clone https://github.com/username/SIM_PAUDQU.git
```

2. Pindahkan project ke folder

```
htdocs
```

3. Import database

```
database.sql
```

4. Edit konfigurasi database

```
config/database.php
```

5. Jalankan melalui

```
http://localhost/SIM_PAUDQU
```

---

# Alur Sistem

1. Wali Murid membuat akun
2. Login ke sistem
3. Mengisi data orang tua
4. Mengisi data calon siswa
5. Upload dokumen
6. Admin melakukan verifikasi
7. Wali mengunggah pembayaran
8. Admin memverifikasi pembayaran
9. Kepala PAUD memonitor seluruh proses
10. Laporan dapat dicetak

---

# Tujuan Pengembangan

Proyek ini dibuat sebagai implementasi konsep:

- Authentication
- Role Based Access Control
- CRUD
- Upload File
- Validasi Data
- Dashboard
- Laporan
- Manajemen Data Siswa

---

# Pengembangan Selanjutnya

Beberapa pengembangan yang dapat dilakukan:

- Email Notification
- QR Code pada bukti pendaftaran
- Export Excel
- Responsive Mobile
- REST API
- Framework Laravel
- Multi Tahun Ajaran
- Grafik Dashboard
- Audit Log

---

# Author

**Noval Krisfa Albani**

Mahasiswa Teknik Informatika

GitHub:
https://github.com/USERNAME

---

# Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan portofolio.
