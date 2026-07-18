# Software Requirements Specification (SRS)

## Sistem Asesmen Kompetensi Digital — DSAP / UTP Funssestment

| | |
|---|---|
| **Versi Dokumen** | 1.0 |
| **Tanggal** | 18 Juli 2026 |
| **Status** | Sesuai implementasi branch `williams` |
| **Platform** | Aplikasi web (Laravel 13, PHP 8.3, MySQL 8, Tailwind CSS 4) |

---

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen ini menjelaskan spesifikasi kebutuhan perangkat lunak untuk **Sistem Asesmen Kompetensi Digital (DSAP/UTP Funssestment)** — platform web yang membantu siswa SMA/SMK menemukan program studi yang sesuai melalui asesmen kompetensi digital, sekaligus menjadi kanal penjaringan calon mahasiswa (leads) bagi tim admisi UTP.

Dokumen ditujukan bagi tim pengembang, dosen pembimbing, dan penguji sebagai acuan fungsionalitas yang telah dan akan dibangun.

### 1.2 Ruang Lingkup

Sistem mencakup tiga area:

1. **Publik** — landing page dan registrasi/login siswa.
2. **Siswa** — pengerjaan asesmen berbatas waktu, hasil rekomendasi jurusan, dan sertifikat.
3. **Admin** — pengelolaan master data (wilayah, sekolah), bank soal, data siswa/leads, pengaturan tes, dan dashboard analitik.

Di luar lingkup versi ini: notifikasi email, ekspor laporan Excel/PDF untuk admin, kuesioner minat terpisah (interest saat ini diambil dari deklarasi minat di registrasi), dan aplikasi mobile.

### 1.3 Definisi & Istilah

| Istilah | Arti |
|---|---|
| **Asesmen** | Satu paket tes berisi kumpulan soal dengan durasi tertentu (saat ini satu asesmen aktif) |
| **Kompetensi** | Dimensi kemampuan yang diukur: **LD** (Literasi Digital), **LK** (Logika & Kognitif), **CT** (Computational Thinking), **DPS** (Design & Problem Solving) |
| **Program Studi** | Jurusan yang direkomendasikan: SI, TI, BD, RPL (dapat ditambah) |
| **Sesi (StudentSession)** | Satu kali percobaan pengerjaan asesmen oleh seorang siswa |
| **Percobaan (attempt)** | Sesi yang telah selesai (`submitted`/`expired`); dihitung terhadap batas percobaan |
| **Tambahan Percobaan** | Kuota ekstra per sekolah di atas batas global, untuk event kunjungan sekolah |
| **Snapshot** | Salinan bobot & kompetensi jawaban yang disimpan saat siswa menjawab, agar skor tidak berubah bila admin mengedit soal kemudian |
| **Leads** | Siswa terdaftar yang belum di-follow-up tim admisi |

---

## 2. Deskripsi Umum

### 2.1 Perspektif Produk

Aplikasi web monolitik Laravel dengan render sisi server (Blade + Tailwind CSS), interaksi dinamis memakai JavaScript vanilla (autocomplete, autosave AJAX, timer), dan Chart.js untuk visualisasi. Data tersimpan di MySQL. Berjalan di lingkungan LAMP/Laragon.

### 2.2 Karakteristik Pengguna

| Peran | Deskripsi | Hak Akses |
|---|---|---|
| **Pengunjung** | Calon siswa yang belum punya akun | Landing, registrasi, login |
| **Siswa** (`role: student`) | Siswa SMA/SMK terdaftar | Dashboard siswa, mengerjakan asesmen, melihat hasil & sertifikat |
| **Admin** (`role: admin`) | Tim admisi/panitia UTP | Seluruh panel admin |

### 2.3 Batasan

- Satu asesmen aktif pada satu waktu (single-assessment mode).
- Setiap soal memiliki maksimal 4 pilihan jawaban (A–D); soal dengan <2 pilihan tidak ditampilkan ke siswa dan tidak dinilai.
- Registrasi siswa mewajibkan memilih sekolah dari master data (tidak bisa mengetik bebas).
- Interest score diturunkan dari pilihan minat saat registrasi (SI/TI/Belum Tahu), bukan dari instrumen tes minat.

### 2.4 Asumsi & Ketergantungan

- Master data wilayah & sekolah diimpor admin dari file Excel sebelum registrasi dibuka.
- Browser modern dengan JavaScript aktif.
- CDN eksternal tersedia untuk Tom Select dan Chart.js (halaman terkait).

---

## 3. Kebutuhan Fungsional

Penomoran: `F-<modul>-<nomor>`. Semua butir berstatus **terimplementasi** kecuali diberi tanda.

### 3.1 Autentikasi & Registrasi (AUTH)

| ID | Kebutuhan |
|---|---|
| F-AUTH-01 | Pengunjung dapat mendaftar dengan: nama, asal sekolah (autocomplete dari master, wajib valid), kelas (10/11/12), jurusan (pilihan berkelompok SMA/SMK + isian bebas "Lainnya"), email unik, No. WhatsApp, minat jurusan (SI/TI/Belum Tahu), dan password (min. 8 karakter, konfirmasi). Semua field wajib. |
| F-AUTH-02 | Saat registrasi, sistem menautkan siswa ke `school_id`; kota siswa diturunkan otomatis dari kab/kota sekolah. |
| F-AUTH-03 | Pengguna dapat login dengan email & password; diarahkan ke dashboard sesuai peran. |
| F-AUTH-04 | Registrasi/login dibatasi rate limiter per fitur untuk mencegah brute force. |
| F-AUTH-05 | Rute admin dilindungi middleware `role:admin`; rute siswa `role:student`. |

### 3.2 Master Wilayah (REG)

| ID | Kebutuhan |
|---|---|
| F-REG-01 | Admin dapat melihat rekap jumlah provinsi, kab/kota, kecamatan dan mengimpor master wilayah dari Excel (kolom: Propinsi, Kabupaten/Kota, Kecamatan; baca berdasarkan posisi kolom; baris header/kosong dilewati otomatis). |
| F-REG-02 | Admin dapat menambah, mengubah (inline edit), dan menghapus provinsi/kab-kota/kecamatan, dengan pencarian, filter berjenjang, dan paginasi. |
| F-REG-03 | Penghapusan wilayah **ditolak** bila ada siswa terdaftar pada sekolah dalam cakupan wilayah tersebut; pesan error menampilkan jumlah siswa. Bila lolos, penghapusan menghapus turunannya (cascade) setelah konfirmasi. |

### 3.3 Master Sekolah (SCH)

| ID | Kebutuhan |
|---|---|
| F-SCH-01 | Admin dapat mengelola sekolah (CRUD) dengan pencarian dan paginasi; form memakai dropdown searchable berjenjang Provinsi → Kab/Kota → Kecamatan. |
| F-SCH-02 | Admin dapat mengunduh template Excel dan melakukan bulk import sekolah (kolom: Propinsi, Kabupaten/Kota, Kecamatan, Nama Sekolah, Alamat). Import membuat wilayah yang belum ada secara otomatis, melewati duplikat, memakai batch insert + cache (teruji ±27.000 baris), dan melaporkan ringkasan beserta baris bermasalah (nomor baris akurat). |
| F-SCH-03 | Penghapusan sekolah **ditolak** bila ada siswa terdaftar di sekolah tersebut. |
| F-SCH-04 | Admin dapat memberi **Tambahan Percobaan** per sekolah (0–50) dengan masa berlaku opsional (berakhir otomatis di akhir tanggal); dikelola dari halaman Edit Sekolah. |
| F-SCH-05 | Setiap perubahan tambahan percobaan tercatat dalam **riwayat** (waktu, jumlah, masa berlaku, admin pelaku) yang ditampilkan sebagai timeline. |
| F-SCH-06 | Daftar sekolah menampilkan badge status tambahan percobaan yang sedang aktif. |
| F-SCH-07 | Endpoint publik pencarian sekolah (`/api/schools/search`) untuk autocomplete registrasi, ber-rate-limit dan ber-cache. |

### 3.4 Bank Soal (QB)

| ID | Kebutuhan |
|---|---|
| F-QB-01 | Admin dapat mengelola kompetensi (kode & nama; default LD, LK, CT, DPS). |
| F-QB-02 | Admin dapat mengelola soal: teks pertanyaan dan/atau media (gambar/video ≤5 menit), status aktif/nonaktif, serta urutan (reorder). |
| F-QB-03 | Setiap soal memiliki hingga 4 pilihan jawaban (A–D); **setiap pilihan dapat memetakan lebih dari satu kompetensi**, masing-masing dengan bobot. |
| F-QB-04 | Admin dapat mengimpor soal dari Excel sesuai template yang dapat diunduh; soal impor masuk ke asesmen default secara otomatis. |
| F-QB-05 | Daftar soal menandai kelengkapan pilihan (N/4) dan memberi peringatan bahwa soal <2 pilihan tidak ditampilkan ke siswa. |
| F-QB-06 | Soal tidak dapat dihapus bila sudah pernah dijawab siswa; pilihan jawaban tidak dapat dihapus bila sudah pernah dipilih siswa. |

### 3.5 Pengaturan Tes (SET)

| ID | Kebutuhan |
|---|---|
| F-SET-01 | Admin dapat mengubah pengaturan master asesmen: judul, durasi (5–480 menit), **batas percobaan global** (1–100, default 2), dan status aktif. |
| F-SET-02 | Perubahan batas percobaan berlaku seketika untuk **semua siswa** tanpa mengubah data per siswa. |

### 3.6 Asesmen Siswa (TEST)

| ID | Kebutuhan |
|---|---|
| F-TEST-01 | Siswa dapat memulai asesmen bila asesmen aktif dan kuotanya belum habis. **Batas efektif = batas global + tambahan percobaan sekolah yang sedang berlaku.** |
| F-TEST-02 | Dashboard siswa menampilkan sisa kesempatan; tombol mulai dinonaktifkan saat kuota habis dengan pesan yang jelas. |
| F-TEST-03 | Memulai tes membuat sesi baru **tanpa menghapus riwayat sesi sebelumnya**; klik ganda tidak menghasilkan sesi ganda (transaksi + lock). |
| F-TEST-04 | Halaman ujian menampilkan seluruh soal aktif (≥2 pilihan) beserta media, dengan timer sisa waktu yang dihitung sisi server dari `started_at`. |
| F-TEST-05 | Jawaban tersimpan otomatis via AJAX saat dipilih; sistem menyimpan snapshot kompetensi & bobot pilihan pada saat itu. |
| F-TEST-06 | Batas waktu ditegakkan di server pada **setiap aksi** (buka quiz, simpan jawaban, submit) — jawaban setelah waktu habis ditolak dan sesi ditutup otomatis (`expired`); submit terlambat dicatat `expired` namun tetap dinilai. |
| F-TEST-07 | Siswa dapat submit manual; refresh halaman melanjutkan sesi dengan sisa waktu yang benar. |

### 3.7 Penilaian & Rekomendasi (SCORE)

| ID | Kebutuhan |
|---|---|
| F-SCORE-01 | Skor per kompetensi = (Σ bobot snapshot jawaban terpilih ÷ Σ bobot maksimum yang mungkin) × 100, dibulatkan 2 desimal. |
| F-SCORE-02 | Skor kompetensi per program studi = Σ (skor kompetensi × bobot program) sesuai tabel `program_weights` (mis. SI: LD 0,35; LK 0,20; CT 0,20; DPS 0,25). |
| F-SCORE-03 | **Skor akhir per program = (skor kompetensi × 0,70) + (interest score × 0,30)**; interest score: 100 bila minat siswa = kode program, 50 bila "Belum Tahu", selain itu 0. |
| F-SCORE-04 | Label klasifikasi: ≥85 sangat direkomendasikan; ≥70 direkomendasikan; ≥55 cukup sesuai; <55 perlu eksplorasi. |
| F-SCORE-05 | Rekomendasi diperingkat menurun berdasarkan skor akhir (seri dipecah dengan skor kompetensi) dan disimpan per sesi. |
| F-SCORE-06 | Seluruh perhitungan dan penyimpanan hasil berjalan dalam satu transaksi database. |

### 3.8 Hasil & Sertifikat (RESULT)

| ID | Kebutuhan |
|---|---|
| F-RESULT-01 | Setelah selesai, siswa melihat hasil: level per kompetensi (DASAR/BERKEMBANG/MAHIR), radar profil kemampuan, dan rekomendasi jurusan (ditampilkan SI & TI) tanpa menonjolkan angka mentah. |
| F-RESULT-02 | Siswa dapat mengunduh sertifikat PDF (A4 landscape) berisi identitas dan hasil. |
| F-RESULT-03 | Bila siswa mengulang tes, hasil yang ditampilkan adalah sesi terakhir; sesi terdahulu tetap tersimpan di basis data. |

### 3.9 Panel Admin — Data Siswa & Dashboard (ADM)

| ID | Kebutuhan |
|---|---|
| F-ADM-01 | Admin dapat melihat daftar siswa terdaftar beserta kontak (email, tautan WhatsApp), sekolah, minat, dan status follow-up. |
| F-ADM-02 | Dashboard admin menampilkan: KPI (total siswa, asesmen selesai, sedang mengerjakan, sekolah, soal aktif), leads belum follow-up (dengan CTA), distribusi rekomendasi jurusan (doughnut), rata-rata skor kompetensi (radar), tren penyelesaian 14 hari (line), dan pendaftar terbaru. Grafik tanpa data menampilkan empty-state informatif. |

---

## 4. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan |
|---|---|---|
| NF-01 | Keamanan | Middleware SecurityHeaders global (X-Frame-Options, X-Content-Type-Options, X-XSS-Protection, Referrer-Policy, Permissions-Policy). |
| NF-02 | Keamanan | Rate limiter terpisah per fitur: login, register, save-answer (180/menit), submit, pencarian sekolah — bucket terisolasi agar tidak saling mengganggu. |
| NF-03 | Keamanan | Validasi sisi server untuk seluruh input (FormRequest/validate), pemeriksaan kepemilikan sesi, dan proteksi CSRF bawaan Laravel. |
| NF-04 | Keamanan | Password di-hash (bcrypt); kolom sensitif disembunyikan dari serialisasi. |
| NF-05 | Integritas Data | Penghapusan data induk yang sudah "bertransaksi" ditolak (soal terjawab, opsi terpilih, sekolah/wilayah dengan siswa). Skor memakai snapshot agar hasil historis tak berubah. |
| NF-06 | Kinerja | Bulk import memakai chunk reading (1.000 baris), cache referensi di memori, dan batch insert — impor ±27.000 baris berjalan dalam hitungan detik. |
| NF-07 | Kinerja | Pencarian sekolah dibatasi 30 hasil + cache 5 menit; kolom yang sering dicari terindeks. |
| NF-08 | Usabilitas | Antarmuka berbahasa Indonesia, responsif (tabel → kartu di layar kecil), konsistensi tombol (aksi utama solid, sekunder outline, lebar seragam), dan pesan kesalahan yang menjelaskan penyebab. |
| NF-09 | Kompatibilitas | Browser modern (Chrome/Edge/Firefox/Safari terbaru); safe-area iOS diperhitungkan pada halaman ujian. |
| NF-10 | Auditabilitas | Perubahan tambahan percobaan sekolah tercatat (siapa, kapan, nilai, masa berlaku); kegagalan pemrosesan hasil tes dicatat ke log aplikasi. |

---

## 5. Model Data (Ringkas)

```
provinces 1─n regencies 1─n districts 1─n schools 1─n users(role=student)
schools 1─n school_attempt_bonuses (riwayat tambahan percobaan, admin_id → users)

assestments 1─n questions 1─n answer_options n─n competencies (pivot: weight)
assestments 1─n student_sessions n─1 users
student_sessions 1─n student_answers n─n competencies (pivot: weight_snapshot)
student_sessions 1─n session_recommendations n─1 study_programs
study_programs n─n competencies (pivot program_weights: weight)
```

Kolom kunci aturan bisnis:

- `assestments.max_attempts` — batas percobaan global (default 2).
- `schools.extra_attempts`, `schools.extra_attempts_until` — tambahan percobaan sekolah & masa berlakunya.
- `student_sessions.status` — `pending | in_progress | submitted | expired`; skor per kompetensi & skor akhir tersimpan denormalisasi.
- `users.school_id` — FK ke sekolah (`null` bila sekolah dihapus); `users.is_followed_up` — status leads.

---

## 6. Aturan Bisnis Utama

1. **Kuota percobaan**: siswa boleh memulai tes bila `jumlah sesi selesai < (max_attempts global + tambahan sekolah aktif)`. Tambahan kedaluwarsa otomatis dihitung 0.
2. **Riwayat tidak pernah dihapus** oleh alur normal: mengulang tes membuat sesi baru; mencabut tambahan tidak menghapus hasil yang sudah ada.
3. **Deadline sisi server**: waktu habis → sesi `expired` dan jawaban baru ditolak, di mana pun siswa berada.
4. **Skor bersifat final** terhadap perubahan soal (snapshot) dan dihitung ulang penuh hanya saat submit.
5. **Satu sumber kebenaran** untuk keadaan tambahan percobaan (kolom di `schools`) + log terpisah untuk audit.

---

## 7. Kebutuhan Mendatang (Backlog — belum diimplementasi)

| Prioritas | Item |
|---|---|
| Tinggi | Instrumen tes minat terpisah (menggantikan interest dari deklarasi registrasi) |
| Tinggi | Halaman riwayat asesmen untuk siswa (memanfaatkan sesi yang sudah tersimpan) |
| Sedang | Ekspor hasil per sekolah (Excel/PDF) untuk guru BK / laporan admisi |
| Sedang | Notifikasi email (registrasi, hasil tes) |
| Sedang | Threshold label klasifikasi yang dapat dikonfigurasi admin |
| Rendah | Indikator "sekolah dengan tambahan aktif" di dashboard admin |
| Rendah | Kalibrasi bobot program studi berbasis data alumni / pakar kurikulum |
