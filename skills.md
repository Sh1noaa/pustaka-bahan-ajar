# skills.md — Daftar Skill & Runbook Proyek Modul Ajar (Laravel)

Dokumen ini memetakan **skill terpasang** yang wajib dibaca/digunakan oleh agent pada setiap tahap pengerjaan, serta **runbook khusus proyek Laravel** untuk menjaga kualitas kode, UI, dan keamanan siber.

---

## 1. Peta Skill Terpasang (Wajib Dibaca Sesuai Fase)

| Fase Pekerjaan | Skill yang Digunakan | Lokasi File `SKILL.md` | Tujuan |
| :--- | :--- | :--- | :--- |
| **Perencanaan & Scope** | `lean-build` | `c:\Users\USER\.agents\skills\lean-build\SKILL.md` | Menjaga implementasi fokus pada outcome PRD, mencegah overbuilding, dan menetapkan stop condition. |
| **Efisiensi Kode** | `ponytail` | `c:\Users\USER\.agents\skills\ponytail\SKILL.md` | Menulis kode seminimal dan sejelas mungkin tanpa duplikasi atau abstraksi berlebih, tetap ketat pada validasi & keamanan. |
| **Dokumentasi Laravel & Tailwind** | `find-docs` | `c:\Users\USER\.agents\skills\find-docs\SKILL.md` | Mengambil dokumentasi terbaru Laravel, Blade, Breeze, dan Tailwind CSS sebelum menulis konfigurasi/API. |
| **Desain & Anti-Slop UI** | `antislop` | `c:\Users\USER\.agents\skills\antislop\SKILL.md` | Filter kualitas UI: memaksa arah desain (`DESIGN.md`), melarang statistik/testimoni palsu, memastikan state lengkap, dan melarang em dash pada copy UI. |
| **Engineering UI** | `frontend-ui-engineering` | `c:\Users\USER\.agents\skills\frontend-ui-engineering\SKILL.md` | Struktur komponen Blade/CSS modular, responsivitas (320px-1440px), loading/empty/error states, dan aksesibilitas WCAG 2.1 AA. |
| **Keamanan & Audit Kode** | `find-security-vulnerabilities-in-code` | `c:\Users\USER\.agents\skills\find-security-vulnerabilities-in-code\SKILL.md` | Audit kerentanan (IDOR, XSS, RCE upload, Mass Assignment, broken access control) pada source code PHP/Laravel. |
| **Uji OWASP Top 10** | `owasp-top-10-testing` | `c:\Users\USER\.agents\skills\owasp-top-10-testing\SKILL.md` | Pengujian celah keamanan berbasis kategori OWASP Top 10 setelah aplikasi berjalan. |
| **Patch Bug Terfokus** | `surgical-patch` & `investigate-first` | `c:\Users\USER\.agents\skills\surgical-patch\SKILL.md` & `...\investigate-first\SKILL.md` | Diagnosa akar masalah dan perbaikan minimal saat debugging. |
| **Verifikasi Akhir** | `verify-and-stop` | `c:\Users\USER\.agents\skills\verify-and-stop\SKILL.md` | Menjalankan `php artisan test`, `npm run build`, dan memastikan seluruh acceptance criteria terpenuhi. |

---

## 2. Runbook Khusus Proyek Laravel (Domain Checklists)

### 2.1. Runbook Database, Model, & Policy (Pengganti RLS di Laravel)
Gunakan daftar periksa ini setiap membuat migrasi, model, atau controller:
- [ ] Gunakan UUID (`HasUuids`) untuk `modules` dan `orders` agar ID tidak bisa ditebak berurutan (anti-IDOR).
- [ ] Semua model wajib mendefinisikan `$fillable` secara eksplisit (jangan pakai `$guarded = []`). Kolom `role`, `status`, dan `amount` dilarang masuk `$fillable` untuk input user biasa.
- [ ] Tabel `module_secrets` dipisah dari `modules` dan relasi `secret()` tidak pernah di-load pada rute katalog publik atau `/modules/{slug}`.
- [ ] Middleware `EnsureUserIsAdmin` terpasang pada seluruh grup rute `/admin/*`.
- [ ] Setiap controller aksi sensitif (`OrderController`, `DownloadController`, `Admin\*`) wajib memanggil `$this->authorize(...)` menggunakan `OrderPolicy` / `ModuleSecretPolicy`.

### 2.2. Runbook Upload File Aman (Anti-RCE & Anti-XSS) & Showcase Preview
Gunakan daftar periksa ini pada fitur upload Admin dan tampilan Showcase User:
- [ ] Validasi file di `FormRequest` menggunakan whitelist ekstensi & MIME (`pdf`, `png`, `jpg`, `jpeg`, `webp`, `mp4`, `mp3`) + pengecekan magic bytes (`finfo`).
- [ ] Tolak `.php`, `.phtml`, `.phar`, `.svg`, `.html`, `.htm`, `.js`, `.xml`, `.exe`, `.sh`.
- [ ] Simpan file dengan nama acak `Str::uuid() . '.' . $ext` (dilarang memakai nama file asli dari client).
- [ ] File penuh disimpan di disk private (`storage/app/private/module-full`), tidak bisa diakses langsung lewat URL `/storage/...`.
- [ ] Unduhan file penuh hanya lewat `URL::temporarySignedRoute` (masa berlaku maks 5 menit) yang di controllernya tetap memverifikasi `auth()->id() === $order->user_id` dan `status === 'paid'`.
- [ ] File showcase preview (PDF 1-2 halaman / gambar / teaser) disajikan tanpa menyertakan tombol/link ke file penuh.

### 2.3. Runbook Checkout, QRIS/Transfer, & Konfirmasi WhatsApp
Gunakan daftar periksa ini pada alur transaksi:
- [ ] User wajib login sebelum membuat order agar akses modul terikat ke `user_id`.
- [ ] Nominal `orders.amount` wajib diambil dari `$module->price` di sisi server, bukan dari input form.
- [ ] Nomor WhatsApp Admin, gambar QRIS, dan daftar rekening dibaca dari tabel `payment_settings` yang hanya bisa diubah oleh Admin.
- [ ] Link `https://wa.me/{number}?text=...` mengenkode seluruh pesan (Order Code, judul modul, format, harga, email pembeli) menggunakan `rawurlencode()`.

### 2.4. Runbook Security Verification Gate (Feature Tests Wajib)
Sebelum fitur dinyatakan selesai, pastikan ada `Feature Test` (`php artisan test`) yang membuktikan:
- [ ] User biasa yang mengakses `/admin/*` ditolak (`403 Forbidden`).
- [ ] User A yang membuka `/orders/{order_milik_user_B}` ditolak (`403 Forbidden`).
- [ ] User yang mencoba mengakses route download/link full saat order masih `pending` atau `rejected` ditolak (`403 Forbidden`).
- [ ] Upload file berbahaya (`.php`, `.svg`, `.html`) ditolak oleh validasi (`422` / error validasi).
- [ ] Halaman `/modules/{slug}` tidak mengandung `full_link_url` atau `full_storage_path` di HTML response.
- [ ] Response HTTP menyertakan header `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, dan `Content-Security-Policy`.
