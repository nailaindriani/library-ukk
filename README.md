# Sistem Perpustakaan Digital

Selamat datang di repositori web aplikasi Sistem Perpustakaan Digital. Panduan ini dirancang untuk memandu Anda langkah demi langkah dalam melakukan proses *setup* (persiapan) dan instalasi proyek secara komprehensif dari awal hingga aplikasi siap dijalankan di *server* / komputer *client*.

Penting untuk mengikuti langkah-langkah di bawah ini secara teliti untuk menghindari kendala fitur yang tidak berjalan (contoh: *error* cetak PDF) akibat adanya pustaka/dependensi pihak ketiga yang tidak ikut ter-install.

---

## 💻 Prasyarat / Kebutuhan Server (Requirements)

Sebelum melakukan instalasi, komputer/server Anda (atau Laragon/XAMPP/MAMP) harus memenuhi persyaratan minimum berikut untuk platform Laravel 11.x/10.x ke atas:

- **PHP** >= 8.2 atau 8.3
- **Composer** (untuk mendownload *package* pihak ketiga seperti dompdf)
- **Node.js** dan **NPM** (untuk mengkompilasi file Tailwind CSS/JS)
- **Database** (MySQL, MariaDB, PostgreSQL, atau SQLite)
- Ekstensi PHP pendukung (sudah bawaan standar di XAMPP/Laragon):
  - Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, XML, GD/Imagick.

---

## ⚙️ Langkah-langkah Instalasi

### 1. Kloning Repositori & Masuk Folder
Jika menggunakan git, ketikkan perintah berikut (atau ekstrak file .zip proyek Anda jika mendownload secara manual lalu buka terminal/command prompt di dalam folder tersebut):

```bash
git clone <url-repositori-anda> perpus-digital
cd perpus-digital
```

### 2. Download Dependensi Backend (Penting!)
Ini langkah paling krusial agar semua pustaka pihak ketiga (seperti `barryvdh/laravel-dompdf` untuk cetak PDF) terinstal. Di terminal, jalankan:

```bash
composer install
```
*(Tunggu hingga proses download selesai. Pastikan terhubung internet.)*

### 3. Setup File Konfigurasi Lignkungan (.env)
Salin (copy) file konfigurasi contoh (bawaan Laravel) menjadi file konfigurasi utama Anda:

```bash
cp .env.example .env     # (Untuk Mac/Linux)
copy .env.example .env   # (Untuk Windows/Command Prompt)
```

### 4. Konfigurasi Database di file `.env`
Buka file `.env` yang baru saja Anda buat memakai Editor Teks (VS Code, Notepad, dll). Sesuaikan bagian blok kredensial *database* Anda. Contoh (untuk Laragon/XAMPP lokal):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpus-1      <-- Ubah nama databasenya sesuai yang Anda buat di phpMyAdmin/Laragon
DB_USERNAME=root          <-- Username DB (default XAMPP/Laragon: root)
DB_PASSWORD=              <-- Password DB (biarkan kosong jika tidak ada password)
```
*(Lalu buat dulu nama database kosong yang sesuai (contoh: `perpus-1`) di aplikasi phpMyAdmin/HeidiSQL/Beekeeper Anda).*

### 5. Generate Application Key
Jalankan perintah ini di terminal untuk membuat kunci pengaman enkripsi bawaan ke file `.env` Anda:

```bash
php artisan key:generate
```

### 6. Migrasikan & Isi Data Awal Database (Seed)
Aplikasi ini sudah membekali rancangan *table* database dan akun *dummy* awal (seperti akun *admin* bawaan). Jalankan perintah berikut untuk mengisi database:

```bash
php artisan migrate --seed
```
*(Perintah ini akan membuat semua struktur tabel yang dibutuhkan sekaligus akun pengguna dan rol/hak akses default).*

### 7. Hubungkan Penyimpanan Berkas Lokal (Storage Link)
Aplikasi ini menggunakan penyimpanan *file upload* lokal (misalnya untuk mengunggah dan menampilkan Cover Buku/Foto). Agar *cover* foto tersebut dapat diakses oleh browser, maka Anda **wajib** menjalankan *shortcut*/symlink berikut:

```bash
php artisan storage:link
```

### 8. Download & Kompilasi Dependensi Frontend CSS (Tailwind)
Aplikasi ini menggunakan dependensi tampilan antar-muka NPM untuk Vite Build. Jalankan perintah instalasi berikut:

```bash
npm install
```

Setelah `npm install` beres (100% komplit), silakan Anda langsung men-*compile* semua *view/aset* itu untuk menjadi *production files* menggunakan perintah:

```bash
npm run build
```

---

## 🚀 Menjalankan Aplikasi

Jika Anda **tidak menggunakan host lokal otomatis** (seperti otomatisnya fitur Virtual Host dari Laragon `.test`), Anda bisa menjalankan *server* tes lokal bawaan Laravel via terminal dengan perintah di bawah ini (jika Anda pakai *Laragon / Virtual Host* `perpus-1.test`, Anda gak perlu repot-repot run ini, cukup buka langsung link `.test` nya di browsermu asal webserver Apache/Nginx nya ON):

```bash
php artisan serve
```
Lalu silakan akses di browser klien: `http://localhost:8000` atau `http://127.0.0.1:8000`.

---

## 🔑 Akun Uji Coba (Bawaan Setelah Seed)
Jika Anda menggunakan fitur instalasi poin Nomor 6 (`--seed`), Anda siap mencoba _login_ menggunakan pengguna berikut (Mohon cek file DatabaseSeeder/RoleSeeder Anda masing-masing bila *password/email* aslinya berbeda):

1. **Akun Admin:**
   - Email: *admin@example.com (contoh)*
   - Password: *password (biasanya)*

2. **Akun Petugas:**
   - Email: *petugas@example.com*
   - Password: *password*

3. **Akun Pengguna (Member Biasa):**
   - Email: *user@example.com*
   - Password: *password*

---

### 🎉 Selesai!

Terkait perbaikan *error 500 PDF* (Class "Barryvdh\DomPDF\Facade\Pdf" not found) sebelumnya, selama Anda mengingat/memastikan pihak *client* melakukan prosedur **langkah nomor 2 (`composer install`)** dengan sukses secara *online* di dalam mesin/komputer mereka, maka file plugin/tambahan yang tersimpan di dalam folder `/vendor` tersebut bisa dipastikan sudah terisi penuh lengkap.

Selamat bekerja!
