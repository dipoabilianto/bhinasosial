# Fase 2 — Website + CMS + PPDB

## Tujuan
Website sekolah dinamis + PPDB Online + modul pendukung.

## Prasyarat
Fase 1 ✅ — Foundation + Akademik Inti + Complete & Polish

---

### A. CMS — Berita ✅
- [x] `Post` model + migration (judul, slug, konten, kategori, cover_img, status, publish_at, author_id)
- [x] `PostController` CRUD (admin)
- [x] `PublicPostController` — halaman `/berita` + `/berita/{slug}`
- [x] Vue: `Post/Index.vue` + `Post/Form.vue` (admin)
- [x] Vue: `Website/Berita.vue` + `Website/BeritaDetail.vue` (public)
- [x] Permission: `website.manage` (already exists)
- [x] Sidebar menu → Website → Berita

### B. CMS — Agenda ✅
- [x] `Agenda` model + migration (judul, tanggal_mulai, tanggal_selesai, jam, lokasi, deskripsi, status)
- [x] `AgendaController` CRUD (admin)
- [x] `PublicAgendaController` — halaman `/agenda`
- [x] Vue: `Agenda/Index.vue` + `Agenda/Form.vue` (admin)
- [x] Vue: `Website/AgendaPublic.vue` (public)

### C. CMS — Prestasi ✅
- [x] `Achievement` model + migration (judul, jenis, tingkat, tahun, deskripsi, cover_img, status)
- [x] `AchievementController` CRUD (admin)
- [x] `PublicAchievementController` — halaman `/prestasi`
- [x] Vue: `Achievement/Index.vue` + `Achievement/Form.vue` (admin)
- [x] Vue: `Website/Prestasi.vue` (public)

### D. CMS — Galeri ✅
- [x] `Gallery` + `GalleryItem` models + migration
- [x] `GalleryController` CRUD (admin) + upload/delete image
- [x] `PublicGalleryController` — halaman `/galeri`
- [x] Vue: `Gallery/Index.vue` + `Gallery/Form.vue` (admin)
- [x] Vue: `Website/Galeri.vue` + Galleria lightbox (public)

### E. CMS — Banner/Slider ✅
- [x] `Banner` model + migration (judul, deskripsi, link, gambar, urutan, status)
- [x] `BannerController` CRUD + upload gambar
- [x] Vue: `Banner/Index.vue` + `Banner/Form.vue` (admin)
- [x] Integrasi ke hero LandingPage (auto-slide carousel)

### F. CMS — FAQ ✅
- [x] `Faq` model + migration (pertanyaan, jawaban, kategori, urutan, status)
- [x] `FaqController` CRUD
- [x] `PublicFaqController` — halaman `/faq`
- [x] Vue: `Faq/Index.vue` + `Faq/Form.vue` (admin)
- [x] Vue: `Website/Faq.vue` (public, Accordion grouped by kategori)

### G. CMS — Download ✅
- [x] `Download` model + migration (judul, file, kategori, format, ukuran, unduhan, status)
- [x] `DownloadController` CRUD + upload file
- [x] `PublicDownloadController` — halaman `/download` + `/download-file/{id}`
- [x] Vue: `Download/Index.vue` + `Download/Form.vue` (admin)
- [x] Vue: `Website/Download.vue` (public, grouped by kategori)

### H. PPDB ✅
- [x] `Registration` + `RegistrationWave` models + migrations
- [x] `PpdbController` — halaman publik PPDB (form multi-step + upload foto)
- [x] `RegistrationController` — admin panel (index, show, update status, update nilai, generate peringkat, kartu PDF)
- [x] `RegistrationWaveController` — admin CRUD gelombang
- [x] Vue: `Website/PPDB.vue` (public multi-step form), `Website/PPDBSuccess.vue` (konfirmasi)
- [x] Vue: `PPDB/Index.vue` (admin list with filter), `PPDB/Show.vue` (detail + status + nilai)
- [x] Vue: `PPDB/Waves.vue` + `PPDB/WaveForm.vue` (admin gelombang)
- [x] Generate nomor ujian + kartu peserta (PDF DomPDF)
- [x] Generate peringkat per gelombang

### I. Pengumuman (Broadcast) ✅
- [x] `Announcement` model + migration (judul, konten, target_role, status, published_at)
- [x] `AnnouncementController` CRUD
- [x] Vue: `Announcement/Index.vue` + `Announcement/Form.vue` (admin)
- [x] Tampil di dashboard user sesuai target_role (dashboard controller + vue)

### J. Inventaris ✅
- [x] `InventoryItem` model + migration (nama, kategori, ruang, kondisi, jumlah, harga, keterangan, status)
- [x] `StockMutation` model + migration (item_id, tipe, jumlah, keterangan, user_id)
- [x] `InventoryItemController` CRUD + mutasi stok (masuk/keluar)
- [x] Vue: `Inventory/Index.vue` + `Inventory/Form.vue` (admin, with mutation log)

### K. Surat Menyurat ✅
- [x] `LetterTemplate` + `Letter` models + migrations
- [x] `LetterTemplateController` CRUD
- [x] `LetterController` CRUD + kirim/arsip + generate nomor otomatis
- [x] Vue: `Correspondence/Templates.vue` + `Correspondence/TemplateForm.vue` (admin)
- [x] Vue: `Correspondence/Index.vue` + `Correspondence/Form.vue` (admin)

### L. Alumni ✅
- [x] `Alumni` model + migration (synced from student status=alumni)
- [x] `AlumniController` — list, sync, tracer study update
- [x] Vue: `Alumni/Index.vue` (admin, with stat cards + distribution per tahun)

### M. SEO ✅
- [x] Meta title/description/OG image global (setting di admin)
- [x] Meta title/description per post (CMS Berita)
- [x] `WebsiteLayout` render meta tags via Inertia `<Head>`

---

## Final ✅
- [x] `php artisan test` — all pass
- [x] `npm run build` — sukses
