# 📝 DSAP - Digital Assessment & Rekomendasi Program Studi

**DSAP (Digital Assessment)** adalah aplikasi *web-based* yang dirancang untuk mengukur tingkat kompetensi calon mahasiswa/siswa dan memberikan rekomendasi program studi yang paling sesuai (seperti Sistem Informasi, Teknik Informatika, Bisnis Digital, dan Rekayasa Perangkat Lunak) berdasarkan hasil tes kompetensi mereka.

---

## ✨ Fitur Utama

### 👑 Panel Admin (Manajemen Data)
- **Manajemen Assessment:** Mengelola sesi asesmen aktif dan durasi waktu pengerjaan.
- **Manajemen Kompetensi:** Mengelola kategori penilaian seperti Literasi Digital, Logika & Kognitif, Computational Thinking, dan Design & Problem Solving.
- **Manajemen Program Studi:** Mengelola daftar program studi beserta bobot persentase nilai yang dibutuhkan untuk setiap kompetensi.
- **Pemantauan Data:** Memantau hasil dan progres peserta asesmen.

### 👥 Portal Peserta / Siswa
- **Registrasi Mandiri:** Peserta ujian membuat akun mereka sendiri sebelum dapat memulai ujian (tidak ada akun siswa default).
- **Pelaksanaan Asesmen:** Mengerjakan soal asesmen kompetensi digital dengan durasi waktu yang telah ditentukan (standar 60 menit).
- **Hasil & Rekomendasi:** Sistem menghitung skor jawaban dan memberikan rekomendasi Program Studi terbaik berdasarkan kecocokan bobot kompetensi.

---

## 🛠️ Tech Stack

| Kategori | Teknologi |
|---|---|
| Backend Framework | Laravel |
| Database | MySQL / MariaDB |
| Frontend Styling | CSS / Tailwind |
| Templating | Laravel Blade |
| Asset Bundler | Vite / NPM |

---

## 🚀 Panduan Instalasi

### Prasyarat
Pastikan komputer kamu sudah menginstal:
- **PHP**
- **Composer**
- **Node.js & NPM**
- **MySQL** (XAMPP / WAMP / Laragon)

---

### Langkah 1 — Clone Repositori

```bash
git clone https://github.com/USERNAME/Digital-Assestment.git
cd Digital-Assestment
```

### Langkah 2 — Instalasi Dependensi

```bash
composer install
npm install
```

### Langkah 3 — Konfigurasi Environment

**Linux / macOS:**
```bash
cp .env.example .env
```

**Windows (Command Prompt):**
```cmd
copy .env.example .env
```

Generate application key:
```bash
php artisan key:generate
```

Buka file `.env` yang baru dibuat, lalu sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_assessment
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan:** Pastikan database kosong dengan nama `digital_assessment` sudah dibuat di MySQL sebelum melanjutkan.

### Langkah 4 — Migrasi & Seeding Database

Jalankan perintah ini untuk membuat struktur tabel dan mengisi data awal (Kompetensi, Program Studi, Bobot, dan Akun Admin):

```bash
php artisan migrate:fresh --seed
```

### Langkah 5 — Hubungkan Storage (Wajib)

Jalankan perintah ini untuk membuat *symlink*. Langkah ini **sangat penting** agar gambar atau file yang diunggah dapat ditampilkan dengan benar di browser:

```bash
php artisan storage:link
```

### Langkah 6 — Jalankan Server

Buka **dua terminal terpisah** dan jalankan masing-masing perintah berikut:

**Terminal 1 — Backend:**
```bash
php artisan serve
```

**Terminal 2 — Frontend:**
```bash
npm run dev
```

Aplikasi dapat diakses di browser pada: **http://localhost:8000**

---

## 🔑 Akun Default

Sistem ini hanya menyertakan akun Administrator dari proses *seeding*. Akun peserta (siswa) dibuat melalui proses registrasi mandiri di halaman awal.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@dsap.test` | `password` |
