# Bhina Sosial — Database Design

## Ringkasan Relasi

```
school_profiles (1 row) ── referensi global
     │
     ├── academic_years (1:N) ── semesters
     │                    ├── (1:N) study_groups
     │                    └── (1:N) schedules
     │
     ├── departments (1:N) ── competency_skills
     │               └── (1:N) subjects
     │
     ├── grade_levels (1:N) ── school_classes
     │                   └── (1:N) study_groups
     │
     ├── teachers (1:1) ── users (morphOne)
     │     ├── (1:N) teacher_subjects
     │     ├── (1:N) schedules
     │     └── (1:N) study_groups (wali_kelas)
     │
     ├── students (1:1) ── users (morphOne)
     │     ├── (N:1) parents
     │     ├── (1:N) class_assignments
     │     ├── (1:N) attendances
     │     └── (1:N) scores
     │
     ├── parents (1:N) ── students
     │
     ├── employees (1:1) ── users (morphOne)
     │
     ├── subjects (1:N) ── kkm
     │            ├── (1:N) teacher_subjects
     │            └── (1:N) scores
     │
     └── schedules (N:1) ── rooms
                    ├── (N:1) lesson_hours
                    ├── (N:1) subjects
                    ├── (N:1) teachers
                    └── (N:1) study_groups
```

---

## Detail Tabel per Batch

### Batch 1 — Master Data (18 tabel)

#### 1. school_profiles
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| nama_sekolah | string(255) | required |
| logo | string(255) | nullable |
| npsn | string(20) | unique |
| nss | string(30) | nullable |
| akreditasi | string(10) | nullable |
| alamat | text | nullable |
| kelurahan | string(100) | nullable |
| kecamatan | string(100) | nullable |
| kota | string(100) | nullable |
| provinsi | string(100) | nullable |
| kode_pos | string(10) | nullable |
| email | string(100) | nullable |
| website | string(100) | nullable |
| telepon | string(20) | nullable |
| kepala_sekolah | string(100) | nullable |
| yayasan | string(255) | nullable |
| visi | text | nullable |
| misi | text | nullable |
| sejarah | text | nullable |
| google_maps | text | nullable |
| sosial_media | json | nullable |
| status | boolean | default true |
| softDeletes | - | - |
| timestamps | - | - |

#### 2. academic_years
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| tahun_awal | year | required |
| tahun_akhir | year | required |
| nama | string(50) | generated: "2025/2026" |
| is_active | boolean | default false |
| softDeletes | - | - |
| timestamps | - | - |

#### 3. semesters
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| nama | string(20) | "Ganjil" / "Genap" |
| is_active | boolean | default false |
| tanggal_mulai | date | nullable |
| tanggal_selesai | date | nullable |
| softDeletes | - | - |
| timestamps | - | - |

#### 4. departments
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| kode | string(20) | unique, "IPA", "IPS" |
| nama | string(100) | required |
| deskripsi | text | nullable |
| softDeletes | - | - |
| timestamps | - | - |

#### 5. competency_skills
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| department_id | unsignedBigInteger | FK → departments |
| kode | string(20) | unique, "RPL", "AKL" |
| nama | string(100) | required |
| deskripsi | text | nullable |
| softDeletes | - | - |
| timestamps | - | - |

#### 6. grade_levels
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| tingkat | tinyInteger | 10, 11, 12 |
| nama | string(50) | "Kelas 10", "Kelas 11" |
| softDeletes | - | - |
| timestamps | - | - |

#### 7. school_classes
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| grade_level_id | unsignedBigInteger | FK → grade_levels |
| competency_skill_id | unsignedBigInteger | FK → competency_skills, nullable |
| nama | string(100) | "X IPA 1", "XI RPL A" |
| softDeletes | - | - |
| timestamps | - | - |

#### 8. study_groups
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| school_class_id | unsignedBigInteger | FK → school_classes |
| teacher_id | unsignedBigInteger | FK → teachers (wali_kelas), nullable |
| kode | string(30) | unique |
| nama | string(100) | required |
| kapasitas | smallInteger | default 36 |
| softDeletes | - | - |
| timestamps | - | - |

**Unique**: (academic_year_id, school_class_id, kode)

#### 9. subjects
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| department_id | unsignedBigInteger | FK → departments, nullable |
| competency_skill_id | unsignedBigInteger | FK → competency_skills, nullable |
| kode | string(20) | unique |
| nama | string(200) | required |
| jenis | enum | 'nasional', 'lokal', 'peminatan' |
| jam_per_minggu | smallInteger | default 0 |
| is_praktik | boolean | default false |
| softDeletes | - | - |
| timestamps | - | - |

#### 10. curricula
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| nama | string(100) | "Kurikulum 2013", "Kurikulum Merdeka" |
| is_active | boolean | default false |
| softDeletes | - | - |
| timestamps | - | - |

#### 11. lesson_hours
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| jam_ke | tinyInteger | unique, 1-12 |
| waktu_mulai | time | required |
| waktu_selesai | time | required |
| durasi_menit | smallInteger | computed |
| softDeletes | - | - |
| timestamps | - | - |

#### 12. school_days
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| hari | string(10) | unique: "Senin" s/d "Sabtu" |
| is_active | boolean | default true |
| softDeletes | - | - |
| timestamps | - | - |

#### 13. rooms
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| kode | string(20) | unique |
| nama | string(100) | required |
| tipe | enum | 'kelas', 'lab', 'aula', 'perpus', 'lainnya' |
| kapasitas | smallInteger | default 0 |
| softDeletes | - | - |
| timestamps | - | - |

#### 14. teachers
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| user_id | unsignedBigInteger | FK → users, unique, nullable |
| nik | string(20) | nullable |
| nuptk | string(20) | nullable |
| nama_lengkap | string(200) | required |
| gelar_depan | string(50) | nullable |
| gelar_belakang | string(50) | nullable |
| tempat_lahir | string(100) | nullable |
| tanggal_lahir | date | nullable |
| jenis_kelamin | enum | 'L', 'P' |
| agama | string(20) | nullable |
| alamat | text | nullable |
| telepon | string(20) | nullable |
| email | string(100) | nullable |
| foto | string(255) | nullable |
| status | boolean | default true |
| softDeletes | - | - |
| timestamps | - | - |

#### 15. employees
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| user_id | unsignedBigInteger | FK → users, unique, nullable |
| nik | string(20) | nullable |
| nama_lengkap | string(200) | required |
| tempat_lahir | string(100) | nullable |
| tanggal_lahir | date | nullable |
| jenis_kelamin | enum | 'L', 'P' |
| jabatan | string(100) | nullable |
| alamat | text | nullable |
| telepon | string(20) | nullable |
| email | string(100) | nullable |
| status | boolean | default true |
| softDeletes | - | - |
| timestamps | - | - |

#### 16. students
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| user_id | unsignedBigInteger | FK → users, unique, nullable |
| parent_id | unsignedBigInteger | FK → parents, nullable |
| nis | string(30) | unique |
| nisn | string(30) | unique, nullable |
| nik | string(20) | nullable |
| nama_lengkap | string(200) | required |
| panggilan | string(50) | nullable |
| tempat_lahir | string(100) | nullable |
| tanggal_lahir | date | nullable |
| jenis_kelamin | enum | 'L', 'P' |
| agama | string(20) | nullable |
| anak_ke | tinyInteger | nullable |
| jumlah_saudara | tinyInteger | nullable |
| alamat | text | nullable |
| telepon | string(20) | nullable |
| email | string(100) | nullable |
| foto | string(255) | nullable |
| status | enum | 'aktif', 'alumni', 'keluar', 'mutasi' |
| tanggal_masuk | date | nullable |
| tanggal_keluar | date | nullable |
| softDeletes | - | - |
| timestamps | - | - |

#### 17. parents
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| user_id | unsignedBigInteger | FK → users, unique, nullable |
| nik_ayah | string(20) | nullable |
| nama_ayah | string(200) | nullable |
| pekerjaan_ayah | string(100) | nullable |
| nik_ibu | string(20) | nullable |
| nama_ibu | string(200) | nullable |
| pekerjaan_ibu | string(100) | nullable |
| alamat | text | nullable |
| telepon | string(20) | nullable |
| email | string(100) | nullable |
| softDeletes | - | - |
| timestamps | - | - |

#### 18. users
Menggunakan tabel default Laravel + tambahan:
| Column | Type | Constraint |
|--------|------|------------|
| ... | ... | default Laravel |
| userable_id | unsignedBigInteger | nullable, morphs |
| userable_type | string(255) | nullable, morphs |
| is_active | boolean | default true |

**Index**: (userable_id, userable_type) + (email) unique

---

### Batch 2 — Permission (5 tabel)

Menggunakan migrasi default dari `spatie/laravel-permission`:
- `permissions`
- `roles`
- `model_has_roles`
- `model_has_permissions`
- `role_has_permissions`

---

### Batch 3 — Akademik (12 tabel)

#### 19. class_assignments
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| study_group_id | unsignedBigInteger | FK → study_groups |
| student_id | unsignedBigInteger | FK → students |
| tanggal_masuk | date | nullable |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (study_group_id, student_id) | - |

#### 20. teacher_subjects
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| teacher_id | unsignedBigInteger | FK → teachers |
| subject_id | unsignedBigInteger | FK → subjects |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (academic_year_id, teacher_id, subject_id) | - |

#### 21. schedules
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| semester_id | unsignedBigInteger | FK → semesters |
| study_group_id | unsignedBigInteger | FK → study_groups |
| subject_id | unsignedBigInteger | FK → subjects |
| teacher_id | unsignedBigInteger | FK → teachers |
| room_id | unsignedBigInteger | FK → rooms |
| school_day_id | unsignedBigInteger | FK → school_days |
| lesson_hour_id | unsignedBigInteger | FK → lesson_hours |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (study_group_id, school_day_id, lesson_hour_id) | |
| **Unique** | (teacher_id, school_day_id, lesson_hour_id) | |

#### 22. attendances
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| schedule_id | unsignedBigInteger | FK → schedules, nullable |
| student_id | unsignedBigInteger | FK → students, nullable |
| teacher_id | unsignedBigInteger | FK → teachers, nullable |
| tanggal | date | required |
| jam_masuk | time | nullable |
| jam_keluar | time | nullable |
| status | enum | 'hadir', 'sakit', 'izin', 'alpha', 'terlambat' |
| keterangan | text | nullable |
| metode | enum | 'manual', 'qr', 'gps', 'fingerprint', 'rfid' |
| latitude | decimal(10,7) | nullable (GPS) |
| longitude | decimal(10,7) | nullable (GPS) |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (student_id, schedule_id, tanggal) | nullable for teacher |
| **Index** | (tanggal, status) | - |

#### 23. kkm
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| subject_id | unsignedBigInteger | FK → subjects |
| grade_level_id | unsignedBigInteger | FK → grade_levels |
| nilai | decimal(5,2) | default 75.00 |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (subject_id, grade_level_id) | - |

#### 24. scores
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| semester_id | unsignedBigInteger | FK → semesters |
| study_group_id | unsignedBigInteger | FK → study_groups |
| subject_id | unsignedBigInteger | FK → subjects |
| teacher_id | unsignedBigInteger | FK → teachers |
| student_id | unsignedBigInteger | FK → students |
| tipe | enum | 'tugas', 'uts', 'uas', 'praktik', 'sikap', 'ekstrakurikuler', 'kehadiran' |
| nama_tugas | string(200) | nullable (for tugas type) |
| nilai | decimal(5,2) | required |
| bobot | smallInteger | default 100 (persen) |
| tanggal | date | nullable |
| softDeletes | - | - |
| timestamps | - | - |
| **Index** | (student_id, subject_id, semester_id, tipe) | - |

#### 25. final_scores
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| semester_id | unsignedBigInteger | FK → semesters |
| student_id | unsignedBigInteger | FK → students |
| subject_id | unsignedBigInteger | FK → subjects |
| rata_rata_tugas | decimal(5,2) | nullable |
| nilai_uts | decimal(5,2) | nullable |
| nilai_uas | decimal(5,2) | nullable |
| nilai_praktik | decimal(5,2) | nullable |
| nilai_sikap | decimal(5,2) | nullable |
| nilai_ekstra | decimal(5,2) | nullable |
| nilai_kehadiran | decimal(5,2) | nullable |
| nilai_akhir | decimal(5,2) | nullable (computed) |
| predikat | string(5) | nullable (A, B+, B, C+, dll) |
| tuntas | boolean | nullable |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (student_id, subject_id, semester_id) | - |

#### 26. reports
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| academic_year_id | unsignedBigInteger | FK → academic_years |
| semester_id | unsignedBigInteger | FK → semesters |
| student_id | unsignedBigInteger | FK → students |
| study_group_id | unsignedBigInteger | FK → study_groups |
| nomor_rapor | string(50) | unique |
| file_pdf | string(255) | nullable |
| catatan_wali | text | nullable |
| tinggi_badan | smallInteger | nullable |
| berat_badan | smallInteger | nullable |
| jumlah_sakit | smallInteger | default 0 |
| jumlah_izin | smallInteger | default 0 |
| jumlah_alpha | smallInteger | default 0 |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (student_id, semester_id) | - |

#### 27. transcripts
| Column | Type | Constraint |
|--------|------|------------|
| id | bigIncrements | PK |
| student_id | unsignedBigInteger | FK → students |
| nomor_transkrip | string(50) | unique |
| file_pdf | string(255) | nullable |
| softDeletes | - | - |
| timestamps | - | - |
| **Unique** | (student_id) | - |

---

## Index Strategy

| Tabel | Index | Tujuan |
|-------|-------|--------|
| study_groups | (academic_year_id, school_class_id) | Cepat filter rombel per tahun |
| schedules | (study_group_id, school_day_id) | Generate jadwal per kelas |
| schedules | (teacher_id, school_day_id, lesson_hour_id) | Cek bentrok jadwal guru |
| attendances | (student_id, tanggal) | Rekap absensi per siswa |
| attendances | (tanggal, status) | Rekap harian |
| scores | (student_id, subject_id, semester_id, tipe) | Ambil nilai per siswa per mapel |
| class_assignments | (study_group_id, student_id) | Cek anggota rombel |

## Soft Delete Policy
- Semua tabel master data menggunakan soft delete
- Data akademik (scores, attendances) menggunakan soft delete
- Hanya tabel relasi permission (spatie) yang hard delete

## Relation Mapping untuk User (Polymorphic)

```php
// User model
public function userable(): MorphTo
{
    return $this->morphTo();
}

// Teacher model
public function user(): MorphOne
{
    return $this->morphOne(User::class, 'userable');
}

// Student model
public function user(): MorphOne
{
    return $this->morphOne(User::class, 'userable');
}
```
