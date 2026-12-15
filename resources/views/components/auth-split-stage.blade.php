@props(['initialMode' => 'login'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $initialMode === 'register' ? 'Daftar Akun' : 'Masuk' }} - Pustaka Bahan Ajar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#DFDAFF] via-[#F7F4FA] to-[#FCE4EC] text-ink antialiased flex flex-col">
    {{-- Minimal Clean Floating Back Link (No Heavy Navbar, No Footer) --}}
    <header class="w-full max-w-[980px] mx-auto px-4 sm:px-6 pt-5 sm:pt-7 flex items-center justify-between">
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 min-h-[42px] px-4 rounded-full bg-white/85 backdrop-blur-md border border-white text-xs sm:text-sm font-semibold text-ink shadow-sm hover:bg-white hover:-translate-y-0.5 transition-all">
            <x-icon name="chevron-left" class="w-4 h-4 text-[#594CEB]" />
            <span>Kembali ke Beranda</span>
        </a>

        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 font-heading font-extrabold text-sm sm:text-base text-ink">
            <span class="w-6 h-6 rounded-lg bg-white shadow-sm inline-grid grid-cols-2 gap-0.5 p-1" aria-hidden="true">
                <span class="rounded-[1.5px] bg-periwinkle"></span>
                <span class="rounded-[1.5px] bg-periwinkle/55"></span>
                <span class="rounded-[1.5px] bg-periwinkle/55"></span>
                <span class="rounded-[1.5px] bg-periwinkle"></span>
            </span>
            <span>Pustaka Bahan Ajar</span>
        </a>
    </header>

    <main
        class="flex-1 flex items-center justify-center px-4 sm:px-6 py-6 sm:py-10"
        x-data="{
            mode: @js($initialMode),
            showLoginPass: false,
            showRegPass: false,
            submittingLogin: false,
            submittingReg: false,
            switchMode(next) {
                if (this.mode === next) return;
                this.mode = next;
                const nextUrl = next === 'register' ? @js(route('register')) : @js(route('login'));
                const nextTitle = next === 'register' ? 'Daftar Akun - Pustaka Bahan Ajar' : 'Masuk - Pustaka Bahan Ajar';
                window.history.replaceState({ mode: next }, '', nextUrl);
                document.title = nextTitle;
            }
        }"
    >
        {{-- Elevated Split Card: Mobile matches Reference 5 Phone Mockup; Desktop smoothly slides Form <-> 3D Dome --}}
        <div class="w-full max-w-[410px] lg:max-w-[960px] rounded-[28px] lg:rounded-[34px] bg-white border border-white/90 shadow-[0_30px_70px_-24px_rgba(52,40,168,0.22)] overflow-hidden relative lg:min-h-[600px]">

            {{-- =============================================================
                 MOBILE TOP BANNER (Exact Reference 5 Phone Layout)
                 ============================================================= --}}
            <div class="lg:hidden relative h-[235px] sm:h-[260px] w-full bg-[#473AD1] overflow-hidden">
                <img
                    src="{{ asset('images/art/auth-dome-3d.jpg') }}"
                    alt="Ilustrasi 3D ruang belajar Modul Ajar"
                    width="864"
                    height="1152"
                    fetchpriority="high"
                    class="w-full h-full object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"
                    :class="mode === 'register' ? 'scale-105' : 'scale-100'"
                >
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#2B228F]/75 to-transparent" aria-hidden="true"></div>
            </div>

            {{-- =============================================================
                 SLIDING STAGE CONTAINER
                 ============================================================= --}}
            <div class="relative z-10 -mt-7 lg:mt-0 rounded-t-[28px] lg:rounded-none overflow-hidden bg-white lg:bg-transparent lg:min-h-[600px]">

                {{-- 1. FORM PANEL (Desktop: Left in Login, smoothly glides to Right in Register!) --}}
                <div
                    class="w-full lg:w-1/2 lg:min-h-[600px] rounded-t-[28px] lg:rounded-none bg-white p-6 sm:p-8 lg:p-11 flex flex-col justify-center relative z-10"
                    style="transition: transform 680ms cubic-bezier(0.22, 1, 0.36, 1);"
                    :class="mode === 'register' ? 'lg:translate-x-full' : 'lg:translate-x-0'"
                >
                    @if (session('status'))
                        <div class="mb-4 rounded-xl bg-periwinkle-soft border border-periwinkle/25 px-3.5 py-2.5 text-xs font-medium text-ink" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- LOGIN FORM --}}
                    <div
                        x-show="mode === 'login'"
                        x-transition:enter="transition ease-out duration-[420ms] delay-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                    >
                        <div class="text-center lg:text-left mb-6">
                            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-ink">Masuk ke Akun Anda</h1>
                            <p class="mt-1.5 text-xs sm:text-sm text-ink-muted">Akses riwayat pesanan dan modul ajar lengkap Anda.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" @submit="submittingLogin = true" class="space-y-4">
                            @csrf

                            <div>
                                <label for="login-email" class="block text-xs font-bold text-ink mb-1.5">Email</label>
                                <input
                                    id="login-email"
                                    class="w-full min-h-[46px] rounded-xl border border-transparent bg-[#F4F5FA] px-4 py-2.5 text-sm text-ink placeholder:text-ink-subtle focus:bg-white focus:border-[#594CEB] focus:ring-2 focus:ring-[#594CEB]/20 outline-none transition-all"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    autocomplete="username"
                                >
                                @if ($initialMode === 'login')
                                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="login-password" class="block text-xs font-bold text-ink">Kata Sandi</label>
                                    @if (Route::has('password.request'))
                                        <a class="text-xs font-semibold text-[#594CEB] hover:underline" href="{{ route('password.request') }}">
                                            Lupa kata sandi?
                                        </a>
                                    @endif
                                </div>
                                <div class="relative">
                                    <input
                                        id="login-password"
                                        class="w-full min-h-[46px] rounded-xl border border-transparent bg-[#F4F5FA] pl-4 pr-11 py-2.5 text-sm text-ink placeholder:text-ink-subtle focus:bg-white focus:border-[#594CEB] focus:ring-2 focus:ring-[#594CEB]/20 outline-none transition-all"
                                        :type="showLoginPass ? 'text' : 'password'"
                                        name="password"
                                        placeholder="Masukkan kata sandi"
                                        required
                                        autocomplete="current-password"
                                    >
                                    <button
                                        type="button"
                                        @click="showLoginPass = !showLoginPass"
                                        :aria-label="showLoginPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        class="absolute inset-y-0 right-2 inline-flex items-center justify-center w-9 h-9 my-auto rounded-lg text-ink-muted hover:text-ink"
                                    >
                                        <span x-show="!showLoginPass"><x-icon name="eye" class="w-4 h-4" /></span>
                                        <span x-show="showLoginPass" x-cloak><x-icon name="eye-off" class="w-4 h-4" /></span>
                                    </button>
                                </div>
                                @if ($initialMode === 'login')
                                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                                @endif
                            </div>

                            <div class="pt-0.5">
                                <label for="remember_me" class="inline-flex items-center gap-2 text-xs font-medium text-ink-muted">
                                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#594CEB] focus:ring-[#594CEB]" name="remember">
                                    <span>Ingat saya</span>
                                </label>
                            </div>

                            <button
                                type="submit"
                                :disabled="submittingLogin"
                                class="w-full min-h-[46px] rounded-xl bg-[#4F46E5] hover:bg-[#4338CA] text-white text-sm font-bold shadow-[0_12px_24px_-8px_rgba(79,70,229,0.52)] transition-all hover:-translate-y-0.5 active:scale-[0.98] inline-flex items-center justify-center gap-2"
                            >
                                <span x-show="!submittingLogin">Masuk</span>
                                <span x-show="submittingLogin" x-cloak class="inline-flex items-center gap-2">
                                    <x-icon name="spinner" class="w-4 h-4" />
                                    <span>Memverifikasi...</span>
                                </span>
                            </button>

                            <p class="pt-1 text-center text-xs text-ink-muted">
                                Belum terdaftar?
                                <button type="button" @click="switchMode('register')" class="inline-flex items-center py-2 px-1.5 font-bold text-[#4F46E5] hover:underline">
                                    Buat akun baru
                                </button>
                            </p>
                        </form>
                    </div>

                    {{-- REGISTER FORM --}}
                    <div
                        x-show="mode === 'register'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-[420ms] delay-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                    >
                        <div class="text-center lg:text-left mb-5">
                            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-ink">Buat Akun Baru</h1>
                            <p class="mt-1.5 text-xs sm:text-sm text-ink-muted">Daftar singkat untuk memesan dan menyimpan modul ajar Anda.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" @submit="submittingReg = true" class="space-y-3.5">
                            @csrf

                            <div>
                                <label for="reg-name" class="block text-xs font-bold text-ink mb-1.5">Nama Lengkap</label>
                                <input
                                    id="reg-name"
                                    class="w-full min-h-[44px] rounded-xl border border-transparent bg-[#F4F5FA] px-4 py-2 text-sm text-ink placeholder:text-ink-subtle focus:bg-white focus:border-[#594CEB] focus:ring-2 focus:ring-[#594CEB]/20 outline-none transition-all"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Nama lengkap Anda"
                                    required
                                    autocomplete="name"
                                >
                                @if ($initialMode === 'register')
                                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <label for="reg-email" class="block text-xs font-bold text-ink mb-1.5">Email</label>
                                <input
                                    id="reg-email"
                                    class="w-full min-h-[44px] rounded-xl border border-transparent bg-[#F4F5FA] px-4 py-2 text-sm text-ink placeholder:text-ink-subtle focus:bg-white focus:border-[#594CEB] focus:ring-2 focus:ring-[#594CEB]/20 outline-none transition-all"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    autocomplete="username"
                                >
                                @if ($initialMode === 'register')
                                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <label for="reg-password" class="block text-xs font-bold text-ink mb-1.5">Kata Sandi</label>
                                <div class="relative">
                                    <input
                                        id="reg-password"
                                        class="w-full min-h-[44px] rounded-xl border border-transparent bg-[#F4F5FA] pl-4 pr-11 py-2 text-sm text-ink placeholder:text-ink-subtle focus:bg-white focus:border-[#594CEB] focus:ring-2 focus:ring-[#594CEB]/20 outline-none transition-all"
                                        :type="showRegPass ? 'text' : 'password'"
                                        name="password"
                                        placeholder="Minimal 8 karakter"
                                        required
                                        autocomplete="new-password"
                                    >
                                    <button
                                        type="button"
                                        @click="showRegPass = !showRegPass"
                                        :aria-label="showRegPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        class="absolute inset-y-0 right-2 inline-flex items-center justify-center w-9 h-9 my-auto rounded-lg text-ink-muted hover:text-ink"
                                    >
                                        <span x-show="!showRegPass"><x-icon name="eye" class="w-4 h-4" /></span>
                                        <span x-show="showRegPass" x-cloak><x-icon name="eye-off" class="w-4 h-4" /></span>
                                    </button>
                                </div>
                                @if ($initialMode === 'register')
                                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <label for="reg-password-confirm" class="block text-xs font-bold text-ink mb-1.5">Konfirmasi Kata Sandi</label>
                                <input
                                    id="reg-password-confirm"
                                    class="w-full min-h-[44px] rounded-xl border border-transparent bg-[#F4F5FA] px-4 py-2 text-sm text-ink placeholder:text-ink-subtle focus:bg-white focus:border-[#594CEB] focus:ring-2 focus:ring-[#594CEB]/20 outline-none transition-all"
                                    :type="showRegPass ? 'text' : 'password'"
                                    name="password_confirmation"
                                    placeholder="Ulangi kata sandi"
                                    required
                                    autocomplete="new-password"
                                >
                                @if ($initialMode === 'register')
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                                @endif
                            </div>

                            <button
                                type="submit"
                                :disabled="submittingReg"
                                class="w-full min-h-[46px] rounded-xl bg-[#4F46E5] hover:bg-[#4338CA] text-white text-sm font-bold shadow-[0_12px_24px_-8px_rgba(79,70,229,0.52)] transition-all hover:-translate-y-0.5 active:scale-[0.98] inline-flex items-center justify-center gap-2 !mt-4"
                            >
                                <span x-show="!submittingReg">Daftar Akun</span>
                                <span x-show="submittingReg" x-cloak class="inline-flex items-center gap-2">
                                    <x-icon name="spinner" class="w-4 h-4" />
                                    <span>Mendaftarkan...</span>
                                </span>
                            </button>

                            <p class="pt-1 text-center text-xs text-ink-muted">
                                Sudah memiliki akun?
                                <button type="button" @click="switchMode('login')" class="inline-flex items-center py-2 px-1.5 font-bold text-[#4F46E5] hover:underline">
                                    Masuk sekarang
                                </button>
                            </p>
                        </form>
                    </div>
                </div>

                {{-- 2. DESKTOP SLIDING 3D ILLUSTRATION DOME (Right in Login -> smoothly glides Left in Register!) --}}
                <div
                    class="hidden lg:block absolute top-0 right-0 w-1/2 h-full z-20 overflow-hidden bg-[#473AD1]"
                    style="transition: transform 680ms cubic-bezier(0.22, 1, 0.36, 1), border-radius 680ms cubic-bezier(0.22, 1, 0.36, 1);"
                    :class="mode === 'register'
                        ? '-translate-x-full rounded-r-[210px] rounded-l-none'
                        : 'translate-x-0 rounded-l-[210px] rounded-r-none'"
                >
                    <img
                        src="{{ asset('images/art/auth-dome-3d.jpg') }}"
                        alt="Ilustrasi 3D akses ruang belajar Modul Ajar"
                        width="864"
                        height="1152"
                        fetchpriority="high"
                        class="w-full h-full object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"
                        :class="mode === 'register' ? 'scale-105' : 'scale-100'"
                    >

                    {{-- Caption Nudged Away From the Curved Edge (Right-aligned when dome is on right, Left-aligned when dome glides left) --}}
                    <div
                        class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#1F1775]/95 via-[#1F1775]/55 to-transparent pt-20 pb-8 flex flex-col transition-all duration-500"
                        :class="mode === 'register' ? 'pl-8 pr-20 items-start text-left' : 'pl-20 pr-8 items-end text-right'"
                    >
                        <div x-show="mode === 'login'" class="max-w-[260px]">
                            <p class="font-heading text-lg font-extrabold text-white leading-snug">
                                Akses Pustaka Bahan Ajar
                            </p>
                            <p class="mt-1.5 text-xs text-white/85 leading-relaxed">
                                Pantau status pesanan dan buka tautan lengkap perangkat bahan ajar Anda kapan saja.
                            </p>
                        </div>

                        <div x-show="mode === 'register'" x-cloak class="max-w-[260px]">
                            <p class="font-heading text-lg font-extrabold text-white leading-snug">
                                Satu Ruang untuk Semua Materi
                            </p>
                            <p class="mt-1.5 text-xs text-white/85 leading-relaxed">
                                Tinjau showcase 1-2 halaman PDF, PPTX, Video, atau Audio dan simpan bahan ajar pilihan Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
