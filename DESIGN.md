# DESIGN.md — Sistem Desain Modul Ajar (UI/UX Referensi TaskHub + Tipografi DigiSafe)

## Design Read
Reading this as: Clean, friendly, studio-grade SaaS catalog & storage platform for Indonesian digital teaching modules, combining TaskHub's airy pure-white + butter-yellow + periwinkle-purple + soft-lime + jet-black visual UX with Plus Jakarta Sans & Inter typography and a smooth scroll-to-floating pill navbar, dial ENERGY 2 / RHYTHM 3 / MOTION 2.

## Three Dials
- **Dial:** `ENERGY 2 / RHYTHM 3 / MOTION 2`
- **ENERGY 2 (Friendly & Crisp):** Kanvas putih bersih `#FFFFFF` dan permukaan krem hangat `#F7F5F0`, dipadukan 3 warna blok fitur pastel-cerah khas TaskHub (Butter Yellow `#FCE172`, Periwinkle `#8C7CF6`, Soft Lime `#C6FA7A`) dengan teks dan aksi tegas Jet Black `#111111`.
- **RHYTHM 3 (Varied):** Hero berpusat dengan jendela pratinjau & ilustrasi 3D frosted document folder (`folder-3d.jpg`) -> Katalog 3 kolom kartu hangat `#F7F5F0` + skeleton loading -> Section Orbit 3D Study Objects (`orbit-study-3d.jpg`) "Pilih Format Belajarmu!" -> Papan Showcase 5 Kartu Cobalt-Blue berpin 3D + tali lengkung -> Panel Keamanan & 2 Role dengan ilustrasi 3D clay roles (`roles-clay-3d.jpg`) -> FAQ Accordion 2 kolom -> Banner Kuning melayang di atas Footer Terang `#F7F5F0`. Halaman Login & Register memakai split-screen dome melengkung dengan ilustrasi 3D onboarding (`auth-dome-3d.jpg`).
- **MOTION 2 (Purposeful):** Motion (`motion`) + `@alpinejs/intersect` + kurva `cubic-bezier(0.22, 1, 0.36, 1)` untuk transisi smooth scroll-to-floating pill navbar, gliding scroll-spy indicator yang mengikuti section aktif & hover, folder hover fan-out, scroll-reveal, dan accordion halus.

## Tipografi
- **Headings (`.font-heading`):** `Plus Jakarta Sans` (`700`, `800`), tracking `-0.025em`.
- **Body & UI (`font-sans`):** `Inter` (`400`, `500`, `600`, `700`).
- **Aturan Hierarki:** Tanpa teks elemen kecil/eyebrow di atas judul besar (`H1`/`H2`).

## Palet Warna (TaskHub Palette)
- **Canvas Utama:** Pure White `#FFFFFF`
- **Soft Card Surface:** Warm Cream `#F7F5F0` (border `#ECEAE3`)
- **Primary Ink & Dark CTA/Footer:** Jet Black `#111111` (teks sekunder `#6B7280`)
- **Feature Accent 1 (Butter Yellow):** `#FCE172` (CTA hero, blok pembayaran, banner pra-footer)
- **Feature Accent 2 (Periwinkle Purple):** `#8C7CF6` (logo mark, blok showcase, panel keamanan)
- **Feature Accent 3 (Soft Lime):** `#C6FA7A` (blok sinkronisasi pesanan penuh, badge status lunas)

## Kualitas & Kejujuran Konten
- Zero hard-clipped decorative blobs; atmosfer hero hanya menggunakan pendar radial lembut yang larut ke putih.
- Nol emoji (ikon SVG kustom `<x-icon>`), nol ulasan/testimoni fiktif, nol logo merek palsu, nol file PDF dummy.
- Skeleton loading aktif pada filter/pencarian katalog, viewer showcase PDF/media, dan gambar QRIS.
