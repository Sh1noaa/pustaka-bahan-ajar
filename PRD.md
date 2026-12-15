# Product Requirements Document (PRD): Platform Penyimpanan & Katalog Modul Ajar (Laravel)

## 1. Ringkasan Produk
Website ini adalah platform penyimpanan, showcase, dan penjualan **Modul Ajar digital** dalam berbagai format (**PDF, PPTX, Video, Audio**). Fokus utama platform adalah:
1. Memberikan pengalaman pratinjau (*showcase*) yang jelas (misalnya PDF 1-2 halaman yang diunggah Admin) sebelum pengguna membeli.
2. Proses pembayaran yang sederhana menggunakan **QRIS, Transfer Bank, atau metode lain** yang dikonfigurasi Admin, diikuti **konfirmasi via WhatsApp** ke Admin.
3. **Keamanan siber (Cybersecurity-First)** setara arsitektur modern: pemisahan data rahasia, otorisasi berbasis Policy/Gate di setiap aksi, proteksi anti-RCE & anti-XSS pada upload file, signed download sementara, serta proteksi penuh terhadap OWASP Top 10.

---

## 2. Target Pengguna & Role
Platform hanya memiliki **2 Role** yang ketat:

| Role | Hak Akses & Tanggung Jawab |
| :--- | :--- |
| **User (Pembeli)** | Mendaftar/login, mencari & memfilter modul ajar, melihat *showcase* (1-2 halaman PDF / teaser media), membuat pesanan, melihat instruksi bayar (QRIS/Rekening), konfirmasi via WhatsApp, serta mengakses link/file full setelah pesanan dikonfirmasi lunas oleh Admin. |
| **Admin (Pengelola)** | Login ke dashboard khusus Admin, mengelola modul ajar (upload metadata, file *showcase* 1-2 halaman, dan link/file full rahasia), mengatur gambar QRIS, info rekening transfer, serta nomor WhatsApp tujuan, memverifikasi pesanan, mengubah status pesanan (`pending` -> `paid` / `rejected`), dan mengirimkan link full ke User. |

---

## 3. Alur Pengguna Utama (Core User Flows)

### 3.1. Alur Admin: Upload & Kelola Modul Ajar
1. Admin login dan masuk ke `/admin/modules`.
2. Admin mengisi form tambah/edit modul:
   - Judul, deskripsi, kategori/mata pelajaran (opsional), harga (IDR), status publikasi (`draft` / `published`).
   - Tipe modul: `pdf`, `pptx`, `video`, `audio`.
   - **File Showcase / Preview** (misal: PDF 1-2 halaman untuk modul PDF/PPTX, atau cuplikan/thumbnail untuk Video/Audio).
   - **Konten Full (Rahasia)**: Link eksternal (`https://...`, misal Google Drive) dan/atau upload file ke **private storage**.
3. Sistem memvalidasi tipe file (MIME + magic bytes), mengganti nama file menjadi UUID acak, dan memisahkan penyimpanan *preview* dari *full asset*.

### 3.2. Alur User: Eksplorasi & Showcase
1. User membuka katalog di `/` atau `/modules`.
2. User memfilter modul berdasarkan format (`PDF`, `PPTX`, `Video`, `Audio`) atau kata kunci pencarian.
3. User membuka halaman detail modul `/modules/{slug}`.
4. User melihat **Showcase Preview**:
   - Untuk **PDF** (atau PPTX yang preview-nya berupa PDF 1-2 halaman): tampil melalui route preview terkontrol / viewer tersemat tanpa link file penuh.
   - Untuk **Video / Audio**: pemutar teaser berdurasi terbatas atau pratinjau deskriptif.
   - Link full **tidak pernah dikirim** ke view Blade, JSON, atau atribut HTML pada tahap ini.

### 3.3. Alur Pembelian, Pembayaran, & Konfirmasi WhatsApp
1. User (wajib login) mengklik **"Beli Modul"** pada halaman detail modul.
2. Sistem membuat record pesanan di MySQL dengan status awal **`pending`**, harga diambil langsung dari tabel `modules` di server, dan menghasilkan **`order_code`** unik (mis. `MOD-20261214-A8F2`).
3. User diarahkan ke halaman `/orders/{order:uuid}` yang menampilkan:
   - Ringkasan modul & nominal pembayaran.
   - Pilihan metode pembayaran aktif dari Admin: **QRIS** (gambar QRIS), **Transfer Bank** (Nama Bank, No. Rekening, Atas Nama), atau metode lain.
   - Tombol **"Konfirmasi via WhatsApp"** (`https://wa.me/{WA_ADMIN}?text=...`) yang otomatis mengisi pesan: Order Code, Judul Modul, Format, Harga, dan Email/Nama User.
4. User membayar lalu mengirim bukti transfer ke WhatsApp Admin.
5. Admin memeriksa mutasi, membalas WhatsApp dengan link full, **dan/atau** menekan tombol **"Tandai Lunas"** di `/admin/orders` sehingga link full otomatis terbuka di halaman **"Modul Saya"** milik User (`/my-modules`).

---

## 4. Arsitektur Teknologi (Tech Stack)
- **Framework Fullstack:** Laravel (PHP 8.2+)
- **UI & Frontend:** Blade Templates + Tailwind CSS + Vite (opsional Alpine.js minimal untuk interaksi ringan seperti modal/filter)
- **Database:** MySQL / MariaDB
- **Autentikasi:** Laravel Breeze / Fortify (session-based auth dengan hashing Argon2id/Bcrypt & rate limiting)
- **Validasi:** Laravel FormRequest Validation
- **Hosting:** VPS (Nginx + PHP-FPM + SSL) atau Shared Hosting / cPanel (dengan folder `public/` sebagai document root dan `storage/` di luar akses publik langsung)

---

## 5. Arsitektur Keamanan Siber (Cybersecurity Requirements)
Bagian ini bersifat **wajib (hard requirement)** agar keamanan Laravel setara dengan arsitektur cloud serverless:

### 5.1. Pemisahan Data Publik & Rahasia (Anti-Leak & Anti-IDOR)
- Tabel `modules` **hanya** menyimpan data katalog publik dan `preview_path`.
- Link atau path file penuh disimpan di tabel terpisah **`module_secrets`** (`module_id`, `full_link_url`, `full_storage_path`, `delivery_notes`).
- Query katalog dan halaman `/modules/{slug}` **dilarang** melakukan eager-load relasi `secret` (`->with('secret')`).
- Gunakan **UUID** pada rute publik/transaksi (`/orders/{order:uuid}`) agar ID pesanan tidak dapat ditebak secara berurutan (anti-IDOR).

### 5.2. Otorisasi Ketat: Middleware, Policies, & Mass-Assignment Protection
- **Mass Assignment Protection:** Seluruh model Eloquent wajib mendefinisikan `$fillable` secara eksplisit (dilarang menggunakan `$guarded = []`). Kolom `users.role`, `orders.status`, dan `orders.amount` **tidak boleh** masuk ke `$fillable` untuk input user biasa.
- **Role Check & Policy:**
  - Middleware `admin` memverifikasi `auth()->user()?->isAdmin()` pada seluruh rute `/admin/*`.
  - Setiap aksi sensitif pada `OrderController`, `ModuleController`, dan `DownloadController` wajib memanggil `$this->authorize(...)` menggunakan **Laravel Policy** (`OrderPolicy`, `ModuleSecretPolicy`).
  - User hanya bisa melihat `Order` miliknya (`$order->user_id === $user->id`) dan hanya bisa mengakses `ModuleSecret` jika ada order miliknya yang berstatus `paid`.

### 5.3. Keamanan File Upload & Anti-RCE / Anti-XSS (Kritis untuk PHP)
Karena PHP mengeksekusi skrip di server, aturan berikut wajib diterapkan tanpa kompromi:
- **Whitelist Ekstensi & MIME + Magic Bytes:** Gunakan validasi ketat `mimetypes:` dan pemeriksaan ekstensi whitelist: `pdf`, `png`, `jpg`, `jpeg`, `webp`, `mp4`, `mp3`.
- **Tolak Keras File Berbahaya:** Tolak `.php`, `.phtml`, `.phar`, `.svg`, `.html`, `.htm`, `.js`, `.xml`, `.exe`, `.sh` untuk mencegah **Remote Code Execution (RCE)** dan **Stored XSS**.
- **Randomized Filenames:** Simpan semua file dengan nama acak `Str::uuid() . '.' . $safeExtension` (dilarang memakai nama file asli dari client).
- **Pemisahan Storage Bucket/Disk:**
  - **Disk `module_previews`** (`storage/app/module-previews`): disajikan melalui route Laravel terkontrol atau direktori non-executable (tambahkan `.htaccess` / aturan Nginx `php_flag engine off` / blokir eksekusi skrip di folder publik upload).
  - **Disk `module_full`** (`storage/app/private/module-full`): bersifat **100% private** di luar `public/`.
- **Temporary Signed URL + Verifikasi Kepemilikan:**
  - Unduhan file full hanya lewat `URL::temporarySignedRoute('modules.download', now()->addMinutes(5), ...)` yang di dalam controllernya **tetap mengecek ulang** sesi login (`auth()->id()`) dan status order `paid` di database.

### 5.4. Proteksi Auth, Session, SQLi, XSS, & CSRF
- **CSRF:** Aktif di seluruh form & endpoint web Laravel (`@csrf`).
- **SQL Injection:** Gunakan Eloquent ORM dan parameterized bindings. Dilarang melakukan konkatenasi variabel ke dalam `DB::raw()`, `whereRaw()`, atau `orderByRaw()`.
- **XSS:** Gunakan sintaks Blade `{{ $value }}` untuk semua output. Dilarang menggunakan `{!! $value !!}` untuk data yang berasal dari input Admin atau User.
- **Rate Limiting:** Terapkan `throttle` middleware pada `/login`, `/register`, pembuatan order, dan endpoint unduhan/signed URL.
- **Session Hardening:** Aktifkan `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, `SESSION_SECURE_COOKIE=true` (saat HTTPS), serta regenerasi session ID saat login.

### 5.5. HTTP Security Headers & Environment Safety
- Middleware global `SecurityHeaders` wajib menyisipkan:
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Content-Security-Policy` yang ketat (membatasi `script-src`, `object-src 'none'`, `frame-ancestors 'self'`).
- Validasi tautan eksternal (`full_link_url`) wajib memeriksa `parse_url($url, PHP_URL_SCHEME) === 'https'` (tolak `javascript:`, `data:`, `http:`, `file:`).
- Tautan WhatsApp (`wa.me`) wajib mengenkode seluruh parameter teks dengan `rawurlencode()`.
- Di produksi, wajib `APP_DEBUG=false` dan pastikan `.env` tidak dapat diakses publik via web server.

---

## 6. Model Data Awal (MySQL Schema Outline)
1. `users`: `id (bigint PK)`, `name`, `email (unique)`, `password`, `role (enum: 'user', 'admin', default 'user')`, `email_verified_at`, `created_at`, `updated_at`
2. `modules`: `id (uuid PK)`, `slug (unique)`, `title`, `description`, `format (enum: 'pdf', 'pptx', 'video', 'audio')`, `price (unsignedInteger)`, `thumbnail_path`, `preview_path`, `preview_mime`, `is_published (boolean)`, `created_at`, `updated_at`
3. `module_secrets`: `module_id (uuid PK/FK -> modules.id cascadeDelete)`, `full_link_url (nullable text)`, `full_storage_path (nullable text)`, `delivery_notes (nullable text)`, `created_at`, `updated_at`
4. `orders`: `id (uuid PK)`, `order_code (unique string)`, `user_id (FK -> users.id)`, `module_id (uuid FK -> modules.id)`, `amount (unsignedInteger)`, `payment_method (string)`, `status (enum: 'pending', 'paid', 'rejected', default 'pending')`, `admin_note (nullable text)`, `verified_at (nullable timestamp)`, `created_at`, `updated_at`
5. `payment_settings`: `id (bigint PK)`, `whatsapp_number (string)`, `qris_image_path (nullable string)`, `bank_accounts (json)`, `other_instructions (nullable text)`, `created_at`, `updated_at`

---

## 7. Struktur Halaman (Route Map)
- `/` : Landing & Katalog Modul Ajar (pencarian, filter format `PDF/PPTX/Video/Audio`, daftar modul).
- `/modules/{slug}` : Detail modul + **Showcase Preview (1-2 halaman PDF / media teaser)** + tombol Beli.
- `/login` & `/register` : Halaman autentikasi User & Admin.
- `/orders/{order:id}` : Halaman instruksi pembayaran (QRIS, Transfer Bank, tombol Konfirmasi WhatsApp, status verifikasi).
- `/my-modules` : Daftar pesanan User & akses link/download full untuk modul yang berstatus `paid`.
- `/admin` : Ringkasan pesanan pending & statistik nyata dari MySQL.
- `/admin/modules` : CRUD modul ajar, upload preview 1-2 halaman, dan penyimpanan link/file full rahasia.
- `/admin/orders` : Daftar pesanan masuk, verifikasi mutasi, tombol Tandai Lunas / Tolak.
- `/admin/settings` : Pengaturan nomor WhatsApp Admin, upload gambar QRIS, dan daftar rekening transfer.

---

## 8. Non-Goals (Di Luar Cakupan Fase 1)
- Integrasi payment gateway otomatis dengan callback webhook (Midtrans/Xendit) belum dibangun pada fase 1 karena pembayaran dikonfirmasi manual via WhatsApp, namun skema `orders` siap diperluas.
- Pemotongan PDF otomatis menjadi 1-2 halaman di sisi server tidak wajib pada fase 1; Admin mengunggah file PDF preview 1-2 halaman yang sudah disiapkan.
- Sistem keranjang belanja multi-item (1 order = 1 modul agar pencocokan transfer/QRIS dan link full via WA tetap sederhana dan akurat).
