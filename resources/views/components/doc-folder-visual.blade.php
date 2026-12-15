@props([
    'label' => 'Dokumen Modul',
    'countText' => '4 item',
])

<div {{ $attributes->merge(['class' => 'group relative w-[245px] sm:w-[275px] mx-auto select-none transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1.5 hover:scale-[1.03]']) }}>
    <img
        src="{{ asset('images/art/folder-3d.jpg') }}"
        alt="{{ $label }}"
        width="540"
        height="405"
        class="w-full h-auto rounded-2xl mix-blend-multiply"
    >
    <div class="pointer-events-none absolute left-[14%] bottom-[15%] rounded-xl bg-[#14438A]/70 backdrop-blur-sm px-3 py-1.5 text-left text-white shadow-sm">
        <div class="font-heading text-xs sm:text-sm font-extrabold tracking-tight leading-tight">{{ $label }}</div>
        <div class="mt-0.5 text-[10px] sm:text-[11px] font-medium text-white/90">{{ $countText }}</div>
    </div>
</div>
