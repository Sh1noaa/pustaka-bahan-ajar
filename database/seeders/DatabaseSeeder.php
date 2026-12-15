<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\ModuleSecret;
use App\Models\PaymentSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@modulajar.local']);
        $admin->name = 'Admin Modul Ajar';
        $admin->password = Hash::make('AdminModul#2026');
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at = now();
        $admin->save();

        $user = User::query()->firstOrNew(['email' => 'user@modulajar.local']);
        $user->name = 'Pengajar Demo';
        $user->password = Hash::make('UserModul#2026');
        $user->role = User::ROLE_USER;
        $user->email_verified_at = now();
        $user->save();

        PaymentSetting::query()->firstOrCreate([], [
            'whatsapp_number' => '6281234567890',
            'qris_image_path' => null,
            'bank_accounts' => [
                [
                    'bank' => 'BCA',
                    'account_number' => '1234567890',
                    'account_name' => 'Admin Modul Ajar (Ubah di Pengaturan Admin)',
                ],
                [
                    'bank' => 'Mandiri',
                    'account_number' => '0987654321',
                    'account_name' => 'Admin Modul Ajar (Ubah di Pengaturan Admin)',
                ],
            ],
            'other_instructions' => 'Sertakan kode pesanan pada catatan transfer, lalu tekan tombol Konfirmasi via WhatsApp agar admin dapat memverifikasi dan membuka akses tautan penuh.',
        ]);

        // Seed sample catalog modules WITHOUT generating PDF files on disk yet,
        // per user request. Admin can upload real 1-2 page PDF showcase files anytime.
        $samples = [
            [
                'slug' => 'modul-ajar-informatika-dasar-keamanan-siber',
                'title' => 'Modul Ajar Informatika: Dasar Keamanan Siber & Literasi Digital',
                'subject' => 'Informatika',
                'description' => 'Perangkat ajar lengkap mencakup capaian pembelajaran, rubrik asesmen formatif, lembar kerja peserta didik (LKPD), dan studi kasus keamanan akun untuk jenjang SMA/SMK.',
                'format' => 'pdf',
                'price' => 45000,
                'preview_pages_info' => 'Showcase 2 halaman pertama PDF',
                'is_published' => true,
                'secret_notes' => 'Link Google Drive penuh berisi file PDF siap cetak dan rubrik penilaian dapat diperbarui Admin melalui panel /admin/modules.',
            ],
            [
                'slug' => 'presentasi-interaktif-matematika-statistika',
                'title' => 'Slide Presentasi Interaktif: Statistika & Analisis Data',
                'subject' => 'Matematika',
                'description' => 'Deck presentasi PPTX terstruktur berisi visualisasi distribusi data, latihan kelas bertahap, serta catatan pengajar pada tiap slide untuk sesi tatap muka maupun daring.',
                'format' => 'pptx',
                'price' => 39000,
                'preview_pages_info' => 'Showcase 2 slide contoh (PDF)',
                'is_published' => true,
                'secret_notes' => 'Berisi file PPTX editable dan versi PDF ringkas.',
            ],
            [
                'slug' => 'video-pembelajaran-fisika-gerak-parabola',
                'title' => 'Video Pembelajaran: Eksperimen & Simulasi Gerak Parabola',
                'subject' => 'Fisika',
                'description' => 'Rekaman demonstrasi konsep kinematika dua dimensi lengkap dengan panduan pembahasan soal dan lembar refleksi kelas berdurasi 18 menit.',
                'format' => 'video',
                'price' => 55000,
                'preview_pages_info' => 'Cuplikan teaser video 45 detik',
                'is_published' => true,
                'secret_notes' => 'Tautan video resolusi Full HD dan transkrip materi.',
            ],
            [
                'slug' => 'audio-listening-bahasa-inggris-akademik',
                'title' => 'Audio Listening Bahasa Inggris: Percakapan & Diskusi Akademik',
                'subject' => 'Bahasa Inggris',
                'description' => 'Paket rekaman audio MP3 jernih beserta transkrip naskah dan kunci jawaban untuk latihan menyimak tingkat menengah hingga lanjut.',
                'format' => 'audio',
                'price' => 35000,
                'preview_pages_info' => 'Cuplikan audio 30 detik',
                'is_published' => true,
                'secret_notes' => 'Tautan arsip audio penuh beserta lembar transkrip.',
            ],
        ];

        foreach ($samples as $item) {
            $module = Module::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'subject' => $item['subject'],
                    'description' => $item['description'],
                    'format' => $item['format'],
                    'price' => $item['price'],
                    'preview_pages_info' => $item['preview_pages_info'],
                    'is_published' => $item['is_published'],
                ]
            );

            ModuleSecret::query()->firstOrCreate(
                ['module_id' => $module->id],
                [
                    'full_link_url' => null,
                    'full_storage_path' => null,
                    'delivery_notes' => $item['secret_notes'],
                ]
            );
        }
    }
}
