@props(['format'])

@php
    $styles = match ($format) {
        'pdf' => 'bg-periwinkle-soft text-[#5B4BD6] border border-periwinkle/25',
        'pptx' => 'bg-butter-soft text-[#926200] border border-butter',
        'video' => 'bg-freshlime-soft text-[#2B6600] border border-freshlime',
        'audio' => 'bg-[#EEF6FF] text-[#1D4ED8] border border-[#BFDBFE]',
        default => 'bg-warmcard text-ink border border-warmcard-border',
    };
    $label = match ($format) {
        'pdf' => 'PDF',
        'pptx' => 'PPTX',
        'video' => 'Video',
        'audio' => 'Audio',
        default => strtoupper((string) $format),
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold $styles"]) }}>
    <x-icon :name="$format" class="w-3.5 h-3.5" />
    <span>{{ $label }}</span>
</span>
