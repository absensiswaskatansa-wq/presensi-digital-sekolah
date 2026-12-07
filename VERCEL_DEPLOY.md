# Panduan Deploy Publik ke Vercel (Gratis + PHP 8 + Cloud MySQL)

Aplikasi ini sudah dikonfigurasi agar berjalan mulus di **Vercel Serverless** menggunakan runtime **`vercel-php@0.7.4`** (1 Serverless Function front-controller `api/index.php` agar aman dari batas 12 fungsi pada paket Hobby), lengkap dengan **Session MySQL (`php_sessions`)** dan **Penyimpanan Media MySQL (`media_assets`)** sehingga upload foto/logo/audio tetap berfungsi di lingkungan *read-only* Vercel.

---

## Langkah 1: Siapkan Database MySQL Cloud (Gratis)
Karena Vercel tidak menyediakan server MySQL lokal, buat database MySQL Cloud terlebih dahulu (pilih salah satu):
1. **TiDB Cloud Serverless** (https://tidbcloud.com/ — gratis 5 GB, kompatibel MySQL 8, cocok untuk Indonesia/Singapore region)
2. **Aiven for MySQL** (https://aiven.io/ — tersedia free tier)
3. **Railway / Filess.io**

Setelah database dibuat:
* Impor file **`database.sql`** ke database cloud tersebut:
  * **Jika memakai TiDB Cloud SQL Editor:** Jalankan dulu query `CREATE DATABASE ...` (atau buat schema `presensi_digital_sekolah`), pastikan dropdown schema di kanan atas sudah memilih `presensi_digital_sekolah`, lalu tekan **`Ctrl + A`** untuk memblok semua baris sebelum klik **Run**.
* Catat detail koneksi: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

---

## Langkah 2: Upload Proyek ke GitHub
1. Buat repository baru di GitHub (misal `presensi-digital-sekolah`).
2. Push seluruh isi folder `presensi-digital-sekolah` ke repository GitHub tersebut.

---

## Langkah 3: Deploy di Vercel
1. Login ke **https://vercel.com** dan klik **Add New... -> Project**.
2. Pilih repository GitHub `presensi-digital-sekolah`, klik **Import**.
3. Pada bagian **Environment Variables**, tambahkan variabel berikut:
   * `DB_HOST` = *(host MySQL cloud Anda)*
   * `DB_PORT` = *(port, misal `4000` untuk TiDB Cloud atau `3306`)*
   * `DB_NAME` = `presensi_digital_sekolah`
   * `DB_USER` = *(username database Anda)*
   * `DB_PASS` = *(password database Anda)*
   * `DB_SSL` = `1` *(wajib untuk TiDB Cloud / Aiven)*
   * `USE_DB_SESSIONS` = `1`
   * `USE_DB_MEDIA` = `1`
4. Klik **Deploy**.
5. Setelah selesai, aplikasi langsung dapat diakses secara publik di URL `https://<nama-proyek>.vercel.app`!

---

## Catatan Penting
* **Localhost (XAMPP)** tetap berfungsi normal tanpa mengubah apa pun; file `.htaccess` otomatis mengarahkan `/api/*.php` ke `/endpoints/*.php`.
* **Keamanan Akun Demo:** Segera ubah password default akun `admin`, `operator`, `kantin`, dan `bendahara` setelah aplikasi online publik.

