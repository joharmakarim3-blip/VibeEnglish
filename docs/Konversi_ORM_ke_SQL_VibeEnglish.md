# Konversi ORM Laravel ke Query SQL — VibeEnglish

## Tempat Pengisian

- **Nama:** `........................................`
- **Rombel:** `........................................`
- **Proyek:** VibeEnglish (Sistem Ekstrakurikuler Bahasa Inggris)

---

## Proses 1: ORM tanpa relasi

**Lokasi file dan method:** `app/Http/Controllers/StudentController.php`, method `dashboard(Request $request)`

**Kode ORM**

```php
$leaderboard = User::where('role', 'student')
    ->where('status', 'active')
    ->orderByDesc('points')
    ->take(5)
    ->get();
```

**Query SQL mentah**

```sql
SELECT id, name, email, role, class_name, points, status
FROM users
WHERE role = ? AND status = ?
ORDER BY points DESC
LIMIT ?;
```

**Implementasi di Laravel**

```php
$leaderboard = DB::select(
    'SELECT id, name, email, role, class_name, points, status 
     FROM users 
     WHERE role = ? AND status = ? 
     ORDER BY points DESC 
     LIMIT ?',
    ['student', 'active', 5]
);
```

**Penjelasan:** Query ini mengambil 5 data siswa aktif dengan Joyful Points tertinggi dari satu tabel tunggal (`users`) menggunakan parameter binding `?` pada filter `role`, `status`, dan batas `LIMIT` tanpa melakukan penggabungan (JOIN) dengan tabel lain.

---

## Proses 2: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/StudentController.php`, method `materials(Request $request)`

**Kode ORM**

```php
$approvedMaterials = Material::with(['author', 'schedule'])
    ->where('status', 'approved')
    ->latest()
    ->get();
```

**Query SQL mentah**

```sql
SELECT
    materials.id,
    materials.title,
    materials.type,
    materials.description,
    materials.url,
    materials.file_path,
    materials.status,
    materials.created_at,
    users.name AS author_name,
    schedules.title AS schedule_title
FROM materials
INNER JOIN users ON users.id = materials.user_id
LEFT JOIN schedules ON schedules.id = materials.schedule_id
WHERE materials.status = ?
ORDER BY materials.created_at DESC;
```

**Implementasi di Laravel**

```php
$approvedMaterials = DB::select(
    'SELECT materials.id, materials.title, materials.type, materials.description, 
            materials.url, materials.file_path, materials.status, materials.created_at, 
            users.name AS author_name, schedules.title AS schedule_title 
     FROM materials 
     INNER JOIN users ON users.id = materials.user_id 
     LEFT JOIN schedules ON schedules.id = materials.schedule_id 
     WHERE materials.status = ? 
     ORDER BY materials.created_at DESC',
    ['approved']
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Menggunakan `INNER JOIN` untuk menggabungkan tabel `materials` dengan tabel `users` melalui kolom penghubung `users.id = materials.user_id` (relasi `author`), serta `LEFT JOIN` ke tabel `schedules` melalui kolom penghubung `schedules.id = materials.schedule_id` agar materi umum yang belum terikat jadwal tetap tampil.

---

## Proses 3: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/StudentController.php`, method `assignments(Request $request)`

**Kode ORM**

```php
$assignments = Assignment::with('schedule')
    ->latest()
    ->get();
```

**Query SQL mentah**

```sql
SELECT
    assignments.id,
    assignments.schedule_id,
    assignments.title,
    assignments.instructions,
    assignments.deadline,
    assignments.max_points,
    schedules.title AS schedule_title,
    schedules.topic AS schedule_topic
FROM assignments
LEFT JOIN schedules ON schedules.id = assignments.schedule_id
ORDER BY assignments.created_at DESC;
```

**Implementasi di Laravel**

```php
$assignments = DB::select(
    'SELECT assignments.id, assignments.schedule_id, assignments.title, 
            assignments.instructions, assignments.deadline, assignments.max_points, 
            schedules.title AS schedule_title, schedules.topic AS schedule_topic 
     FROM assignments 
     LEFT JOIN schedules ON schedules.id = assignments.schedule_id 
     ORDER BY assignments.created_at DESC'
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Menggunakan `LEFT JOIN` dari tabel `assignments` ke tabel `schedules` melalui kolom penghubung `schedules.id = assignments.schedule_id` agar daftar tugas mandiri yang nilai `schedule_id`-nya bernilai `NULL` tetap ikut ditampilkan.

---

## Proses 4: ORM dengan database transaction dan/atau trigger

**Lokasi file dan method:** `app/Http/Controllers/StudentController.php`, method `submitGame(Request $request)`

**Kode ORM**

```php
DB::transaction(function () use ($request, $questions, $correctCount, $pointsEarned) {
    \App\Models\QuizAttempt::create([
        'user_id' => $request->user()->id,
        'score' => $correctCount,
        'total_questions' => $questions->count(),
        'points_earned' => $pointsEarned,
    ]);

    if ($pointsEarned > 0) {
        $request->user()->increment('points', $pointsEarned);
    }
});
```

**Query SQL mentah**

```sql
START TRANSACTION;

INSERT INTO quiz_attempts (user_id, score, total_questions, points_earned, created_at, updated_at)
VALUES (?, ?, ?, ?, NOW(), NOW());

UPDATE users
SET points = points + ?, updated_at = NOW()
WHERE id = ?;

COMMIT;
-- Jika terjadi error/gagal di salah satu query, jalankan:
-- ROLLBACK;
```

**Implementasi di Laravel**

```php
DB::beginTransaction();
try {
    DB::insert(
        'INSERT INTO quiz_attempts (user_id, score, total_questions, points_earned, created_at, updated_at) 
         VALUES (?, ?, ?, ?, NOW(), NOW())',
        [$request->user()->id, $correctCount, $questions->count(), $pointsEarned]
    );

    if ($pointsEarned > 0) {
        DB::update(
            'UPDATE users SET points = points + ?, updated_at = NOW() WHERE id = ?',
            [$pointsEarned, $request->user()->id]
        );
    }

    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan (urutan operasi dalam transaction / trigger yang terlibat):** Transaksi dimulai dengan `START TRANSACTION` (`BEGIN`), dilanjutkan dengan menyimpan riwayat pengerjaan kuis ke tabel `quiz_attempts` (`INSERT`) dan menambahkan perolehan Joyful Points siswa pada tabel `users` (`UPDATE`). Kedua operasi harus berhasil bersamaan sebelum disimpan permanen dengan `COMMIT`, atau seluruh perubahan dibatalkan dengan `ROLLBACK` apabila terjadi kegagalan agar poin dan riwayat kuis tetap konsisten.

---

## Proses 5: ORM agregasi atau operasi kompleks

**Lokasi file dan method:** `app/Http/Controllers/AdminController.php`, method `students()`

**Kode ORM**

```php
$classStats = User::select(
    'class_name',
    DB::raw('COUNT(id) as total_students'),
    DB::raw('SUM(points) as total_points'),
    DB::raw('AVG(points) as avg_points')
)
    ->where('role', 'student')
    ->where('status', 'active')
    ->whereNotNull('class_name')
    ->groupBy('class_name')
    ->havingRaw('COUNT(id) >= ?', [1])
    ->orderByDesc('total_points')
    ->get();
```

**Query SQL mentah**

```sql
SELECT
    class_name,
    COUNT(id) AS total_students,
    SUM(points) AS total_points,
    AVG(points) AS avg_points
FROM users
WHERE role = ?
  AND status = ?
  AND class_name IS NOT NULL
GROUP BY class_name
HAVING COUNT(id) >= ?
ORDER BY total_points DESC;
```

**Implementasi di Laravel**

```php
$classStats = DB::select(
    'SELECT class_name, 
            COUNT(id) AS total_students, 
            SUM(points) AS total_points, 
            AVG(points) AS avg_points 
     FROM users 
     WHERE role = ? 
       AND status = ? 
       AND class_name IS NOT NULL 
     GROUP BY class_name 
     HAVING COUNT(id) >= ? 
     ORDER BY total_points DESC',
    ['student', 'active', 1]
);
```

**Penjelasan (fungsi agregat dan kolom GROUP BY / HAVING yang dipakai):** Menggunakan fungsi agregat `COUNT(id)` untuk menghitung jumlah siswa aktif, `SUM(points)` untuk menjumlahkan total poin kelas, dan `AVG(points)` untuk menghitung rata-rata poin siswa yang dikelompokkan (`GROUP BY`) berdasarkan kolom `class_name`, kemudian disaring menggunakan `HAVING COUNT(id) >= ?` dan diurutkan menurun berdasarkan total poin tertinggi.
