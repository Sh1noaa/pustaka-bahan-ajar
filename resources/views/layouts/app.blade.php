<x-layouts.site title="Profil Akun">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            @isset($header)
                <div class="mb-6">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </div>
    </section>
</x-layouts.site>
