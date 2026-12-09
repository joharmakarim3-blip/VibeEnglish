# VIBEENGLISH — USER MANUAL

**VibeEnglish: Panduan Lengkap Penggunaan Aplikasi Ekstrakurikuler Bahasa Inggris**

- **Proyek:** VibeEnglish (Laravel Web Application)
- **Role Pengguna:** Admin (Pembina) & Siswa (Anggota)

---

## KATA PENGANTAR

Puji syukur kami panjatkan ke hadirat Tuhan Yang Maha Esa atas terselesaikannya pengembangan aplikasi web **VibeEnglish** beserta Buku Panduan Pengguna (*User Manual*) ini. Dokumen ini disusun sebagai acuan resmi bagi seluruh pengguna dalam mengoperasikan setiap fitur yang tersedia pada sistem manajemen kegiatan ekstrakurikuler Bahasa Inggris VibeEnglish.

Aplikasi VibeEnglish dirancang untuk mempermudah koordinasi antara Pembina (Admin) dan Siswa (Anggota) dalam satu platform terpadu. Fitur utama aplikasi mencakup pengelolaan jadwal pertemuan, pencatatan absensi kehadiran, distribusi dan pengajuan materi belajar, pengumpulan serta penilaian tugas, publikasi pengumuman, hingga latihan kuis interaktif berbasis *Joyful Points* dan *Leaderboard*.

Melalui panduan ini, pengguna diharapkan dapat memahami alur kerja sistem secara menyeluruh mulai dari pendaftaran akun, proses login, pengelolaan data oleh Pembina, hingga aktivitas belajar oleh Siswa. Semoga aplikasi VibeEnglish dapat mendukung terciptanya pengalaman belajar Bahasa Inggris yang lebih terstruktur, aktif, dan menyenangkan.

---

## Daftar Isi

| Bab / Bagian | Keterangan |
| :--- | :--- |
| KATA PENGANTAR | Pengantar umum penyusunan panduan pengguna VibeEnglish |
| Aplikasi VibeEnglish | Deskripsi sistem dan tujuan pengembangan aplikasi |
| User / Pengguna Aplikasi | Penjelasan peran Admin (Pembina) dan Siswa (Anggota) |
| Alur Program | Ringkasan alur kerja sistem dari masuk hingga keluar |
| Interface Aplikasi — 1. Halaman Beranda | Tampilan awal publik (Landing Page) |
| Interface Aplikasi — 2. Register Siswa | Pendaftaran akun anggota baru (+10 Joyful Points) |
| Interface Aplikasi — 3. Login Sistem | Masuk ke sistem sesuai role akun |
| Interface Aplikasi — 4. Logout Sistem | Keluar dari sesi aplikasi |
| Interface Aplikasi — 5. User Admin (Pembina) | Dashboard, Siswa, Jadwal & Absensi, Materi, Tugas, Pengumuman, Kuis |
| Interface Aplikasi — 6. User Siswa (Anggota) | Dashboard, Jadwal & Kehadiran, Materi Belajar, Tugas Saya, Kuis Latihan |

---

## Aplikasi VibeEnglish

**VibeEnglish** adalah aplikasi web berbasis Laravel yang dikembangkan untuk mendukung pengelolaan kegiatan klub atau ekstrakurikuler Bahasa Inggris secara digital. Seluruh aktivitas pembelajaran—mulai dari penjadwalan pertemuan, absensi kehadiran siswa, berbagi materi belajar (catatan, tautan video/artikel, maupun file dokumen), pengumpulan tugas, pengumuman resmi, hingga kuis latihan—terintegrasi dalam satu sistem.

Untuk meningkatkan motivasi belajar anggota, VibeEnglish menerapkan sistem gamifikasi bernama **Joyful Points**. Siswa memperoleh tambahan poin secara otomatis ketika mendaftar (`+10 pts`), hadir dalam pertemuan (`+10 pts`), materi kirimannya disetujui Pembina (`+15 pts`), tugasnya dinilai oleh Pembina (`+20 pts`), serta ketika menjawab soal pada Kuis Latihan dengan benar.

---

## User / Pengguna Aplikasi

Aplikasi VibeEnglish membagi hak akses pengguna ke dalam dua peran (*role*) utama sebagai berikut:

1. **User Admin (Pembina):** Bertanggung jawab mengelola daftar siswa aktif, membuat dan menghapus jadwal pertemuan, mengisi absensi kehadiran siswa, mempublikasikan atau menyetujui materi belajar, membuat tugas serta memberikan nilai dan *feedback*, mempublikasikan pengumuman, dan mengelola bank soal kuis latihan.
2. **User Siswa (Anggota):** Dapat mendaftarkan akun secara mandiri, melihat ringkasan poin dan tingkat kehadiran pada Dashboard Siswa, memantau jadwal pertemuan dan status absensi, membaca maupun mengirim usulan materi belajar, mengumpulkan jawaban tugas, serta mengerjakan kuis latihan untuk mengumpulkan *Joyful Points*.

---

## Alur Program

| Tahap | Aktor | Aktivitas pada Sistem |
| :--- | :--- | :--- |
| 1. Akses Awal | Pengunjung | Membuka halaman Beranda (`/`) untuk melihat jadwal terdekat & pengumuman. |
| 2. Autentikasi | Siswa / Admin | Mendaftar akun baru (`/register`) sebagai Siswa (`+10 pts`) atau masuk (`/login`). |
| 3. Pengelolaan | Admin (Pembina) | Mengelola Siswa, Jadwal & Absensi, Materi, Tugas & Nilai, Pengumuman, dan Kuis. |
| 4. Aktivitas Belajar | Siswa (Anggota) | Melihat Jadwal & Kehadiran, akses/kirim Materi, kumpul Tugas, dan kerjakan Kuis. |
| 5. Selesai | Admin & Siswa | Menekan tombol **Keluar** di sidebar untuk mengakhiri sesi aplikasi. |

---

## Interface Aplikasi

Disarankan menggunakan peramban modern seperti Google Chrome atau Mozilla Firefox untuk membuka aplikasi VibeEnglish (pada lingkungan pengembangan lokal diakses melalui URL `http://127.0.0.1:8000` atau `http://localhost:8000`).

### 1. Halaman Beranda (Landing Page)
Halaman Beranda merupakan tampilan awal publik ketika pengguna membuka aplikasi VibeEnglish sebelum login.
- Menampilkan banner utama bertuliskan **Belajar bahasa Inggris bersama, tanpa takut salah.** beserta tombol **Gabung sebagai anggota** dan **Masuk**.
- Menampilkan kartu **Jadwal terdekat** (maksimal 3 jadwal mendatang) dan kartu **Pengumuman** terbaru dari Pembina.
- Terdapat navigasi **Masuk** dan **Daftar** pada bagian header atas.

![Halaman Beranda VibeEnglish](screenshots/01_landing.png)

### 2. Register Siswa (Daftar Anggota)
Halaman Daftar Anggota digunakan oleh calon anggota baru (Siswa) untuk membuat akun secara mandiri melalui URL `/register`.
- Klik tombol **Daftar** atau **Gabung sebagai anggota** pada halaman beranda.
- Isi formulir yang tersedia: **Nama Lengkap**, **Kelas** (contoh: `XI-2`), **Email**, **Password** (minimal 6 karakter), dan **Konfirmasi Password**.
- Klik tombol **Daftar**. Akun otomatis dibuat dengan role Siswa, status aktif, dan langsung mendapatkan bonus awal **+10 Joyful Points** serta diarahkan ke Dashboard Siswa.

![Halaman Daftar Anggota](screenshots/02_register.png)

### 3. Login Sistem (Masuk)
Halaman Masuk digunakan oleh Admin (Pembina) maupun Siswa yang sudah memiliki akun untuk masuk ke dalam aplikasi melalui URL `/login`.
- Masukkan **Email** dan **Password** akun VibeEnglish Anda pada formulir yang tersedia.
- Klik tombol **Masuk**. Jika kredensial valid dan status akun aktif, sistem otomatis mengarahkan ke **Dashboard Admin** (untuk role `admin`) atau **Dashboard Siswa** (untuk role `student`).

![Halaman Masuk](screenshots/03_login.png)

### 4. Logout Sistem (Keluar)
Fitur Logout digunakan untuk keluar dari sesi akun secara aman setelah selesai menggunakan aplikasi.
- Arahkan kursor ke sidebar kiri (atau buka menu pada tampilan mobile), lalu klik tombol **Keluar** berwarna merah di bagian bawah profil pengguna.
- Sistem akan menghapus sesi autentikasi dan mengarahkan pengguna kembali ke halaman Beranda.

---

### 5. User Admin (Pembina)

Setelah login menggunakan akun Pembina (Admin), pengguna memiliki akses penuh ke 7 menu pada sidebar: **Dashboard**, **Siswa**, **Jadwal**, **Materi**, **Tugas**, **Pengumuman**, dan **Kuis**.

#### a. Dashboard Admin
- Bagian atas menampilkan 4 kartu statistik yang dapat diklik: **Total Siswa**, **Jadwal Mendatang**, **Materi Pending**, dan **Tugas Belum Dinilai**.
- Bagian bawah menampilkan daftar **Jadwal Terdekat** beserta tombol pintas **Absensi** serta daftar **Pengumuman Terbaru**.

![Dashboard Admin](screenshots/04_admin_dashboard.png)

#### b. Daftar Siswa
- Tabel menampilkan kolom **Nama**, **Kelas**, **Email**, **Poin**, **Status** (Aktif/Nonaktif), dan **Aksi**.
- Untuk menghapus akun siswa, klik tombol **Hapus** pada baris siswa terkait lalu konfirmasi pada dialog yang muncul.

![Daftar Siswa](screenshots/05_admin_students.png)

#### c. Jadwal Pertemuan & Absensi
- Pada formulir **Tambah Jadwal** di sisi kiri, isi **Judul Pertemuan**, **Topik**, **Tanggal**, jam **Mulai** & **Selesai**, **Lokasi** (default: `English Lab`), dan **Deskripsi (opsional)**, lalu klik **Simpan Jadwal**.
- Pada **Daftar Jadwal Pertemuan** di sisi kanan, klik tombol **Isi Absensi** untuk membuka halaman absensi pertemuan tersebut.

![Jadwal Pertemuan Admin](screenshots/06_admin_schedules.png)

#### c.1. Halaman Isi Absensi Pertemuan
- Pilih status kehadiran masing-masing siswa pada dropdown **Status Kehadiran**: **Hadir (+10 pts)**, **Izin**, **Sakit**, atau **Alpha**.
- Klik **Simpan Absensi**. Siswa yang baru pertama kali ditandai **Hadir** pada pertemuan tersebut otomatis mendapatkan **+10 Joyful Points**.

![Halaman Isi Absensi](screenshots/07_admin_attendance.png)

#### d. Kelola Materi
- Pada formulir **Tambah Materi**, isi **Judul Materi**, pilih **Pertemuan (opsional)**, dan pilih **Tipe** (Catatan / Teks, Tautan Video / Artikel, atau File PDF/Doc/PPT maksimal 5 MB), lalu klik **Publikasikan Materi**.
- Materi kiriman siswa yang berstatus **Menunggu Review** memiliki tombol **Setujui (+15 pts)**. Jika disetujui, status berubah menjadi **Disetujui** dan siswa pengirim memperoleh **+15 Joyful Points**.

![Kelola Materi Admin](screenshots/08_admin_materials.png)

#### e. Tugas & Penilaian
- Pada formulir **Buat Tugas**, isi **Judul Tugas**, **Pertemuan (opsional)**, **Instruksi**, **Deadline**, dan **Maksimal Nilai** (default: `100`), lalu klik **Buat Tugas**.
- Pada daftar **Pengumpulan Siswa**, Pembina dapat membaca jawaban teks, mengunduh lampiran (**Lihat Lampiran**), mengisi **Nilai (0-100)** dan **Feedback (opsional)**, lalu klik **Simpan Nilai**. Penilaian pertama kali otomatis memberi **+20 Joyful Points** ke siswa.

![Tugas dan Penilaian Admin](screenshots/09_admin_assignments.png)

#### f. Pengumuman
- Isi **Judul** dan **Isi Pengumuman** pada formulir **Buat Pengumuman**, lalu klik **Publikasikan**.
- Pengumuman yang sudah tidak relevan dapat dihapus menggunakan tombol **Hapus** pada daftar di sebelah kanan.

![Pengumuman Admin](screenshots/10_admin_announcements.png)

#### g. Kelola Kuis Latihan
- Pada formulir **Tambah Soal Kuis**, isi **Pertanyaan**, **Pilihan A** sampai **Pilihan D**, tentukan **Jawaban Benar**, serta jumlah **Poin** (`5–100`), lalu klik **Simpan Soal**.
- Daftar soal di sebelah kanan menampilkan kunci jawaban yang ditandai warna hijau dan tombol **Hapus** untuk menghapus soal.

![Kelola Kuis Admin](screenshots/11_admin_games.png)

---

### 6. User Siswa (Anggota)

Setelah login atau berhasil mendaftar sebagai Siswa, pengguna dapat mengakses 5 menu utama pada sidebar: **Dashboard**, **Jadwal**, **Materi**, **Tugas**, dan **Kuis**.

#### a. Dashboard Siswa
- Bagian atas menampilkan tombol pintas **+ Kirim Materi** serta 3 kartu ringkasan: **Joyful Points**, persentase **Kehadiran**, dan **Kelas**.
- Bagian utama menampilkan **Jadwal Terdekat**, papan **Pengumuman**, serta panel **Top 5 Poin** (*Leaderboard*) di sisi kanan.

![Dashboard Siswa](screenshots/12_student_dashboard.png)

#### b. Jadwal & Kehadiran
- Setiap kartu pertemuan menampilkan judul, topik, tanggal, jam, lokasi, dan badge status kehadiran (**Hadir**, **Izin**, **Sakit**, **Alpha**, atau **Belum Diabsen**).

![Jadwal dan Kehadiran Siswa](screenshots/13_student_schedules.png)

#### c. Materi Belajar & Kirim Materi
- Pada formulir **Kirim Materi** di sisi kiri, isi judul, pilih pertemuan (opsional), pilih tipe materi (Catatan/Tautan/File), isi deskripsi, lalu klik **Kirim ke Pembina**.
- Materi yang dikirim muncul di bagian **Kiriman Saya** dengan status **Menunggu Review Pembina** atau **Disetujui** (`+15 pts`). Materi publik yang sudah disetujui tampil pada bagian **Materi Belajar**.

![Materi Belajar Siswa](screenshots/14_student_materials.png)

#### d. Tugas Saya
- Setiap kartu tugas menampilkan judul, deadline, instruksi, dan badge status (**Belum Dikumpulkan**, **Sudah Dikumpulkan**, atau **Nilai: X / Y** beserta **Feedback Pembina** jika sudah dinilai).
- Untuk mengumpulkan atau memperbarui jawaban, isi kolom **Jawaban**, unggah file lampiran jika diperlukan, lalu klik **Kumpulkan Tugas** / **Perbarui Jawaban**.

![Tugas Saya Siswa](screenshots/15_student_assignments.png)

#### e. Kuis Latihan
- Pilih salah satu opsi jawaban (**A**, **B**, **C**, atau **D**) pada setiap soal yang tersedia, kemudian klik **Kirim Jawaban**.
- Sistem otomatis menghitung jumlah jawaban benar, menambahkan **Joyful Points** ke akun siswa, dan mencatat hasilnya pada panel **Riwayat Kuis** di sebelah kanan.

![Kuis Latihan Siswa](screenshots/16_student_games.png)
