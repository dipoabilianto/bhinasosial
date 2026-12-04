# Bhina Sosial — Roadmap Sistem Informasi Akademik

## Visi
ERP Sekolah + Website Sekolah + Sistem Informasi Akademik dalam satu aplikasi. Seluruh data saling terhubung, tanpa input data berulang.

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 13, PHP 8.4 |
| Database | MySQL 8 (via lerd Docker) |
| Frontend | Vue 3, Composition API, Inertia.js SPA, PrimeVue |
| CSS | Tailwind CSS 4, tailwindcss-animate |
| Animation | Motion One, PrimeVue transitions |
| Charts | Chart.js + vue-chartjs |
| Icons | PrimeVue Icons + Heroicons |
| Auth | Laravel Sanctum (cookie-based) |
| RBAC | Spatie Laravel Permission |
| Media | Spatie Media Library |
| PDF | DomPDF |
| Import | Laravel Excel |
| Image | Intervention Image |
| Audit | Spatie Activity Log |
| Backup | Spatie Laravel Backup |
| Queue | Database driver (shared hosting) → Redis (VPS) |
| Cache | File driver (shared hosting) → Redis (VPS) |
| Session | Database driver |

---

## 3 Fase Pengembangan

### Fase 1 — Foundation + Akademik Inti

**Tujuan:** Sistem dasar berfungsi penuh — master data, auth, role, jadwal, absensi, nilai, rapor.

**Output setelah Fase 1:**
- [x] Login/Logout (khusus pengguna CMS)
- [x] Website landing page (public)
- [x] CRUD Master Data (sekolah, tahun ajar, jurusan, kelas, mapel)
- [x] CRUD Guru & Pegawai
- [x] CRUD Siswa & Orang Tua
- [x] Manajemen Pengguna
- [x] Pembagian Rombel
- [x] Jadwal Pelajaran
- [x] Absensi (manual + QR)
- [x] KKM
- [x] Input Nilai (tugas, UTS, UAS, praktik, sikap, ekstra)
- [x] Kalkulasi Nilai Akhir (otomatis)
- [x] Rapor + Transkrip (PDF)
- [x] Dashboard + Grafik
- [x] Role & Permission (Spatie)
- [x] Activity Log
- [x] Unit Test + Feature Test
- [x] Complete & Polish (missing CRUD, fix bugs, visual polish, appearance preset)

---

### Fase 2 — Website + CMS + PPDB

**Tujuan:** Website sekolah dinamis + PPDB Online + modul pendukung.

**Modul (detail di `docs/FASE-2.md`):**
- [x] CMS Berita
- [x] CMS Agenda
- [x] CMS Prestasi
- [x] CMS Galeri
- [x] CMS Banner/Slider
- [x] CMS FAQ
- [x] CMS Download
- [x] PPDB Online (pendaftaran, seleksi, pengumuman, kartu PDF)
- [x] Pengumuman (broadcast dashboard)
- [x] Inventaris barang
- [x] Surat menyurat (template, disposisi)
- [x] Alumni (tracer study)
- [x] SEO settings
- [x] Test Fase 2

---

### Fase 3 — Advanced + Optimization

**Tujuan:** Enterprise-ready — performa, keamanan, import massal, deployment.

**Fitur:**
- [ ] Import Excel (Profil Sekolah, PTK, PD, Rombel, Jadwal)
- [ ] Sinkronisasi data multi-tahun ajaran
- [ ] Laporan & Grafik lanjutan (Chart.js interaktif)
- [ ] Backup & Restore (manual + otomatis)
- [ ] Activity Log viewer & filter
- [ ] Pengaturan sistem (logo, favicon, warna tema, dll)
- [ ] Dark Mode penuh (toggle di seluruh halaman)
- [ ] Animasi Motion One (fade, slide, scale, card lift, page transition)
- [ ] Performance optimization (lazy loading, eager loading, cache query)
- [ ] Security testing (CSRF, XSS, SQL injection, mass assignment)
- [ ] Cross-browser testing (Chrome, Firefox, Safari, Edge)
- [ ] Mobile testing (responsif, touch friendly)
- [ ] Deployment shared hosting
- [ ] Dokumentasi (API, user manual, admin manual)

---

## Strategi Shared Hosting → VPS

| Komponen | Shared Hosting | VPS (nanti) |
|----------|---------------|-------------|
| Cache | `file` driver | `redis` driver |
| Queue | `database` driver + cron `queue:work` | `redis` + Supervisor |
| Session | `database` driver | `redis` driver |
| Scheduler | Cron hit `/cron/run` | Native `schedule:run` |
| Storage | Public path | S3/MinIO (opsional) |
| Backup | Manual via dashboard | Auto ke S3/Cloud |

Kode ditulis adaptif — cukup ganti `.env` untuk beralih driver.

---

## Hak Akses (Spatie Permission)

| Role | Deskripsi |
|------|-----------|
| `super_admin` | Akses penuh seluruh sistem |
| `admin_sekolah` | Kelola sekolah, user, master data |
| `operator` | Entry data (siswa, nilai, absensi) |
| `guru` | Input nilai & absensi untuk mapelnya |
| `wali_kelas` | Akses rombel, rapor, laporan kelas |
| `siswa` | Lihat nilai & rapor sendiri |
| `orang_tua` | Lihat data anak |
| `guest` | Akses website public |

### Grup Permission

- `master-data`: read, create, update, delete
- `academic`: read, create, update, delete, approve
- `report`: read, create, export
- `website`: manage
- `ppdb`: manage
- `system`: settings, backup, logs
