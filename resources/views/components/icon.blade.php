@props(['name', 'class' => 'w-5 h-5'])

@php
    $attrs = $attributes->merge(['class' => $class, 'aria-hidden' => 'true']);
@endphp

@switch($name)
    @case('pdf')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M6 3.5h8.2L19 8.3V19a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19V5A1.5 1.5 0 0 1 6.5 3.5Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M14 3.5V8.5H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M8.5 13.5h7M8.5 16.5h4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('pptx')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <rect x="3.5" y="4.5" width="17" height="12" rx="2" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
            <path d="M12 16.5V20.5M8.5 20.5H15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M7.5 12.5V9.5M11.5 12.5V8M15.5 12.5V10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('video')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <rect x="3.5" y="5.5" width="17" height="13" rx="2.5" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
            <path d="M10.2 9.4L15 12L10.2 14.6V9.4Z" fill="currentColor"/>
        </svg>
        @break

    @case('audio')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <rect x="3.5" y="4.5" width="17" height="15" rx="3" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
            <path d="M8 14V10M11 16V8M14 14.5V9.5M17 13V11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('search')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.9"/>
            <path d="M16 16L20.5 20.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        </svg>
        @break

    @case('shield-lock')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M12 3L19 6V11.8C19 16.2 16 19.7 12 21C8 19.7 5 16.2 5 11.8V6L12 3Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <rect x="9.5" y="11" width="5" height="4.2" rx="1" stroke="currentColor" stroke-width="1.6"/>
            <path d="M10.5 11V9.7a1.5 1.5 0 0 1 3 0V11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('qris')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <rect x="4" y="4" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.8"/>
            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.8"/>
            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.2" stroke="currentColor" stroke-width="1.8"/>
            <path d="M14 14h2.5v2.5H14V14ZM18 14h2v2h-2v-2ZM14 18h2v2h-2v-2ZM17.5 17.5H20V20h-2.5v-2.5Z" fill="currentColor"/>
        </svg>
        @break

    @case('bank')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M3.5 9.5L12 4.5L20.5 9.5H3.5Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M6.5 9.5V17.5M10.2 9.5V17.5M13.8 9.5V17.5M17.5 9.5V17.5M4 19.5H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('whatsapp')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M20 11.7C20 16.2 16.4 19.8 11.9 19.8C10.5 19.8 9.2 19.4 8 18.8L4 20L5.2 16.1C4.5 14.9 4 13.4 4 11.7C4 7.2 7.6 3.6 12 3.6C16.4 3.6 20 7.2 20 11.7Z" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M9.5 9.2C9.3 8.8 9 8.8 8.7 8.8C8.4 8.8 8.1 9.1 8 9.5C7.9 10 8.1 11.2 9.4 12.6C10.7 14 12.2 14.7 13.3 14.8C14.1 14.9 14.8 14.5 15.1 14C15.3 13.6 15.3 13.3 15.1 13.1L14 12.5C13.7 12.3 13.5 12.4 13.3 12.6L12.8 13.1C12.5 13.1 11.5 12.6 10.9 12C10.3 11.4 9.9 10.6 9.9 10.3L10.3 9.8C10.5 9.6 10.5 9.4 10.3 9.1L9.5 9.2Z" fill="currentColor"/>
        </svg>
        @break

    @case('check-circle')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
            <path d="M8.5 12.2L10.9 14.6L15.8 9.6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('clock')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8"/>
            <path d="M12 7.8V12.2L15 14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('x-circle')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8"/>
            <path d="M9.5 9.5L14.5 14.5M14.5 9.5L9.5 14.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        </svg>
        @break

    @case('chevron-right')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M9.5 6.5L15 12L9.5 17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('chevron-left')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M14.5 6.5L9 12L14.5 17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('upload')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M12 15.5V5.5M12 5.5L8 9.5M12 5.5L16 9.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 15.5V17.5A1.5 1.5 0 0 0 6.5 19H17.5A1.5 1.5 0 0 0 19 17.5V15.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        </svg>
        @break

    @case('download')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M12 5V15M12 15L8 11M12 15L16 11" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 16.5V18A1.5 1.5 0 0 0 6.5 19.5H17.5A1.5 1.5 0 0 0 19 18V16.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        </svg>
        @break

    @case('external-link')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M14 5H19V10M19 5L11 13" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M18 14V17.5A1.5 1.5 0 0 1 16.5 19H6.5A1.5 1.5 0 0 1 5 17.5V7.5A1.5 1.5 0 0 1 6.5 6H10" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        </svg>
        @break

    @case('eye')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M2.8 12C4.6 8.2 8 6 12 6C16 6 19.4 8.2 21.2 12C19.4 15.8 16 18 12 18C8 18 4.6 15.8 2.8 12Z" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.8"/>
        </svg>
        @break

    @case('eye-off')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M3.5 3.5L20.5 20.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M10.4 6.2C10.9 6.1 11.4 6 12 6C16 6 19.4 8.2 21.2 12C20.5 13.4 19.5 14.7 18.3 15.7M14.7 17.6C13.8 17.9 12.9 18 12 18C8 18 4.6 15.8 2.8 12C3.7 10.2 5 8.7 6.6 7.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('copy')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <rect x="9" y="9" width="10.5" height="10.5" rx="2" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8"/>
            <path d="M15 9V6.5A1.5 1.5 0 0 0 13.5 5H6.5A1.5 1.5 0 0 0 5 6.5V13.5A1.5 1.5 0 0 0 6.5 15H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('menu')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M4.5 7.5H19.5M4.5 12H19.5M4.5 16.5H19.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
        </svg>
        @break

    @case('close')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M6.5 6.5L17.5 17.5M17.5 6.5L6.5 17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('folder')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M3.5 7.5A2 2 0 0 1 5.5 5.5H9.6L11.5 7.5H18.5A2 2 0 0 1 20.5 9.5V17A2 2 0 0 1 18.5 19H5.5A2 2 0 0 1 3.5 17V7.5Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        </svg>
        @break

    @case('settings')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
            <path d="M19.4 13.5a7.7 7.7 0 0 0 0-3l1.7-1.3-1.8-3.1-2 .8a7.4 7.4 0 0 0-2.6-1.5L14.4 3h-4.8l-.3 2.4a7.4 7.4 0 0 0-2.6 1.5l-2-.8-1.8 3.1 1.7 1.3a7.7 7.7 0 0 0 0 3L2.9 14.8l1.8 3.1 2-.8a7.4 7.4 0 0 0 2.6 1.5l.3 2.4h4.8l.3-2.4a7.4 7.4 0 0 0 2.6-1.5l2 .8 1.8-3.1-1.7-1.3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
        </svg>
        @break

    @case('plus')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M12 5.5V18.5M5.5 12H18.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('edit')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M4.5 19.5H8.5L18.5 9.5L14.5 5.5L4.5 15.5V19.5Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        </svg>
        @break

    @case('trash')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M4.5 7H19.5M9.5 7V4.5H14.5V7M7 7L8 19.5H16L17 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('user')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="8.5" r="3.5" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8"/>
            <path d="M5.5 19.5C6.5 16.2 9 14.5 12 14.5C15 14.5 17.5 16.2 18.5 19.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('alert')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.12" stroke="currentColor" stroke-width="1.8"/>
            <path d="M12 8.2V12.6M12 15.8V16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('book')
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <path d="M4.5 5.5A2 2 0 0 1 6.5 3.5H18.5V19.5H6.5A2 2 0 0 0 4.5 21V5.5Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M4.5 18.5A2 2 0 0 1 6.5 16.5H18.5" stroke="currentColor" stroke-width="1.8"/>
            <path d="M8.5 8H15M8.5 11.5H13.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('spinner')
        <svg {{ $attrs->merge(['class' => 'animate-spin']) }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.22" stroke-width="2.4"/>
            <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @default
        <svg {{ $attrs }} viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/>
        </svg>
@endswitch
