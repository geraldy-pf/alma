# ALMA — Sistem Pemilihan Asisten Laboratorium (GDSS MOORA + Borda Voting)

Sistem Pendukung Keputusan Kelompok (*Group Decision Support System*) berbasis **CodeIgniter 4** untuk seleksi asisten laboratorium secara kolaboratif, objektif, dan transparan menggunakan metode **MOORA** (*Multi-Objective Optimization on the basis of Ratio Analysis*) dan agregasi **Borda Voting**.

---

## 1. Struktur 3 Role & Hak Akses (RBAC)

| Role | Username | Email | Password Default | Hak Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Kepala Laboratorium** | `kepalalab` | `ahmad.rizki@alma.ac.id` | `password123` | Menilai kandidat, **CRUD Kriteria & Bobot**, **CRUD Kandidat**, **Jalankan Konsensus Borda**, **Publikasi SK Keputusan**, Kelola Periode & Akun Penilai |
| **Dosen Pengampu Praktikum** | `dosen` | `sinta.wulandari@alma.ac.id` | `password123` | Menilai kandidat secara independen, melihat profil kandidat, **Kelola Deskripsi & Rubrik Indikator Kriteria (Skala 1–5)**, lihat MOORA & Laporan |
| **Koordinator Asisten Laboratorium** | `koordinator` | `dimas.pratama@alma.ac.id` | `password123` | Menilai kandidat secara independen, **CRUD Data Kandidat & Verifikasi Administrasi**, lihat MOORA, Konsensus Borda, Keputusan & Laporan |

---

## 2. Cara Menjalankan di XAMPP (Lokal)

1. Buka **XAMPP Control Panel**, jalankan **Apache** dan **MySQL**.
2. Database `alma_gdss` sudah dikonfigurasi pada file `.env` (`username = root`, `password = kosong`).
   - Jika ingin mengimpor ulang secara manual melalui **phpMyAdmin**, buat database `alma_gdss` lalu impor file `database/alma_gdss.sql`, **ATAU** jalankan melalui terminal:
     ```bash
     C:\xampp\php\php.exe spark migrate
     C:\xampp\php\php.exe spark db:seed DatabaseSeeder
     ```
3. Buka browser dan akses langsung:
   - **`http://localhost:8080/ALMA/`** *(sesuai port Apache XAMPP Anda pada port `8080`, atau `http://localhost/ALMA/` jika port standar `80` — sistem otomatis mendeteksi URL & port!)*
   - Atau melalui built-in server: `php spark serve` (`http://localhost:8080/`)

---

## 3. Panduan Deployment ke Hosting (cPanel / Shared Hosting / VPS)

1. Buat database MySQL dan user database di cPanel, lalu impor `database/alma_gdss.sql`.
2. Sesuaikan konfigurasi `.env` di server produksi:
   ```ini
   CI_ENVIRONMENT = production
   app.baseURL = 'https://domain-anda.com/'
   database.default.hostname = localhost
   database.default.database = nama_db_hosting
   database.default.username = user_db_hosting
   database.default.password = password_db_hosting
   ```
3. **Opsi A (Direkomendasikan)**: Arahkan *Document Root* domain/subdomain ke folder `public/`.
4. **Opsi B (Shared Hosting langsung di `public_html`)**: Upload seluruh isi folder proyek ke `public_html/`. File `.htaccess` di root proyek secara otomatis memblokir akses langsung ke folder sensitif (`app/`, `writable/`, `vendor/`, `database/`, `.env`) dan meneruskan aset statis ke `public/`.
