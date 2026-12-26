# 🏔️ PANDUAN PEMBUATAN PROJECT — WEBSITE MATEPALA
> **Stack:** Laravel 13 · MySQL · Blade · Tailwind CSS · Livewire (opsional)
> **Tujuan:** Website profil organisasi Mapala (Matepala) dengan dashboard admin

---

## 📋 DAFTAR ISI

1. [Persiapan Lingkungan](#1-persiapan-lingkungan)
2. [Inisialisasi Project Laravel](#2-inisialisasi-project-laravel)
3. [Konfigurasi Database & Environment](#3-konfigurasi-database--environment)
4. [Pembuatan Migration & Model](#4-pembuatan-migration--model)
5. [Seeder & Factory](#5-seeder--factory)
6. [Routing Aplikasi](#6-routing-aplikasi)
7. [Controller — Public](#7-controller--public)
8. [Controller — Admin](#8-controller--admin)
9. [Form Request Validation](#9-form-request-validation)
10. [Views — Layout & Komponen](#10-views--layout--komponen)
11. [Views — Halaman Public](#11-views--halaman-public)
12. [Views — Dashboard Admin](#12-views--dashboard-admin)
13. [Upload File & Storage](#13-upload-file--storage)
14. [Autentikasi Admin](#14-autentikasi-admin)
15. [Middleware & Keamanan](#15-middleware--keamanan)
16. [Optimasi & Finalisasi](#16-optimasi--finalisasi)

---

## 1. PERSIAPAN LINGKUNGAN

### Prompt 1.1 — Cek Kebutuhan System
```
Saya akan membangun project Laravel 13 dengan MySQL. Berikan checklist lengkap 
kebutuhan system yang harus dipenuhi sebelum memulai project, meliputi:
- Versi PHP yang dibutuhkan (beserta ekstensi PHP yang wajib aktif)
- Composer versi berapa
- Node.js dan NPM untuk asset compilation
- MySQL versi minimal
- Tools tambahan yang disarankan (seperti Laragon, XAMPP, atau Docker)
Berikan juga perintah untuk mengecek masing-masing versi di terminal.
```

### Prompt 1.2 — Install Dependencies Global
```
Berikan perintah lengkap untuk menginstall semua tools global yang dibutuhkan 
untuk project Laravel 13, termasuk:
- Composer (cara install di Windows/Linux/Mac)
- Laravel Installer via Composer
- Node.js via NVM (Node Version Manager)
Sertakan perintah verifikasi setelah instalasi.
```

---

## 2. INISIALISASI PROJECT LARAVEL

### Prompt 2.1 — Buat Project Baru
```
Buatkan perintah lengkap untuk membuat project Laravel 13 baru dengan nama "matepala",
kemudian:
1. Masuk ke direktori project
2. Install Tailwind CSS v3 beserta konfigurasinya (tailwind.config.js dan postcss.config.js)
3. Install dependency NPM lainnya yang umum dipakai (alpinejs, dll)
4. Jalankan npm run dev untuk pertama kali
5. Jalankan php artisan serve untuk testing awal
Sertakan juga cara mengkonfigurasi file tailwind.config.js agar path blade template 
ter-scan dengan benar.
```

### Prompt 2.2 — Struktur Folder Project
```
Berikan struktur folder lengkap untuk project Laravel 13 "matepala" yang akan 
memiliki fitur: website publik (home, tentang, divisi, blog, galeri, kegiatan, 
pengurus, kontak) dan dashboard admin (CRUD semua konten).

Tampilkan struktur folder dalam format tree, mencakup:
- app/Http/Controllers/ (pisahkan folder Public/ dan Admin/)
- app/Http/Requests/ (per fitur)
- app/Models/
- resources/views/ (pisahkan folder public/ dan admin/)
- resources/views/components/ (komponen reusable)
- routes/ (web.php yang terorganisir)
- database/migrations/ (urut sesuai relasi)
- database/seeders/
- public/images/ (default images)
- storage/app/public/ (struktur subfolder upload)
```

### Prompt 2.3 — Install Package Tambahan
```
Untuk project Laravel 13 website organisasi, berikan perintah install dan konfigurasi 
awal untuk package-package berikut:
1. spatie/laravel-permission — untuk role & permission admin
2. intervention/image-laravel — untuk resize/optimasi foto upload
3. laravel/breeze — untuk autentikasi (pilih blade stack)
4. spatie/laravel-sluggable — untuk auto-generate slug dari judul
5. yajra/laravel-datatables-oracle — untuk tabel data di admin (opsional)

Untuk setiap package:
- Perintah composer require
- Perintah publish config/migration jika ada
- Konfigurasi minimal di config/ atau AppServiceProvider
```

---

## 3. KONFIGURASI DATABASE & ENVIRONMENT

### Prompt 3.1 — File .env
```
Buatkan konfigurasi file .env lengkap untuk project Laravel 13 "matepala" dengan:
- APP_NAME, APP_URL untuk development (localhost)
- Koneksi database MySQL: DB_DATABASE=matepala_db, DB_USERNAME=root, DB_PASSWORD kosong
- Konfigurasi MAIL untuk fitur kontak (gunakan Mailtrap untuk development)
- Konfigurasi FILESYSTEM_DISK=public untuk upload file
- Session, cache menggunakan file (untuk kemudahan development)
- LOG_LEVEL=debug untuk development
Sertakan juga .env.example yang sudah dibersihkan dari nilai sensitif.
```

### Prompt 3.2 — Buat Database
```
Berikan langkah-langkah membuat database MySQL untuk project matepala:
1. Perintah SQL untuk membuat database dengan charset utf8mb4
2. Cara konfigurasi di config/database.php jika ada penyesuaian
3. Perintah php artisan migrate:fresh untuk testing koneksi awal
4. Cara mengaktifkan strict mode MySQL yang kompatibel dengan Laravel 13
```

---

## 4. PEMBUATAN MIGRATION & MODEL

### Prompt 4.1 — Migration: Tabel Pondasi
```
Buatkan migration Laravel 13 untuk tabel-tabel pondasi berikut, lengkap dengan 
kolom, tipe data, index, dan constraint:

1. Tabel `divisions`
   - id, name (rock_climbing|mountaineering|caving), slug, description (text),
     vision (text), mission (text), cover_image, is_active, timestamps

2. Tabel `periods` (periode kepengurusan)
   - id, name (contoh: "2024/2025"), start_date, end_date, is_active, timestamps
   - Catatan: hanya 1 periode yang boleh is_active=true dalam satu waktu

3. Tabel `organization_profiles`
   - id, key (unique string), value (longText), type (text|image|json), timestamps
   - Digunakan sebagai settings: deskripsi, visi, misi, sejarah, logo, dll

4. Tabel `contacts`
   - id, type (email|phone|address|instagram|facebook|youtube|tiktok),
     label, value, is_active, sort_order, timestamps

Sertakan juga perintah artisan untuk membuat migration dan model sekaligus.
```

### Prompt 4.2 — Migration: Tabel Pengurus
```
Buatkan migration dan model Laravel 13 untuk tabel `members` (pengurus organisasi):

Kolom yang dibutuhkan:
- id
- period_id (foreign key ke periods)
- division_id (foreign key ke divisions, nullable — untuk pengurus inti tanpa divisi)
- name
- position (jabatan, contoh: Ketua Umum, Sekretaris, Koordinator Rock Climbing, dll)
- position_level (enum: 'inti'|'divisi') untuk memisahkan pengurus inti dan divisi
- photo (path file foto)
- student_id (NIM, opsional)
- bio (text, nullable)
- sort_order (integer, untuk urutan tampil)
- is_active (boolean)
- softDeletes
- timestamps

Buat juga Model Member dengan:
- $fillable lengkap
- relationships: belongsTo Period, belongsTo Division
- scope: scopeActive(), scopeByPeriod($periodId), scopeInti(), scopeDivisi()
- accessor untuk photo_url (full URL storage)
- boot() method untuk handle softDelete
```

### Prompt 4.3 — Migration: Tabel Konten Blog & Berita
```
Buatkan migration dan model Laravel 13 untuk sistem blog/berita:

1. Tabel `categories`
   - id, name, slug, description (nullable), color (hex code, untuk badge), 
     sort_order, is_active, timestamps

2. Tabel `posts` (artikel blog dan berita)
   - id
   - category_id (foreign key, nullable)
   - user_id (foreign key ke users — penulis)
   - title
   - slug (unique)
   - excerpt (text, 255 char — untuk preview)
   - content (longText — rich text)
   - thumbnail (path file)
   - status (enum: 'draft'|'published'|'archived')
   - type (enum: 'blog'|'news'|'announcement') — untuk filter
   - published_at (timestamp, nullable)
   - views (integer, default 0)
   - meta_title (nullable, untuk SEO)
   - meta_description (nullable, untuk SEO)
   - softDeletes
   - timestamps

3. Tabel `tags`
   - id, name, slug, timestamps

4. Tabel pivot `post_tag`
   - post_id, tag_id

Buat Model Post dengan:
- $fillable, $casts (published_at sebagai datetime, status as enum)
- relationships: belongsTo Category, belongsTo User, belongsToMany Tag
- scopes: scopePublished(), scopeDraft(), scopeByType()
- accessor: thumbnail_url, reading_time (estimasi menit baca)
- mutator: setTitleAttribute() yang auto-generate slug via Str::slug
- boot() untuk auto-set slug jika kosong
```

### Prompt 4.4 — Migration: Tabel Kegiatan & Galeri
```
Buatkan migration dan model Laravel 13 untuk modul kegiatan dan galeri:

1. Tabel `activities` (kegiatan per divisi)
   - id
   - division_id (foreign key ke divisions, nullable — untuk kegiatan umum)
   - user_id (foreign key ke users)
   - title
   - slug (unique)
   - description (text — singkat)
   - content (longText — detail kegiatan)
   - thumbnail
   - location (varchar, lokasi kegiatan)
   - activity_date (date — tanggal pelaksanaan)
   - activity_date_end (date, nullable — jika multi-hari)
   - participant_count (integer, nullable)
   - status (enum: 'upcoming'|'ongoing'|'completed'|'cancelled')
   - is_featured (boolean — tampil di homepage)
   - softDeletes
   - timestamps

2. Tabel `galleries` (foto-foto)
   - id
   - activity_id (foreign key, nullable — foto bisa tidak terikat kegiatan)
   - division_id (foreign key, nullable)
   - user_id (foreign key ke users)
   - title
   - description (nullable)
   - file_path (path file foto/video)
   - file_type (enum: 'image'|'video')
   - thumbnail_path (untuk video thumbnail, nullable)
   - sort_order
   - is_featured (boolean)
   - softDeletes
   - timestamps

Buat Model Activity dengan:
- relationships: belongsTo Division, belongsTo User, hasMany Gallery
- scopes: scopeUpcoming(), scopeCompleted(), scopeFeatured(), scopeByDivision()
- accessor: thumbnail_url, date_range_label (format tanggal range)

Buat Model Gallery dengan:
- relationships: belongsTo Activity, belongsTo Division, belongsTo User
- accessor: file_url, thumbnail_url
- scope: scopeFeatured(), scopeImages(), scopeByDivision()
```

### Prompt 4.5 — Model Relasi Lengkap
```
Berikan ringkasan lengkap semua relasi antar model untuk project matepala dalam 
format tabel dan diagram teks (ASCII), meliputi:
- User ↔ Post (hasMany/belongsTo)
- User ↔ Activity (hasMany/belongsTo)
- Division ↔ Activity (hasMany/belongsTo)
- Division ↔ Member (hasMany/belongsTo)
- Period ↔ Member (hasMany/belongsTo)
- Post ↔ Tag (belongsToMany)
- Post ↔ Category (belongsTo/hasMany)
- Activity ↔ Gallery (hasMany/belongsTo)
- RecruitmentPeriod ↔ Applicant (hasMany/belongsTo)
- EquipmentCategory ↔ Equipment (hasMany/belongsTo)

Kemudian lengkapi setiap Model dengan method relasi yang belum ada, dan tambahkan 
method helper seperti:
- Division::getActiveMembers() — anggota aktif di periode aktif
- Period::getActive() — static method untuk periode aktif
- Post::getRelated($limit=3) — artikel terkait berdasarkan kategori/tag
```

### Prompt 4.6 — Migration: Tabel Rekrutmen & Inventaris [NEW]
```
Buatkan migration dan model untuk fitur tambahan:

1. Tabel `recruitment_periods`
   - id, name (contoh: "DIKSAR XXIV"), start_date, end_date, 
     is_open (boolean), description (text), banner_image, timestamps

2. Tabel `applicants` (pendaftar)
   - id, recruitment_period_id (foreign key)
   - name, student_id (NIM), email, phone, major, blood_type
   - emergency_contact, health_history (text)
   - files (JSON: foto, kartu mahasiswa, surat kesehatan)
   - status (enum: 'pending'|'interview'|'accepted'|'rejected')
   - notes (internal notes), timestamps

3. Tabel `equipment_categories`
   - id, name, slug, timestamps

4. Tabel `equipments` (inventaris)
   - id, category_id (foreign key)
   - name, code (SKU/Kode Alat), brand, quantity (integer)
   - condition (enum: 'good'|'fair'|'broken')
   - is_lendable (boolean), purchase_date (date, nullable), timestamps
```


---

## 5. SEEDER & FACTORY

### Prompt 5.1 — Seeder Data Awal (Required)
```
Buatkan DatabaseSeeder dan semua seeder yang dibutuhkan untuk project matepala.
Data yang WAJIB di-seed (bukan dummy, ini data real default):

1. `DivisionSeeder` — 3 divisi:
   - Rock Climbing (slug: rock-climbing, deskripsi singkat bidang panjat tebing)
   - Mountaineering (slug: mountaineering, deskripsi pendakian gunung)
   - Caving (slug: caving, deskripsi penelusuran gua)

2. `OrganizationProfileSeeder` — data profil:
   - key: 'org_name', value: 'MATEPALA', type: text
   - key: 'org_description', value: (teks deskripsi organisasi mapala), type: text
   - key: 'org_vision', value: (teks visi), type: text
   - key: 'org_mission', value: (teks misi dalam format JSON array), type: json
   - key: 'org_established', value: '2000', type: text
   - key: 'org_logo', value: '', type: image
   - key: 'org_tagline', value: 'Jelajah Alam, Jaga Jiwa', type: text

3. `ContactSeeder` — data kontak placeholder:
   - email: admin@matepala.org
   - phone: +62-xxx-xxxx-xxxx
   - address: (alamat sekretariat)
   - instagram, facebook, youtube (value placeholder)

4. `AdminUserSeeder` — 1 akun admin:
   - name: Administrator, email: admin@matepala.org, 
   - password: Admin@1234 (wajib di-hash dengan Hash::make)
   - assign role 'super-admin' via Spatie Permission

5. `RolePermissionSeeder` — roles dan permissions:
   - Roles: super-admin, admin, editor
   - Permissions: manage-posts, manage-activities, manage-gallery, 
     manage-members, manage-settings, manage-users
   - Super-admin: semua permission
   - Admin: semua kecuali manage-users dan manage-settings
   - Editor: manage-posts, manage-activities, manage-gallery

Buat juga `PeriodSeeder` — 1 periode aktif dengan nama tahun sekarang.
Pastikan DatabaseSeeder memanggil semua seeder dalam urutan yang benar (hindari 
foreign key error).
```

### Prompt 5.2 — Factory Data Dummy
```
Buatkan Factory untuk testing dan development project matepala:

1. `PostFactory` — generate 20 artikel dummy:
   - title: gunakan Faker->sentence(6)
   - slug: auto dari title
   - content: Faker->paragraphs(5, true) — minimal 5 paragraf
   - status: random antara published (70%) dan draft (30%)
   - published_at: jika published, random date 1 tahun terakhir
   - type: random antara blog dan news
   - views: Faker->numberBetween(0, 500)

2. `ActivityFactory` — generate 15 kegiatan dummy:
   - division_id: random dari 3 divisi yang ada
   - activity_date: random dalam 2 tahun terakhir dan 6 bulan ke depan
   - status: sesuaikan dengan tanggal (jika lampau = completed, masa depan = upcoming)
   - participant_count: Faker->numberBetween(5, 50)

3. `GalleryFactory` — generate 30 foto dummy:
   - gunakan placeholder image dari https://picsum.photos/800/600
   - 70% terikat ke activity, 30% standalone per divisi

4. `MemberFactory` — generate 25 pengurus dummy:
   - 10 pengurus inti (division_id null)
   - 15 pengurus divisi (masing-masing 5 per divisi)
   - photo: gunakan avatar placeholder dari https://i.pravatar.cc/300

Buat juga `DatabaseTestSeeder` yang memanggil semua factory di atas untuk 
keperluan development. Jangan masukkan ke DatabaseSeeder utama.
```

---

## 6. ROUTING APLIKASI

### Prompt 6.1 — Route Public
```
Buatkan konfigurasi routes/web.php untuk halaman public website matepala.
Gunakan route naming yang konsisten dan deskriptif.

Daftar route public yang dibutuhkan:
- GET /                          → home (HomeController@index)  [name: home]
- GET /tentang                   → about (PageController@about) [name: about]
- GET /divisi                    → list divisi (DivisionController@index) [name: division.index]
- GET /divisi/{slug}             → detail divisi (DivisionController@show) [name: division.show]
- GET /kegiatan                  → semua kegiatan (ActivityController@index) [name: activity.index]
- GET /kegiatan/{slug}           → detail kegiatan (ActivityController@show) [name: activity.show]
- GET /blog                      → list blog (BlogController@index) [name: blog.index]
- GET /blog/{slug}               → detail artikel (BlogController@show) [name: blog.show]
- GET /galeri                    → galeri foto (GalleryController@index) [name: gallery.index]
- GET /pengurus                  → struktur pengurus (MemberController@index) [name: member.index]
- GET /kontak                    → halaman kontak (ContactController@index) [name: contact.index]
- POST /kontak/kirim             → kirim pesan (ContactController@send) [name: contact.send]

Gunakan Route::group dengan prefix dan namespace yang sesuai untuk Controller Public.
Tambahkan middleware throttle:60,1 untuk route POST kontak.
```

### Prompt 6.2 — Route Admin
```
Buatkan konfigurasi route admin untuk dashboard matepala dalam file routes/web.php
(atau routes/admin.php yang di-require dari web.php).

Semua route admin harus:
- Prefix: /admin
- Middleware: auth, role:super-admin|admin|editor (Spatie Permission)
- Namespace: App\Http\Controllers\Admin

Daftar route admin (gunakan Route::resource dimana memungkinkan):
1. GET /admin                    → dashboard (DashboardController@index) [name: admin.dashboard]
2. Resource /admin/posts         → PostController (index,create,store,edit,update,destroy)
3. Resource /admin/activities    → ActivityController
4. Resource /admin/gallery       → GalleryController (index,create,store,destroy — tanpa edit/update show)
5. Resource /admin/members       → MemberController
6. Resource /admin/periods       → PeriodController (index,create,store,edit,update — tanpa show/destroy)
7. Resource /admin/categories    → CategoryController
8. Resource /admin/divisions     → DivisionController (index,edit,update — tanpa create/store/destroy)
9. GET /admin/settings           → SettingsController@index [name: admin.settings.index]
10. PUT /admin/settings          → SettingsController@update [name: admin.settings.update]
11. Resource /admin/contacts     → ContactController
12. GET /admin/users             → UserController@index [hanya super-admin]
13. PUT /admin/periods/{id}/activate → PeriodController@activate [name: admin.periods.activate]

Tambahkan route untuk:
- POST /admin/gallery/bulk-delete → GalleryController@bulkDelete
- POST /admin/upload/image        → UploadController@image (untuk rich text editor)
```

---

## 7. CONTROLLER — PUBLIC

### Prompt 7.1 — HomeController
```
Buatkan HomeController.php di app/Http/Controllers/Public/ untuk project matepala.

Method index() harus mengembalikan view 'public.home' dengan data:
- $featuredActivities: 6 kegiatan terbaru yang is_featured=true atau terbaru, 
  eager load division, status published/completed
- $latestPosts: 3 artikel terbaru yang published, eager load category
- $divisions: semua 3 divisi yang aktif
- $stats: array berisi ['total_activities', 'total_members', 'years_active', 'total_divisi']
  (hitung dari database, bukan hardcode)
- $heroSlider: ambil dari organization_profiles key 'hero_slides' (JSON)
- $latestGalleries: 8 foto featured atau terbaru

Sertakan juga method untuk increment views pada artikel (bisa via event/job 
agar tidak blocking).
```

### Prompt 7.2 — BlogController (Public)
```
Buatkan BlogController.php di app/Http/Controllers/Public/ untuk project matepala.

Dibutuhkan method:
1. index()
   - Ambil semua post yang published, paginate 9 per halaman
   - Filter opsional via request: ?category=slug, ?tag=slug, ?type=blog|news, ?search=keyword
   - Eager load: category, tags, user (author)
   - Data tambahan: $categories (untuk sidebar filter), $popularPosts (3 terbanyak views)
   - Return view 'public.blog.index'

2. show($slug)
   - Cari post by slug, hanya yang published
   - Jika tidak ditemukan: abort(404) dengan pesan custom
   - Increment views (gunakan DB::increment atau event)
   - Data: $post (with category, tags, user), $relatedPosts (3 artikel related by category)
   - Return view 'public.blog.show'

Tambahkan SEO meta data (title, description) ke setiap view menggunakan 
@section('meta_title') dan @section('meta_description') yang bisa di-override 
di layout.
```

### Prompt 7.3 — Controller Public Lainnya
```
Buatkan controller-controller berikut di app/Http/Controllers/Public/ untuk 
project matepala. Setiap controller harus ringkas dan efisien:

1. DivisionController
   - index(): semua divisi aktif + statistik kegiatan per divisi
   - show($slug): detail divisi, kegiatan terbaru divisi (6), galeri divisi (12),
     pengurus divisi aktif (dari periode aktif)

2. ActivityController
   - index(): semua kegiatan paginate 9, filter by division, status, year
     Data tambahan: divisions untuk filter sidebar
   - show($slug): detail kegiatan + galleries terkait + kegiatan serupa (same division)

3. GalleryController
   - index(): semua gallery paginate 24, filter by division_id, activity_id
     Gunakan format grid, return JSON jika request()->ajax() untuk infinite scroll

4. MemberController
   - index(): pengurus dari periode aktif, dikelompokkan (pengurus inti dulu, 
     lalu per divisi), eager load division, period

5. ContactController
   - index(): data kontak dari tabel contacts, return view
   - send(Request $request): validasi + kirim email notifikasi ke admin
     (gunakan Mail facade, queue jika memungkinkan)
     Kembalikan redirect back dengan flash message sukses/gagal

Untuk setiap controller, gunakan eager loading yang tepat untuk menghindari 
N+1 query problem.

### Prompt 7.4 — RecruitmentController (Public) [NEW]
```
Buatkan RecruitmentController.php (Public):
- index(): tampilkan info rekrutmen yang sedang aktif (is_open=true). Jika tidak ada, 
  tampilkan pesan "Pendaftaran Belum Dibuka".
- store(ContactRequest $request): simpan data pendaftar, upload berkas ke 
  folder storage/app/public/recruitment/applicants/, set status 'pending'.
- success(): halaman terima kasih setelah mendaftar.
```


---

## 8. CONTROLLER — ADMIN

### Prompt 8.1 — DashboardController Admin
```
Buatkan Admin\DashboardController.php untuk project matepala.

Method index() harus menampilkan widget statistik berupa:
- Total post: semua, published, draft
- Total kegiatan: semua, upcoming, completed
- Total galeri
- Total anggota/pengurus aktif
- Aktivitas terbaru: 5 post terbaru dibuat (dengan status badge)
- 5 kegiatan upcoming terdekat
- Grafik data: post per bulan (12 bulan terakhir) — return sebagai JSON untuk 
  dirender dengan Chart.js di frontend
- Informasi periode aktif: nama periode, jumlah pengurus terdaftar
- Shortcut menu: tombol cepat ke create post, create activity, upload gallery

Gunakan Eloquent yang efisien, hindari query berlebih. Pertimbangkan 
menggunakan Cache::remember() dengan TTL 5 menit untuk data statistik 
yang tidak perlu real-time.
```

### Prompt 8.2 — Admin PostController
```
Buatkan Admin\PostController.php (full CRUD) untuk project matepala.

Implementasikan method:
1. index()
   - Tampilkan semua post dengan pagination 15
   - Filter: status, type, category, search by title
   - Eager load: category, user
   - Support soft-deleted posts dengan tab "Sampah"
   - Return view 'admin.posts.index'

2. create()
   - Data: $categories, $tags, $divisions (untuk filter)
   - Return view 'admin.posts.create'

3. store(StorePostRequest $request)
   - Simpan post baru
   - Handle upload thumbnail: validasi, resize ke max 1200x630px via Intervention Image,
     simpan ke storage/app/public/posts/thumbnails/
   - Handle tags: sync ke pivot table (buat tag baru jika belum ada)
   - Set published_at jika status = published dan published_at belum diset
   - Return redirect ke index dengan flash 'success'

4. edit(Post $post)
   - Data: $post (with tags), $categories, $tags (all, untuk multi-select)
   - Return view 'admin.posts.edit'

5. update(UpdatePostRequest $request, Post $post)
   - Update post, handle thumbnail baru (hapus file lama jika diganti)
   - Sync tags
   - Return redirect ke index dengan flash 'success'

6. destroy(Post $post)
   - Soft delete
   - Return redirect dengan flash 'success'

7. restore($id) — opsional
   - Restore dari soft delete

Tambahkan method toggleStatus(Post $post) untuk toggle published/draft via AJAX,
return JSON response {status: 'success', new_status: '...'}.
```

### Prompt 8.3 — Admin ActivityController & GalleryController
```
Buatkan Admin\ActivityController.php dan Admin\GalleryController.php untuk 
project matepala.

=== ActivityController ===
Method: index, create, store, edit, update, destroy (soft delete)

store()/update() khusus:
- Handle upload thumbnail sama seperti PostController (resize ke 800x450px)
- Validasi: activity_date_end harus >= activity_date jika diisi
- Auto-set status berdasarkan tanggal: 
  jika activity_date > today → upcoming
  jika activity_date <= today dan activity_date_end >= today → ongoing
  jika activity_date_end < today (atau single day sudah lewat) → completed

=== GalleryController ===
Method: index, create, store, destroy (tanpa edit/update/show)

store() khusus — support MULTIPLE file upload sekaligus:
- Input: files[] (multiple), title, division_id (nullable), activity_id (nullable)
- Loop setiap file yang diupload:
  - Validasi: hanya jpg, jpeg, png, webp, max 5MB per file
  - Generate nama file unik: Str::uuid() + extension
  - Resize ke max 1920x1080 dengan tetap menjaga aspect ratio
  - Buat thumbnail 400x300px untuk preview grid
  - Simpan ke storage/app/public/gallery/ dan storage/app/public/gallery/thumbnails/
  - Simpan record ke database
- Return redirect dengan pesan "X foto berhasil diupload"

Tambahkan method bulkDelete(Request $request):
- Terima array ids[]
- Delete file fisik dari storage sebelum hapus record
- Soft delete semua record yang dipilih
- Return JSON response untuk AJAX call
```

### Prompt 8.4 — Admin MemberController & PeriodController
```
Buatkan Admin\MemberController.php dan Admin\PeriodController.php untuk 
project matepala. Ini adalah fitur kunci untuk manajemen kepengurusan.

=== MemberController ===
Method: index, create, store, edit, update, destroy

index():
- Tampilkan pengurus dari semua periode, dengan filter by period_id dan division_id
- Default tampilkan periode aktif
- Group by position_level (inti dulu, lalu divisi)

store()/update():
- Handle upload foto: resize ke 400x400px (square crop), format jpg
- Simpan ke storage/app/public/members/

=== PeriodController ===
Method: index, create, store, edit, update (tanpa destroy)

index():
- List semua periode, tandai yang aktif dengan badge
- Tampilkan jumlah pengurus per periode

activate($id) — method kunci:
- Set periode yang dipilih menjadi is_active=true
- Set semua periode lain menjadi is_active=false
- PENTING: Gunakan DB::transaction() untuk atomicity
- Return redirect dengan pesan konfirmasi
- Tambahkan konfirmasi di frontend: "Aktivasi periode ini akan menonaktifkan 
  periode sebelumnya. Yakin?"

Tambahkan fitur "Duplikat Periode": copy semua anggota dari periode lama ke 
periode baru sebagai titik awal, dengan method duplicateMembers($fromPeriodId, $toPeriodId).
```

### Prompt 8.5 — Admin SettingsController
```
Buatkan Admin\SettingsController.php untuk mengelola profil organisasi matepala.

index():
- Ambil semua data dari tabel organization_profiles, ubah ke key-value array
- Ambil semua contacts
- Return view 'admin.settings.index' dengan semua data profil dan kontak

update(Request $request):
- Validasi semua field: nama organisasi wajib, logo opsional (image, max 2MB),
  visi dan misi wajib diisi
- Handle upload logo baru: simpan ke storage/app/public/org/, hapus yang lama
- Loop semua data yang dikirim, update atau create di tabel organization_profiles
- Mission disimpan sebagai JSON array (textarea dengan pemisah newline, 
  pecah per baris saat menyimpan)
- Setelah update: Cache::forget('org_profile') — clear cache profil
- Return redirect dengan flash 'success'

Tambahkan helper method private getProfile() yang mengambil semua setting dari 
cache atau database, untuk digunakan di seluruh aplikasi.

Buat juga Facade atau Helper function global profile($key, $default=null) yang 
bisa dipanggil dari mana saja termasuk dari Blade view:
contoh: profile('org_name') → "MATEPALA"
```

### Prompt 8.6 — Admin Recruitment & Inventory Controller [NEW]
```
Buatkan controller admin untuk fitur tambahan:

=== RecruitmentController (Admin) ===
- index(): list pendaftar dengan filter per periode dan status.
- show($id): detail data pendaftar dan link download berkas.
- updateStatus(Request $request, $id): ubah status pendaftar.
- Resource `periods`: CRUD periode rekrutmen.

=== InventoryController (Admin) ===
- index(): list alat dengan filter kategori dan kondisi.
- CRUD Equipment: tambah, edit, hapus data alat.
- CRUD Category: manajemen kategori alat.
```


---

## 9. FORM REQUEST VALIDATION

### Prompt 9.1 — Semua Form Request
```
Buatkan semua class FormRequest untuk project matepala di folder app/Http/Requests/.
Organisasikan ke subfolder Admin/ dan Public/.

=== Admin/StorePostRequest & Admin/UpdatePostRequest ===
Rules:
- title: required, string, max:255 | + unique:posts,title pada store
- content: required, string, min:100
- category_id: nullable, exists:categories,id
- thumbnail: required pada store / nullable pada update, image, mimes:jpg,jpeg,png,webp, max:2048
- status: required, in:draft,published,archived
- type: required, in:blog,news,announcement
- tags: nullable, array
- tags.*: string, max:50
- published_at: nullable, date
- meta_title: nullable, string, max:60
- meta_description: nullable, string, max:160

=== Admin/StoreActivityRequest & Admin/UpdateActivityRequest ===
Rules:
- title: required, string, max:255
- division_id: nullable, exists:divisions,id
- description: required, string, max:500
- content: required, string, min:50
- thumbnail: image, max:2048 (required pada store)
- location: required, string, max:255
- activity_date: required, date
- activity_date_end: nullable, date, after_or_equal:activity_date
- participant_count: nullable, integer, min:1, max:9999
- status: required, in:upcoming,ongoing,completed,cancelled
- is_featured: boolean

=== Admin/StoreMemberRequest & Admin/UpdateMemberRequest ===
Rules:
- period_id: required, exists:periods,id
- division_id: nullable, exists:divisions,id
- name: required, string, max:255
- position: required, string, max:100
- position_level: required, in:inti,divisi
- photo: image, max:2048 (required pada store)
- student_id: nullable, string, max:20
- bio: nullable, string, max:500
- sort_order: integer, min:0

=== Public/ContactRequest ===
Rules:
- name: required, string, max:100
- email: required, email, max:100
- subject: required, string, max:200
- message: required, string, min:20, max:1000
- Tambahkan honeypot field (invisible) untuk anti-spam

=== Public/ApplicantRequest [NEW] ===
- recruitment_period_id: required
- name, student_id, email, phone: required
- files.*: required, file, mimes:pdf,jpg,png, max:5120

Untuk semua Request, override messages() dan attributes() untuk pesan error dalam 
Bahasa Indonesia.
```


---

## 10. VIEWS — LAYOUT & KOMPONEN

### Prompt 10.1 — Layout Public
```
Buatkan file resources/views/public/layouts/app.blade.php sebagai layout utama 
website publik matepala.

Layout harus memiliki:
- <!DOCTYPE html> dengan lang="id"
- <head>: meta charset, viewport, @yield('meta_title') dengan fallback ke nama org,
  @yield('meta_description'), canonical URL, Open Graph tags (og:title, og:image, og:url),
  favicon, Tailwind CSS (dari CDN atau mix/vite), @stack('styles')
- <header>: 
  - Navbar responsif dengan logo (dari organization_profiles) dan nama organisasi
  - Menu navigasi: Beranda, Tentang, Divisi (dropdown: 3 divisi), Kegiatan, Blog, 
    Galeri, Pengurus, Kontak
  - Hamburger menu untuk mobile
  - Warna tema: dominan hijau tua (green-800) atau biru tua sesuai karakter mapala
- <main>: @yield('content')
- <footer>:
  - Logo dan deskripsi singkat organisasi
  - Menu quick links
  - Data kontak (email, phone, address dari tabel contacts)
  - Social media icons dengan link
  - Copyright dengan tahun otomatis
- @stack('scripts')

Gunakan Alpine.js untuk toggle mobile menu dan dropdown.
Semua data (nama org, kontak, logo) harus dari database via View Composer, 
bukan hardcode.

Tambahkan juga file resources/views/public/layouts/partials/_flash_message.blade.php
untuk menampilkan session flash success/error.
```

### Prompt 10.2 — View Composer & Service Provider
```
Buatkan View Composer untuk project matepala agar data global tersedia di semua view.

1. Buat app/View/Composers/PublicLayoutComposer.php:
   - Inject data ke semua view 'public.*'
   - Data yang disediakan:
     - $navDivisions: semua divisi aktif (untuk dropdown navbar)
     - $footerContacts: kontak aktif untuk footer
     - $orgProfile: semua setting dari organization_profiles (cached 1 jam)
     - $footerLatestPosts: 3 post terbaru untuk widget footer

2. Buat app/View/Composers/AdminLayoutComposer.php:
   - Inject ke semua view 'admin.*'
   - Data: $adminUser (auth user dengan role), $pendingNotif (notif yang belum dibaca)

3. Daftarkan keduanya di app/Providers/AppServiceProvider.php dalam method boot():
   - View::composer('public.*', PublicLayoutComposer::class)
   - View::composer('admin.*', AdminLayoutComposer::class)

4. Buat Helper function di app/helpers.php:
   - function profile($key, $default = null): ambil setting dari cache
   - function active_period(): return periode aktif
   - Daftarkan di composer.json autoload.files
```

### Prompt 10.3 — Komponen Blade Reusable
```
Buatkan komponen-komponen Blade reusable berikut di resources/views/components/ 
untuk project matepala:

1. <x-card-post :post="$post" /> 
   - Menampilkan card artikel: thumbnail, kategori badge, judul, excerpt, 
     tanggal, penulis, tombol baca
   - Memiliki variant: 'horizontal' (default) dan 'vertical'

2. <x-card-activity :activity="$activity" />
   - Card kegiatan: thumbnail, badge divisi (warna sesuai divisi), judul, 
     lokasi, tanggal, status badge (color-coded), tombol detail

3. <x-card-member :member="$member" />
   - Card pengurus: foto (circle crop), nama, jabatan, divisi

4. <x-gallery-item :gallery="$gallery" />
   - Item galeri untuk grid: thumbnail dengan overlay title saat hover,
     lightbox trigger menggunakan data attribute

5. <x-division-badge :division="$division" />
   - Badge kecil dengan ikon dan nama divisi, warna berbeda per divisi:
     rock-climbing: merah, mountaineering: hijau, caving: oranye

6. <x-breadcrumb :items="$items" />
   - Breadcrumb navigasi, $items adalah array [['label'=>'', 'url'=>'']]
   - Item terakhir tanpa link (current page)

7. <x-pagination :paginator="$data" />
   - Wrapper pagination Tailwind CSS

8. <x-empty-state :message="$message" :icon="$icon" />
   - Tampilan ketika data kosong, dengan ikon dan pesan

Untuk setiap komponen, buat file PHP class-nya jika butuh logic,
atau gunakan anonymous component jika hanya template.
```

### Prompt 10.4 — Layout Admin
```
Buatkan file resources/views/admin/layouts/app.blade.php sebagai layout dashboard 
admin matepala.

Layout dashboard harus mencakup:
- Sidebar navigasi (collapsible):
  - Logo dan nama "Matepala Admin"
  - Menu dengan ikon (gunakan Heroicons inline SVG atau Font Awesome CDN):
    * Dashboard (ikon chart)
    * Konten: Posts, Kegiatan, Galeri, Kategori
    * Organisasi: Pengurus, Periode, Divisi
    * Pengaturan: Profil & Kontak
    * (Hanya super-admin) Pengguna
  - Active state berdasarkan current route
  - Nama dan avatar user yang login di bagian bawah sidebar
  - Tombol logout
- Top bar:
  - Tombol toggle sidebar (mobile)
  - Breadcrumb halaman
  - Notifikasi dropdown (opsional)
  - User profile dropdown (edit profil, logout)
- Main content: @yield('content') dengan padding yang cukup
- Footer admin: versi app, copyright

Gunakan Tailwind CSS, Alpine.js untuk toggle sidebar dan dropdown.
Sidebar responsif: di mobile jadi overlay, di desktop jadi fixed sidebar.
Warna tema admin: slate/gray yang clean dan profesional.

Sertakan juga partial:
- admin/layouts/partials/_sidebar.blade.php
- admin/layouts/partials/_topbar.blade.php
- admin/layouts/partials/_flash_alert.blade.php (untuk success/error flash)
```

---

## 11. VIEWS — HALAMAN PUBLIC

### Prompt 11.1 — Halaman Home
```
Buatkan resources/views/public/home.blade.php yang extends layout public 
untuk website matepala.

Seksi-seksi yang harus ada (urutan dari atas ke bawah):
1. Hero Section
   - Background: foto alam/gunung (dari setting atau CSS gradient hijau-biru gelap)
   - Judul besar nama organisasi + tagline
   - Tombol CTA: "Lihat Kegiatan" dan "Tentang Kami"
   - Overlay gelap semi-transparan

2. Stats Bar
   - 4 angka statistik: Total Kegiatan, Anggota Aktif, Tahun Berdiri, Jumlah Divisi
   - Background hijau tua, teks putih, layout horizontal

3. Tentang Kami (ringkas)
   - Foto + teks deskripsi singkat organisasi
   - Tombol "Selengkapnya →"

4. 3 Divisi
   - 3 kartu divisi dengan ikon masing-masing (🧗 panjat, 🏔️ mountaineering, 🪨 caving)
   - Deskripsi singkat + link ke halaman divisi

5. Kegiatan Terbaru
   - Grid 3 kolom, tampilkan $featuredActivities
   - Heading + tombol "Lihat Semua Kegiatan"
   - Gunakan komponen <x-card-activity>

6. Berita & Blog Terbaru
   - 3 artikel terbaru horizontal card
   - Gunakan komponen <x-card-post>
   - Heading + tombol "Baca Semua Berita"

7. Galeri Kilasan
   - Masonry grid atau uniform grid 4 kolom, 8 foto
   - Hover effect + lightbox trigger
   - Tombol "Lihat Galeri Lengkap"

8. CTA Join / Kontak
   - Banner CTA dengan background warna solid
   - Teks ajakan bergabung + tombol "Hubungi Kami"

Semua data dari variabel $featuredActivities, $latestPosts, $divisions, 
$stats, $latestGalleries yang sudah disiapkan di controller.
```

### Prompt 11.2 — Halaman Blog & Detail Post
```
Buatkan dua view untuk modul blog:

=== resources/views/public/blog/index.blade.php ===
- Breadcrumb: Beranda > Blog
- Heading halaman + deskripsi singkat
- Layout: konten utama (3/4) + sidebar (1/4)
- Konten utama:
  * Filter bar: semua | blog | berita | pengumuman (tab atau dropdown)
  * Grid artikel menggunakan <x-card-post>
  * Pagination
- Sidebar:
  * Search box (form GET dengan ?search=)
  * Kategori dengan jumlah artikel
  * Artikel populer (3 artikel terbanyak views)
  * Tags cloud

=== resources/views/public/blog/show.blade.php ===
- Breadcrumb: Beranda > Blog > [judul]
- Header artikel: thumbnail full-width, kategori badge, judul H1, 
  meta (penulis, tanggal, views), tags
- Konten artikel: render {!! $post->content !!} dengan styling prosa Tailwind
  (gunakan class prose dari @tailwindcss/typography jika tersedia, atau custom CSS)
- Share button: WhatsApp, Facebook, Twitter/X, Copy Link (gunakan Alpine.js)
- Artikel terkait: 3 kartu di bawah
- @section('meta_title') dan @section('meta_description') menggunakan data SEO post

Tambahkan structured data JSON-LD untuk SEO (Article schema) di @push('scripts').
```

### Prompt 11.3 — Halaman Divisi & Kegiatan
```
Buatkan view untuk halaman divisi dan kegiatan:

=== resources/views/public/divisions/show.blade.php ===
- Hero dengan background sesuai warna divisi + nama divisi
- Tab navigasi: Tentang | Kegiatan | Galeri | Pengurus
  (gunakan Alpine.js x-data dan x-show untuk switching tab tanpa reload)
- Tab Tentang: visi misi divisi, deskripsi panjang
- Tab Kegiatan: grid kegiatan terbaru divisi menggunakan <x-card-activity>
- Tab Galeri: grid foto divisi, link ke galeri lengkap
- Tab Pengurus: grid card pengurus divisi aktif menggunakan <x-card-member>

=== resources/views/public/activities/index.blade.php ===
- Filter: semua divisi (pill/chip buttons), status (upcoming/completed), tahun
- Grid 3 kolom kegiatan dengan <x-card-activity>
- Empty state jika tidak ada hasil filter

=== resources/views/public/activities/show.blade.php ===
- Header: thumbnail hero, breadcrumb, badge divisi, badge status
- Info bar: tanggal, lokasi, jumlah peserta
- Konten detail kegiatan
- Galeri kegiatan: grid foto-foto dari kegiatan ini (dengan lightbox)
- Kegiatan serupa dari divisi yang sama (3 kartu)

=== resources/views/public/recruitment/index.blade.php [NEW] ===
- Hero banner periode rekrutmen.
- Form pendaftaran dengan layout clean.
- Section FAQ tentang rekrutmen/Diksar.
```


---

## 12. VIEWS — DASHBOARD ADMIN

### Prompt 12.1 — Admin Dashboard & Post Index
```
Buatkan view untuk halaman utama admin:

=== resources/views/admin/dashboard.blade.php ===
- Grid kartu statistik: Total Post, Kegiatan, Galeri, Pengurus (masing-masing 
  dengan ikon, angka besar, dan subtitle)
- Tabel "Aktivitas Terbaru": 5 post/activity terbaru dengan kolom judul, type, 
  status badge, tanggal, action (edit/delete)
- Widget "Kegiatan Upcoming": list 5 kegiatan upcoming terdekat dengan tanggal 
  dan divisi
- Chart bar: post per bulan (12 bulan) — gunakan Chart.js, data dari controller

=== resources/views/admin/posts/index.blade.php ===
- Heading + tombol "Tambah Post"
- Filter bar: tab (Semua | Published | Draft | Sampah), search input, 
  filter kategori (dropdown)
- Tabel data:
  * Kolom: Thumbnail(kecil), Judul, Kategori, Type, Status(badge), 
    Penulis, Tanggal, Aksi
  * Aksi: Edit (icon), Toggle Status (icon switch), Delete (icon, confirm modal)
- Pagination
- Bulk action: checkbox tiap baris + "Hapus Terpilih" (opsional)
```

### Prompt 12.2 — Form Post Create/Edit & Upload
```
Buatkan view form artikel untuk admin:

=== resources/views/admin/posts/create.blade.php === (dan edit.blade.php)
Layout dua kolom:
- Kolom kiri (3/4 lebar):
  * Input judul (text, large)
  * Rich Text Editor (gunakan TinyMCE atau Quill — sertakan CDN dan inisialisasi JS)
    Target textarea: content
  * Input excerpt (textarea, max 255 char dengan counter)

- Kolom kanan (1/4 lebar) — sidebar form:
  * Card "Publish": dropdown status, input tanggal published_at (datepicker), 
    tombol "Simpan Draft" dan "Publish"
  * Card "Kategori": radio buttons
  * Card "Tags": input multi-tag (bisa ketik baru atau pilih existing)
    Implementasi: gunakan simple input dengan pemisah koma, atau plugin tag input
  * Card "Thumbnail": drag & drop / click to upload, preview gambar yang dipilih
  * Card "SEO": input meta_title dan meta_description dengan counter karakter
    (60 char untuk title, 160 untuk description)

Tambahkan preview thumbnail sebelum upload menggunakan FileReader API (Alpine.js).
Konfirmasi saat user meninggalkan halaman dengan perubahan belum disimpan (beforeunload event).
```

### Prompt 12.3 — Admin Galeri & Pengurus
```
Buatkan view untuk manajemen galeri dan pengurus:

=== resources/views/admin/gallery/index.blade.php ===
- Heading + tombol "Upload Foto"
- Filter: semua | per divisi | per kegiatan
- Grid foto (responsive: 2/3/4/5 kolom tergantung screen)
  Setiap foto: thumbnail, checkbox untuk bulk action, tombol hapus (hover)
- Bulk delete: muncul action bar saat ada yang dicentang
  "X foto dipilih — [Hapus Terpilih]"
- Upload modal/page: form dengan dropzone untuk MULTIPLE file sekaligus,
  progress bar per file, preview sebelum upload

=== resources/views/admin/members/index.blade.php ===
- Header: "Pengurus — Periode [nama periode aktif]"
- Filter periode (dropdown)
- Layout: tampilkan pengurus dikelompokkan:
  * Seksi "Pengurus Inti" (position_level = inti)
  * Seksi per divisi: "Rock Climbing", "Mountaineering", "Caving"
- Setiap kelompok: tabel dengan kolom foto(kecil), nama, jabatan, aksi (edit, delete)
- Tombol "Tambah Pengurus", "Ganti Periode Aktif"

=== resources/views/admin/periods/index.blade.php ===
- List semua periode dalam format tabel
- Kolom: Nama Periode, Rentang Tanggal, Jumlah Pengurus, Status (Active badge), Aksi
- Aksi: Edit, Aktifkan (tombol dengan konfirmasi modal)
- Tombol "Tambah Periode Baru"
- Modal konfirmasi aktivasi dengan teks peringatan

=== Admin Recruitment & Inventory Views [NEW] ===
- resources/views/admin/recruitment/index.blade.php (Table pendaftar & status badge).
- resources/views/admin/inventory/index.blade.php (Grid/Table alat dengan indikator kondisi).
```


---

## 13. UPLOAD FILE & STORAGE

### Prompt 13.1 — Konfigurasi Storage & Helper Upload
```
Buatkan sistem manajemen file upload yang terorganisir untuk project matepala.

1. Konfigurasi storage link:
   - Jalankan php artisan storage:link
   - Pastikan FILESYSTEM_DISK=public di .env

2. Buat app/Services/ImageUploadService.php:
   Sebuah service class dengan method:
   
   - upload(UploadedFile $file, string $folder, array $options = []): string
     * Validasi file (mime type, size — throw custom exception jika invalid)
     * Generate nama unik: Str::uuid() + '.' + extension
     * Resize menggunakan Intervention Image sesuai $options['width'], $options['height']
     * Jika $options['crop'] = true, crop ke exact size (untuk foto profil)
     * Jika $options['crop'] = false (default), resize dengan aspect ratio terjaga
     * Simpan ke storage/app/public/{$folder}/
     * Return path relatif dari storage (untuk disimpan ke database)
   
   - generateThumbnail(string $sourcePath, string $thumbFolder, int $w=400, int $h=300): string
     * Baca file dari storage path
     * Resize/crop ke ukuran thumbnail
     * Simpan ke storage/app/public/{$thumbFolder}/
     * Return path thumbnail
   
   - delete(string $path): bool
     * Hapus file dari storage jika ada
     * Return true jika berhasil, false jika file tidak ditemukan
   
   - deleteWithThumbnail(string $path, string $thumbPath): void
     * Hapus dua file sekaligus

3. Buat Blade directive atau helper untuk URL:
   function storage_url(string $path): string — shortcut ke Storage::url($path)
   Bisa juga buat custom Blade directive @storageUrl($path) di AppServiceProvider

4. Tambahkan validasi MIME type yang ketat di .env atau config:
   Daftar ekstensi yang diizinkan: jpg, jpeg, png, webp (untuk gambar)
```

---

## 14. AUTENTIKASI ADMIN

### Prompt 14.1 — Setup Autentikasi dengan Breeze
```
Buatkan setup autentikasi admin untuk project matepala menggunakan Laravel Breeze.

Langkah-langkah:
1. Install Laravel Breeze (php artisan breeze:install blade)
2. Modifikasi halaman login agar sesuai tema matepala:
   - resources/views/auth/login.blade.php: desain ulang dengan branding matepala
   - Logo organisasi di tengah form
   - Background: foto alam atau warna tema
   - Form: email, password, remember me, tombol login
   - Hilangkan link register (admin tidak bisa daftar sendiri)

3. Disable route register:
   - Hapus atau comment Route::get('/register', ...) dari routes
   - Tambahkan middleware auth ke semua route admin

4. Redirect setelah login ke /admin (bukan /dashboard default Breeze)
   - Edit app/Http/Controllers/Auth/AuthenticatedSessionController.php
   - Atau override di RouteServiceProvider: const HOME = '/admin'

5. Buat middleware untuk cek role:
   - Middleware sudah tersedia via Spatie Permission: role:super-admin|admin
   - Daftarkan alias di bootstrap/app.php atau Kernel.php

6. Buat halaman admin/profile.blade.php untuk edit profil admin:
   - Update nama, email
   - Ganti password (current password + new password + confirm)
   - Upload avatar admin

Sertakan juga: redirect ke /admin/login jika belum auth, bukan ke /login.
Sesuaikan guard jika perlu.
```

---

## 15. MIDDLEWARE & KEAMANAN

### Prompt 15.1 — Keamanan Aplikasi
```
Implementasikan langkah-langkah keamanan untuk project Laravel 13 matepala:

1. CSRF Protection:
   - Pastikan semua form menggunakan @csrf
   - Tambahkan X-CSRF-TOKEN untuk AJAX request (meta tag di layout)

2. Rate Limiting:
   - Route kontak publik: throttle 5 request per menit per IP
   - Route login admin: throttle 5 percobaan per menit (sudah ada di Breeze)
   - Tambahkan custom throttle response dalam Bahasa Indonesia

3. Input Sanitization:
   - Pastikan semua output menggunakan {{ }} (auto-escape) bukan {!! !!}
   - Pengecualian: konten rich text post/activity yang sudah divalidasi
   - Buat Trait Sanitizable untuk Model yang mengandung HTML content

4. File Upload Security:
   - Validasi MIME type di server (bukan hanya ekstensi)
   - Pastikan file upload disimpan di luar public/ (via Storage)
   - Jangan simpan file dengan nama asli dari user (rename ke UUID)

5. SQL Injection Prevention:
   - Selalu gunakan Eloquent atau Query Builder dengan parameter binding
   - Hindari raw DB::select() dengan string interpolasi

6. Authorization Policy:
   - Buat app/Policies/PostPolicy.php: user hanya bisa edit postnya sendiri 
     (kecuali super-admin bisa edit semua)
   - Buat app/Policies/ActivityPolicy.php serupa
   - Daftarkan di AuthServiceProvider
   - Gunakan $this->authorize('update', $post) di controller

7. Tambahkan response header keamanan di middleware (opsional):
   X-Frame-Options, X-Content-Type-Options, Referrer-Policy
```

---

## 16. OPTIMASI & FINALISASI

### Prompt 16.1 — Optimasi Query & Cache
```
Implementasikan optimasi performa untuk project matepala:

1. Eager Loading — audit semua controller dan perbaiki N+1 query:
   - Gunakan Laravel Debugbar (barryvdh/laravel-debugbar) untuk detect N+1
   - Contoh: Post::with(['category', 'tags', 'user'])->paginate(9)
   - Gunakan withCount() untuk menampilkan jumlah relasi tanpa load semua data
     contoh: Division::withCount('activities')->get()

2. Database Index — tambahkan index pada kolom yang sering di-query:
   - posts: status, published_at, slug
   - activities: division_id, status, activity_date, is_featured
   - members: period_id, division_id, position_level
   - galleries: division_id, activity_id, is_featured
   Buat migration baru khusus untuk menambahkan index-index ini.

3. Caching Strategy:
   - Cache data yang jarang berubah:
     * Profil organisasi: Cache::remember('org_profile', 3600, ...)
     * List divisi: Cache::remember('divisions', 86400, ...)
     * Kontak footer: Cache::remember('footer_contacts', 3600, ...)
   - Clear cache terkait saat data diupdate di controller admin
   - Gunakan cache tag jika driver mendukung (Redis): Cache::tags(['profile'])->flush()

4. Image Optimization:
   - Pastikan semua upload gambar sudah dikompresi via Intervention Image
   - Tambahkan lazy loading pada semua <img> di blade: loading="lazy"
   - Gunakan srcset untuk responsive images (opsional, advanced)

5. Query Optimization lainnya:
   - select() kolom yang dibutuhkan saja untuk query besar
   - Gunakan chunk() untuk proses data massal di seeder/command
   - Tambahkan scope withoutGlobalScope() jika ada global scope yang mengganggu query admin
```

### Prompt 16.2 — SEO & Aksesibilitas
```
Implementasikan SEO dan aksesibilitas dasar untuk website matepala:

1. Meta Tags Dinamis:
   - Buat app/Services/SeoService.php:
     * setTitle($title), setDescription($desc), setImage($imageUrl)
     * generate(): return array meta tags
   - Gunakan di setiap controller via view()->share('seo', $seoService->generate())
   - Layout blade render semua meta tag dari $seo variable

2. Open Graph & Twitter Card:
   - og:title, og:description, og:image, og:url, og:type (article/website)
   - twitter:card, twitter:title, twitter:description, twitter:image
   - Pastikan og:image memiliki ukuran minimal 1200x630px

3. Sitemap XML (opsional tapi direkomendasikan):
   - Buat route GET /sitemap.xml
   - Kembalikan XML berisi semua URL: halaman statis + semua post published + 
     semua kegiatan + semua divisi
   - Set priority dan changefreq yang sesuai

4. Robots.txt:
   - Buat public/robots.txt yang mengizinkan crawl halaman public
   - Disallow: /admin, /login

5. Aksesibilitas dasar:
   - Semua <img> wajib memiliki alt text
   - Form labels terhubung ke input via for/id
   - Warna teks harus kontras cukup dengan background
   - Navbar keyboard-accessible (tabindex, aria-label)

6. Canonical URL:
   - Tambahkan <link rel="canonical"> di setiap halaman
   - Untuk halaman dengan pagination: canonical ke halaman pertama
```

### Prompt 16.3 — Testing & Deployment Checklist
```
Buatkan checklist testing dan deployment untuk project matepala:

=== TESTING CHECKLIST ===
Fungsional:
□ Semua halaman public dapat diakses tanpa error
□ Filter dan pencarian blog berfungsi
□ Pagination berfungsi di semua halaman list
□ Form kontak: validasi error tampil, sukses kirim email
□ Login admin berhasil, redirect ke dashboard
□ CRUD Post: create, edit, publish, delete berhasil
□ Upload thumbnail berhasil dan tampil di frontend
□ CRUD Kegiatan: create dengan tanggal, status auto-set
□ Upload galeri multiple file berhasil
□ Ganti periode kepengurusan: pengurus baru tampil di publik
□ Edit profil organisasi: perubahan tampil di homepage

Keamanan:
□ Akses /admin tanpa login → redirect ke login
□ CSRF: form tanpa token → error 419
□ Upload file non-image → ditolak validasi
□ XSS: input script tag → ter-escape di output

=== DEPLOYMENT CHECKLIST (Shared Hosting/VPS) ===
Sebelum deploy:
□ Set APP_ENV=production dan APP_DEBUG=false
□ Set APP_KEY (php artisan key:generate)
□ Konfigurasi .env production (DB, MAIL, URL)
□ php artisan config:cache
□ php artisan route:cache
□ php artisan view:cache
□ npm run build (bukan dev)
□ php artisan storage:link di server
□ Set folder permission: storage/ dan bootstrap/cache/ → 775

Post deploy:
□ php artisan migrate --force
□ php artisan db:seed --class=DatabaseSeeder
□ Test login admin di production
□ Test upload foto di production
□ Cek semua gambar tampil (storage link benar)
□ Aktifkan HTTPS, redirect HTTP ke HTTPS
```

---

## 📌 CATATAN PENGGUNAAN PANDUAN INI

> **Cara terbaik menggunakan file ini:**
> 1. Gunakan setiap blok `prompt` secara berurutan ke AI code generator
> 2. Satu prompt = satu sesi generate (jangan gabung beberapa prompt sekaligus)
> 3. Setelah setiap generate, **review dan test** sebelum lanjut ke prompt berikutnya
> 4. Jika ada error, perbaiki dulu sebelum melanjutkan ke step berikutnya
> 5. Step 4 (Migration) adalah fondasi — jangan skip atau ubah urutan

**Urutan prioritas jika waktu terbatas:**
1. Step 1–3: Setup awal (wajib)
2. Step 4–5: Database (wajib)
3. Step 14: Auth admin (wajib)
4. Step 8.1–8.2: Dashboard + CRUD Post (inti admin)
5. Step 7.1–7.2, Step 10–11: Halaman public (inti publik)
6. Sisanya: fitur pelengkap

---

*Panduan ini dibuat untuk project Website Matepala — Organisasi Mahasiswa Pecinta Alam*
*Stack: Laravel 13 · MySQL · Blade · Tailwind CSS · Alpine.js*
