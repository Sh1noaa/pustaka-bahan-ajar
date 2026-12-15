<nav aria-label="Navigasi Panel Admin" class="flex flex-wrap items-center gap-2 pb-6 border-b border-warmcard-border">
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle' }}">
        <x-icon name="eye" class="w-4 h-4" />
        <span>Ringkasan</span>
    </a>
    <a href="{{ route('admin.modules.index') }}"
       class="{{ request()->routeIs('admin.modules.*') ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle' }}">
        <x-icon name="folder" class="w-4 h-4" />
        <span>Kelola Modul</span>
    </a>
    <a href="{{ route('admin.orders.index') }}"
       class="{{ request()->routeIs('admin.orders.*') ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle' }}">
        <x-icon name="check-circle" class="w-4 h-4" />
        <span>Verifikasi Pesanan</span>
    </a>
    <a href="{{ route('admin.settings.edit') }}"
       class="{{ request()->routeIs('admin.settings.*') ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle' }}">
        <x-icon name="settings" class="w-4 h-4" />
        <span>QRIS, Rekening & WA</span>
    </a>
    <a href="{{ route('admin.security.2fa') }}"
       class="{{ request()->routeIs('admin.security.*') ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle' }}">
        <x-icon name="shield-lock" class="w-4 h-4" />
        <span>Keamanan 2FA</span>
    </a>
</nav>
