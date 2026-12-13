# Flowchart Sistem VibeEnglish

```mermaid
%%{init: {'theme': 'dark', 'flowchart': {'curve': 'stepAfter'}}}%%
flowchart TD
    Mulai(["Mulai"]) --> Beranda["Halaman Beranda / Landing Page (GET /)"]
    Beranda --> PilihAuth{"Sudah Punya Akun?"}

    %% Jalur Register Siswa Baru
    PilihAuth -->|Belum / Daftar| FormReg["Halaman Register Siswa (GET & POST /register)"]
    FormReg --> ValidReg{"Data Pendaftaran Valid?"}
    ValidReg -->|Tidak| ErrReg["Tampilkan Pesan Error Validasi"]
    ErrReg --> FormReg
    ValidReg -->|Ya| BuatAkun["Buat Akun Siswa Aktif & Auto-Login (+10 Joyful Points)"]

    %% Jalur Login
    PilihAuth -->|Sudah / Masuk| FormLogin["Halaman Login (GET & POST /login)"]
    FormLogin --> ValidLogin{"Email, Password Valid & Akun Aktif?"}
    ValidLogin -->|Tidak| ErrLogin["Tampilkan Pesan Error Login"]
    ErrLogin --> FormLogin
    ValidLogin -->|Ya| CekRole{"Cek Role Pengguna"}

    %% Percabangan Role
    CekRole -->|role = admin| DashAdmin
    CekRole -->|role = student| DashSiswa
    BuatAkun --> DashSiswa

    %% ==========================================
    %% SUBGRAPH JALUR ADMIN (PEMBINA)
    %% ==========================================
    subgraph JalurAdmin ["Jalur Admin (Pembina)"]
        DashAdmin["Dashboard Admin (/admin/dashboard)"]

        DashAdmin --> A_Siswa["Kelola Siswa (/admin/students)"]
        A_Siswa --> A_SiswaAct["Lihat Daftar, Poin, Status & Hapus Siswa"]

        DashAdmin --> A_Pengumuman["Kelola Pengumuman (/admin/announcements)"]
        A_Pengumuman --> A_PengumumanAct["Publikasikan & Hapus Pengumuman"]

        DashAdmin --> A_Game["Kelola Soal Game (/admin/games)"]
        A_Game --> A_GameAct["Tambah & Hapus Soal Pilihan Ganda + Bobot Poin"]

        DashAdmin --> A_Jadwal["Kelola Jadwal (/admin/schedules)"]
        A_Jadwal --> A_BuatJadwal["Tambah & Hapus Jadwal Pertemuan"]
        A_BuatJadwal --> A_Absensi["Isi Absensi Kehadiran (/admin/schedules/:id/attendance) +10 pts"]

        DashAdmin --> A_Materi["Kelola Materi (/admin/materials)"]
        A_Materi --> A_ApproveMateri["Publikasi Materi & Approve Kiriman Siswa (+15 pts)"]

        DashAdmin --> A_Tugas["Kelola Tugas & Nilai (/admin/assignments)"]
        A_Tugas --> A_BuatTugas["Buat Tugas & Atur Deadline"]
        A_BuatTugas --> A_NilaiTugas["Beri Nilai 0-100 & Feedback Tugas (+20 pts)"]
    end

    %% ==========================================
    %% SUBGRAPH JALUR SISWA (ANGGOTA)
    %% ==========================================
    subgraph JalurSiswa ["Jalur Siswa (Anggota)"]
        DashSiswa["Dashboard Siswa (/student/dashboard)"]

        DashSiswa --> S_Jadwal["Jadwal & Absensi (/student/schedules)"]
        S_Jadwal --> S_LihatAbsen["Pantau Jadwal Pertemuan & Status Kehadiran"]

        DashSiswa --> S_Materi["Materi Belajar (/student/materials)"]
        S_Materi --> S_BacaMateri["Baca / Unduh Materi Disetujui"]
        S_BacaMateri --> S_KirimMateri["Kirim Usulan Materi Baru (Menunggu Review)"]

        DashSiswa --> S_Tugas["Tugas Saya (/student/assignments)"]
        S_Tugas --> S_KumpulTugas["Kirim / Perbarui Jawaban & File Lampiran"]
        S_KumpulTugas --> S_LihatNilai["Lihat Nilai & Feedback Pembina"]

        DashSiswa --> S_Game["Main Game Latihan (/student/games)"]
        S_Game --> S_JawabKuis["Kerjakan Soal Pilihan Ganda A-D"]
        S_JawabKuis --> S_HitungKuis["Hitung Skor Otomatis & Catat Riwayat (+Poin Kuis)"]
    end

    %% ==========================================
    %% SISTEM GAMIFIKASI JOYFUL POINTS
    %% ==========================================
    BuatAkun --> Gamifikasi
    A_Absensi --> Gamifikasi
    A_ApproveMateri --> Gamifikasi
    A_NilaiTugas --> Gamifikasi
    S_HitungKuis --> Gamifikasi

    Gamifikasi["Sistem Gamifikasi Joyful Points: Tambah Poin Otomatis (Register +10, Hadir +10, Materi +15, Tugas +20, Kuis +Poin) & Update Top 5 Leaderboard"]

    %% ==========================================
    %% PENUTUP / LOGOUT
    %% ==========================================
    A_SiswaAct --> Logout
    A_PengumumanAct --> Logout
    A_GameAct --> Logout
    S_LihatAbsen --> Logout
    S_KirimMateri --> Logout
    S_LihatNilai --> Logout
    Gamifikasi --> Logout

    Logout["Logout Sistem (POST /logout)"]
    Logout --> HapusSesi["Hapus Sesi Autentikasi & Kembali ke Beranda"]
    HapusSesi --> Selesai(["Selesai"])

    %% Styling Subgraph seperti Referensi
    style JalurAdmin fill:#1d1226,stroke:#7e3af2,stroke-width:1.5px,color:#f3e8ff
    style JalurSiswa fill:#26180f,stroke:#c27803,stroke-width:1.5px,color:#fef3c7
```
