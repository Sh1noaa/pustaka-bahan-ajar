@props(['title' => 'Pustaka Bahan Ajar'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Pustaka Bahan Ajar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isHomeRoute = request()->routeIs('catalog.index');
    $initialSection = match (true) {
        request()->routeIs('modules.show') => 'katalog',
        request()->routeIs('orders.*') => 'my-modules',
        request()->routeIs('admin.*') => 'admin',
        $isHomeRoute => 'beranda',
        default => '',
    };
@endphp
<body
    class="min-h-screen flex flex-col bg-white text-ink antialiased"
    x-data="siteNavShell({
        isHome: @js($isHomeRoute),
        initialSection: @js($initialSection),
    })"
    @keydown.escape.window="mobileOpen = false"
>
    {{-- TaskHub Crisp White Navbar: Floating Pill on Scroll + Gliding Scroll-Spy Indicator --}}
    <header class="fixed top-0 left-0 right-0 z-50 pointer-events-none px-3 sm:px-6">
        <div
            class="nav-shell pointer-events-auto mx-auto flex items-center justify-between gap-3 sm:gap-4 text-ink"
            :class="scrolled
                ? 'max-w-[960px] mt-3.5 rounded-full bg-white/95 backdrop-blur-md border border-gray-200/90 shadow-float-nav px-4 sm:px-5 h-14'
                : 'max-w-6xl mt-0 rounded-none bg-white/90 backdrop-blur-sm border-b border-gray-100/90 px-4 sm:px-6 h-16'"
        >
            {{-- Brand Mark --}}
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2.5 min-h-[44px] font-heading font-extrabold text-base sm:text-lg tracking-tight text-ink shrink-0 whitespace-nowrap">
                <span class="w-7 h-7 rounded-lg bg-periwinkle-soft inline-grid grid-cols-2 gap-1 p-1.5" aria-hidden="true">
                    <span class="rounded-[2px] bg-periwinkle"></span>
                    <span class="rounded-[2px] bg-periwinkle/55"></span>
                    <span class="rounded-[2px] bg-periwinkle/55"></span>
                    <span class="rounded-[2px] bg-periwinkle"></span>
                </span>
                <span>Pustaka Bahan Ajar</span>
            </a>

            {{-- Center Navigation with Smooth Gliding Active/Hover Pill (Follows Scroll & Hover!) --}}
            <nav
                x-ref="desktopNav"
                aria-label="Navigasi utama"
                class="hidden md:flex items-center gap-0.5 lg:gap-1 relative py-1 shrink-0"
                @mouseleave="hoveredSection = null; updatePill()"
            >
                {{-- Silky Gliding Pill Indicator --}}
                <span
                    aria-hidden="true"
                    class="nav-glide-pill pointer-events-none absolute top-1 bottom-1 left-0 rounded-full bg-periwinkle-soft border border-periwinkle/20 will-change-transform"
                    :style="pillStyle"
                ></span>

                <a
                    href="{{ route('catalog.index') }}#beranda"
                    data-nav-key="beranda"
                    @mouseenter="hoveredSection = 'beranda'; updatePill()"
                    @click="if (isHome) { activeSection = 'beranda'; updatePill(); }"
                    :class="currentHighlight() === 'beranda' ? 'text-periwinkle-dark font-semibold' : 'text-ink-muted hover:text-ink font-medium'"
                    class="relative z-10 px-3 lg:px-3.5 py-1.5 rounded-full text-sm whitespace-nowrap transition-colors duration-300"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('catalog.index') }}#katalog"
                    data-nav-key="katalog"
                    @mouseenter="hoveredSection = 'katalog'; updatePill()"
                    @click="if (isHome) { activeSection = 'katalog'; updatePill(); }"
                    :class="currentHighlight() === 'katalog' ? 'text-periwinkle-dark font-semibold' : 'text-ink-muted hover:text-ink font-medium'"
                    class="relative z-10 px-3 lg:px-3.5 py-1.5 rounded-full text-sm whitespace-nowrap transition-colors duration-300"
                >
                    Katalog
                </a>
                <a
                    href="{{ route('catalog.index') }}#fitur"
                    data-nav-key="fitur"
                    @mouseenter="hoveredSection = 'fitur'; updatePill()"
                    @click="if (isHome) { activeSection = 'fitur'; updatePill(); }"
                    :class="currentHighlight() === 'fitur' ? 'text-periwinkle-dark font-semibold' : 'text-ink-muted hover:text-ink font-medium'"
                    class="relative z-10 px-3 lg:px-3.5 py-1.5 rounded-full text-sm whitespace-nowrap transition-colors duration-300"
                >
                    Fitur
                </a>
                <a
                    href="{{ route('catalog.index') }}#cara-beli"
                    data-nav-key="cara-beli"
                    @mouseenter="hoveredSection = 'cara-beli'; updatePill()"
                    @click="if (isHome) { activeSection = 'cara-beli'; updatePill(); }"
                    :class="currentHighlight() === 'cara-beli' ? 'text-periwinkle-dark font-semibold' : 'text-ink-muted hover:text-ink font-medium'"
                    class="relative z-10 px-3 lg:px-3.5 py-1.5 rounded-full text-sm whitespace-nowrap transition-colors duration-300"
                >
                    Alur Beli
                </a>
                <a
                    href="{{ route('catalog.index') }}#faq"
                    data-nav-key="faq"
                    @mouseenter="hoveredSection = 'faq'; updatePill()"
                    @click="if (isHome) { activeSection = 'faq'; updatePill(); }"
                    :class="currentHighlight() === 'faq' ? 'text-periwinkle-dark font-semibold' : 'text-ink-muted hover:text-ink font-medium'"
                    class="relative z-10 px-3 lg:px-3.5 py-1.5 rounded-full text-sm whitespace-nowrap transition-colors duration-300"
                >
                    FAQ
                </a>
                @auth
                    <a
                        href="{{ route('orders.my-modules') }}"
                        data-nav-key="my-modules"
                        @mouseenter="hoveredSection = 'my-modules'; updatePill()"
                        :class="currentHighlight() === 'my-modules' ? 'text-periwinkle-dark font-semibold' : 'text-ink-muted hover:text-ink font-medium'"
                        class="relative z-10 px-3 lg:px-3.5 py-1.5 rounded-full text-sm whitespace-nowrap transition-colors duration-300"
                    >
                        Modul Saya
                    </a>
                @endauth
            </nav>

            <div class="hidden md:flex items-center gap-2 shrink-0 whitespace-nowrap">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center justify-center min-h-[38px] px-4 rounded-full text-xs font-semibold whitespace-nowrap transition-all duration-300 hover:-translate-y-0.5 {{ request()->routeIs('admin.*') ? 'bg-periwinkle text-white' : 'bg-ink text-white hover:bg-gray-800' }}">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 min-h-[38px] px-3 rounded-full text-sm font-medium text-ink-muted hover:text-ink hover:bg-warmcard whitespace-nowrap transition-colors duration-300">
                            <x-icon name="user" class="w-4 h-4 shrink-0" />
                            <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center min-h-[38px] px-3.5 rounded-full text-xs font-semibold text-ink-muted hover:text-ink border border-gray-200 hover:border-gray-300 whitespace-nowrap transition-colors duration-300">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-ink-muted hover:text-ink whitespace-nowrap transition-colors duration-300">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[38px] px-4 rounded-full bg-periwinkle text-white text-xs font-semibold hover:bg-periwinkle-dark whitespace-nowrap transition-all duration-300 hover:-translate-y-0.5 shadow-sm">
                        Daftar Akun
                    </a>
                @endauth
            </div>

            <button
                type="button"
                class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-gray-200 bg-white text-ink"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
            >
                <span x-show="!mobileOpen"><x-icon name="menu" class="w-5 h-5" /></span>
                <span x-show="mobileOpen" x-cloak><x-icon name="close" class="w-5 h-5" /></span>
            </button>
        </div>

        <div
            id="mobile-nav"
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
            class="pointer-events-auto md:hidden mt-2.5 max-w-4xl mx-auto rounded-3xl border border-gray-200 bg-white p-4 space-y-1.5 shadow-float-nav text-ink"
        >
            <a href="{{ route('catalog.index') }}#beranda" @click="mobileOpen = false"
               :class="activeSection === 'beranda' ? 'bg-periwinkle-soft text-periwinkle-dark font-semibold' : 'text-ink hover:bg-warmcard font-medium'"
               class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm">
                Beranda
            </a>
            <a href="{{ route('catalog.index') }}#katalog" @click="mobileOpen = false"
               :class="activeSection === 'katalog' ? 'bg-periwinkle-soft text-periwinkle-dark font-semibold' : 'text-ink hover:bg-warmcard font-medium'"
               class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm">
                Katalog Modul
            </a>
            <a href="{{ route('catalog.index') }}#fitur" @click="mobileOpen = false"
               :class="activeSection === 'fitur' ? 'bg-periwinkle-soft text-periwinkle-dark font-semibold' : 'text-ink hover:bg-warmcard font-medium'"
               class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm">
                Fitur & Format
            </a>
            <a href="{{ route('catalog.index') }}#cara-beli" @click="mobileOpen = false"
               :class="activeSection === 'cara-beli' ? 'bg-periwinkle-soft text-periwinkle-dark font-semibold' : 'text-ink hover:bg-warmcard font-medium'"
               class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm">
                Alur Pembelian
            </a>
            <a href="{{ route('catalog.index') }}#faq" @click="mobileOpen = false"
               :class="activeSection === 'faq' ? 'bg-periwinkle-soft text-periwinkle-dark font-semibold' : 'text-ink hover:bg-warmcard font-medium'"
               class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm">
                FAQ
            </a>
            @auth
                <a href="{{ route('orders.my-modules') }}" @click="mobileOpen = false" class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm font-semibold text-ink hover:bg-warmcard">
                    Modul Saya
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @click="mobileOpen = false" class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm font-semibold text-periwinkle-dark bg-periwinkle-soft">
                        Panel Admin
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" @click="mobileOpen = false" class="flex items-center min-h-[44px] px-3.5 rounded-2xl text-sm font-medium text-ink hover:bg-warmcard">
                    Profil ({{ auth()->user()->name }})
                </a>
                <form method="POST" action="{{ route('logout') }}" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full min-h-[44px] rounded-2xl border border-gray-200 text-sm font-semibold text-ink hover:bg-warmcard">
                        Keluar
                    </button>
                </form>
            @else
                <div class="pt-2 grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="btn-white w-full">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-periwinkle w-full">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    <main class="flex-1 flex flex-col pt-16">
        @if (session('status'))
            <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-5" role="status">
                <div class="flex items-start gap-3 rounded-2xl border border-periwinkle/30 bg-periwinkle-soft px-4 py-3.5 text-sm text-ink">
                    <x-icon name="check-circle" class="w-5 h-5 shrink-0 mt-0.5 text-periwinkle-dark" />
                    <p class="font-medium">{{ session('status') }}</p>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-5" role="alert">
                <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-900">
                    <x-icon name="alert" class="w-5 h-5 shrink-0 mt-0.5 text-red-700" />
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- Bright Airy Light Footer (Warm Paper Surface, Non-Black) --}}
    <footer class="bg-warmcard border-t border-warmcard-border text-ink">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-8 pb-8 border-b border-warmcard-border">
                <div>
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2.5 text-ink font-heading font-extrabold text-lg">
                        <span class="w-7 h-7 rounded-lg bg-periwinkle-soft inline-grid grid-cols-2 gap-1 p-1.5" aria-hidden="true">
                            <span class="rounded-[2px] bg-periwinkle"></span>
                            <span class="rounded-[2px] bg-periwinkle/55"></span>
                            <span class="rounded-[2px] bg-periwinkle/55"></span>
                            <span class="rounded-[2px] bg-periwinkle"></span>
                        </span>
                        <span>Pustaka Bahan Ajar</span>
                    </a>
                    <p class="mt-3 text-sm text-ink-muted max-w-md leading-relaxed">
                        Pustaka bahan ajar digital (PDF, PPTX, Video, Audio) siap pakai dengan pratinjau 1-2 halaman, pembelian praktis tanpa login, dan unduhan otomatis setelah verifikasi.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-x-7 gap-y-3 text-sm font-semibold text-ink-muted">
                    <a href="{{ route('catalog.index') }}#katalog" class="hover:text-periwinkle-dark transition-colors">Katalog</a>
                    <a href="{{ route('catalog.index') }}#fitur" class="hover:text-periwinkle-dark transition-colors">Fitur</a>
                    <a href="{{ route('catalog.index') }}#cara-beli" class="hover:text-periwinkle-dark transition-colors">Alur Beli</a>
                    <a href="{{ route('catalog.index') }}#faq" class="hover:text-periwinkle-dark transition-colors">FAQ</a>
                    @auth
                        <a href="{{ route('orders.my-modules') }}" class="hover:text-periwinkle-dark transition-colors">Modul Saya</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-periwinkle-dark transition-colors">Panel Admin</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="hover:text-periwinkle-dark transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:text-periwinkle-dark transition-colors">Daftar</a>
                    @endauth
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-ink-muted">
                <span>Pustaka Bahan Ajar Digital</span>
                <span>Unduhan otomatis terbuka setelah verifikasi Admin via WhatsApp</span>
            </div>
        </div>
    </footer>

    <script>
        function siteNavShell(config) {
            return {
                mobileOpen: false,
                scrolled: false,
                isHome: Boolean(config.isHome),
                activeSection: config.initialSection || '',
                hoveredSection: null,
                pillStyle: 'opacity: 0; width: 0px; transform: translateX(0px);',

                currentHighlight() {
                    return this.hoveredSection || this.activeSection;
                },

                init() {
                    this.scrolled = window.scrollY > 24;

                    const onScroll = () => {
                        const nextScrolled = window.scrollY > 24;
                        if (nextScrolled !== this.scrolled) {
                            this.scrolled = nextScrolled;
                            setTimeout(() => this.updatePill(), 120);
                            setTimeout(() => this.updatePill(), 490);
                        }
                        if (this.isHome) {
                            this.detectActiveSection();
                        }
                    };

                    window.addEventListener('scroll', onScroll, { passive: true });
                    window.addEventListener('resize', () => this.updatePill(), { passive: true });

                    this.$nextTick(() => {
                        if (this.isHome) {
                            this.detectActiveSection();
                        }
                        this.updatePill();
                        // Re-measure after webfont loads
                        if (document.fonts && document.fonts.ready) {
                            document.fonts.ready.then(() => this.updatePill());
                        }
                    });
                },

                detectActiveSection() {
                    const ids = ['beranda', 'katalog', 'fitur', 'cara-beli', 'faq'];
                    const offset = 180;
                    let found = 'beranda';

                    for (const id of ids) {
                        const el = document.getElementById(id);
                        if (!el) continue;
                        const rect = el.getBoundingClientRect();
                        if (rect.top <= offset) {
                            found = id;
                        }
                    }

                    if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 40)) {
                        found = 'faq';
                    }

                    if (found !== this.activeSection) {
                        this.activeSection = found;
                        this.updatePill();
                    }
                },

                updatePill() {
                    const nav = this.$refs.desktopNav;
                    const key = this.currentHighlight();
                    if (!nav || !key) {
                        this.pillStyle = 'opacity: 0; width: 0px; transform: translateX(0px);';
                        return;
                    }
                    const target = nav.querySelector(`[data-nav-key="${key}"]`);
                    if (!target) {
                        this.pillStyle = 'opacity: 0; width: 0px; transform: translateX(0px);';
                        return;
                    }
                    const x = target.offsetLeft;
                    const w = target.offsetWidth;
                    this.pillStyle = `opacity: 1; width: ${w}px; transform: translateX(${x}px);`;
                },
            };
        }
    </script>
</body>
</html>
