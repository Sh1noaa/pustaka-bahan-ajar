<x-layouts.site title="Verifikasi 2FA Admin">
    <section class="bg-warmcard/60 py-12 sm:py-20 flex-1 flex items-center">
        <div class="max-w-md w-full mx-auto px-4">
            <div class="bg-white border border-warmcard-border rounded-[28px] p-7 sm:p-8 shadow-soft text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-periwinkle-soft text-periwinkle-dark inline-flex items-center justify-center">
                    <x-icon name="shield-lock" class="w-7 h-7" />
                </div>

                <h1 class="mt-4 font-heading text-2xl font-extrabold text-ink">Verifikasi 2FA Admin</h1>
                <p class="mt-1.5 text-sm text-ink-muted leading-relaxed">
                    Masukkan kode OTP 6 digit dari aplikasi Authenticator Anda untuk membuka Panel Admin.
                </p>

                <form method="POST" action="{{ route('admin.2fa.verify') }}" class="mt-6 space-y-4 text-left">
                    @csrf
                    <div>
                        <label for="code" class="block text-xs font-bold text-ink mb-1.5">Kode OTP 6 Digit</label>
                        <input
                            id="code"
                            name="code"
                            type="text"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            autofocus
                            required
                            placeholder="000000"
                            class="field-input text-center text-xl font-extrabold tracking-[0.4em] tabular-nums"
                        >
                    </div>

                    <button type="submit" class="btn-dark w-full">
                        <x-icon name="check-circle" class="w-4 h-4 text-freshlime" />
                        <span>Buka Panel Admin</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-ink-muted hover:text-ink underline">
                        Keluar dari sesi ini
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.site>
