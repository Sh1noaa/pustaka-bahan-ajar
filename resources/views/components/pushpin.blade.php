@props(['class' => 'w-9 h-9'])

<svg {{ $attributes->merge(['class' => $class, 'viewBox' => '0 0 48 48', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
    <defs>
        <radialGradient id="pinCap" cx="35%" cy="30%" r="70%">
            <stop offset="0%" stop-color="#60A5FA"/>
            <stop offset="55%" stop-color="#2563EB"/>
            <stop offset="100%" stop-color="#1D4ED8"/>
        </radialGradient>
        <linearGradient id="pinStem" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#3B82F6"/>
            <stop offset="100%" stop-color="#1E3A8A"/>
        </linearGradient>
    </defs>
    {{-- Contact shadow --}}
    <ellipse cx="26" cy="39" rx="9" ry="4" fill="#0F172A" fill-opacity="0.24"/>
    {{-- Metallic needle tip --}}
    <path d="M23 30L25 39L27 30H23Z" fill="#94A3B8"/>
    {{-- Base flange --}}
    <ellipse cx="24" cy="27" rx="10" ry="5" fill="#1D4ED8"/>
    <ellipse cx="24" cy="26" rx="9.5" ry="4.5" fill="url(#pinStem)"/>
    {{-- Neck --}}
    <path d="M20 15H28L27 25H21L20 15Z" fill="url(#pinStem)"/>
    {{-- Glossy 3D round pushpin head --}}
    <ellipse cx="24" cy="13" rx="11" ry="6.5" fill="url(#pinCap)"/>
    <ellipse cx="21" cy="11" rx="4.5" ry="2" fill="#FFFFFF" fill-opacity="0.45"/>
</svg>
