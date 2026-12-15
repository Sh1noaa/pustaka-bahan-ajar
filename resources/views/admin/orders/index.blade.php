<x-layouts.site title="Verifikasi Pesanan - Admin">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                Verifikasi Pesanan Masuk
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Cocokkan bukti pembayaran dari WhatsApp dengan kode pesanan, lalu tandai Lunas agar akses tautan penuh terbuka.
            </p>

            <div class="mt-6">
                <x-admin-nav />
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach (['all' => 'Semua', 'pending' => 'Menunggu', 'paid' => 'Lunas', 'rejected' => 'Ditolak'] as $key => $label)
                        <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                           class="{{ $statusFilter === $key ? 'filter-pill filter-pill-active' : 'filter-pill filter-pill-idle' }}">
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>

                <div
                    class="inline-flex items-center gap-2.5 text-xs text-ink-muted"
                    x-data="{
                        auto: true,
                        sec: 15,
                        init() {
                            setInterval(() => {
                                if (!this.auto || document.activeElement?.tagName === 'INPUT') return;
                                this.sec--;
                                if (this.sec <= 0) {
                                    window.location.reload();
                                }
                            }, 1000);
                        }
                    }"
                >
                    <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                        <input type="checkbox" x-model="auto" class="rounded border-gray-300 text-periwinkle focus:ring-periwinkle">
                        <span>Pantau pesanan masuk (<span class="tabular-nums font-bold text-ink" x-text="sec + 'd'"></span>)</span>
                    </label>
                    <button type="button" @click="window.location.reload()" class="btn-white !min-h-[34px] !px-3 !text-xs">Segarkan</button>
                </div>
            </div>

            @if ($orders->isEmpty())
                <div class="mt-6 bg-white border border-warmcard-border rounded-[24px] p-10 text-center shadow-soft">
                    <h2 class="font-heading text-base font-extrabold text-ink">Tidak ada pesanan pada filter ini</h2>
                    <p class="mt-1 text-sm text-ink-muted">Pesanan baru dari pengguna akan tampil di sini.</p>
                </div>
            @else
                <div class="mt-6 space-y-4">
                    @foreach ($orders as $order)
                        <article class="bg-white border border-warmcard-border rounded-[22px] p-5 sm:p-6 shadow-soft">
                            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                                <div class="space-y-2 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-ink tabular-nums">{{ $order->order_code }}</span>
                                        <span class="text-xs text-ink-subtle">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                        @if ($order->isPaid())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-freshlime text-ink text-xs font-bold">
                                                <x-icon name="check-circle" class="w-3.5 h-3.5" /> Lunas
                                            </span>
                                        @elseif ($order->isRejected())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 text-red-900 text-xs font-bold">
                                                <x-icon name="x-circle" class="w-3.5 h-3.5" /> Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-butter-soft text-[#926200] text-xs font-bold">
                                                <x-icon name="clock" class="w-3.5 h-3.5" /> Menunggu
                                            </span>
                                        @endif
                                    </div>

                                    <h2 class="font-heading text-base font-bold text-ink">{{ $order->module?->title ?? 'Modul dihapus' }}</h2>

                                    <div class="text-xs sm:text-sm text-ink-muted flex flex-wrap gap-x-4 gap-y-1">
                                        <span>
                                            Pembeli: <strong class="text-ink">{{ $order->buyerDisplayName() }}</strong>
                                            @if ($order->isGuestOrder())
                                                <span class="ml-1 px-2 py-0.5 rounded-full bg-periwinkle-soft text-periwinkle-dark text-[11px] font-bold">Tamu</span>
                                                @if ($order->buyer_whatsapp)
                                                    <span class="ml-1 tabular-nums">({{ $order->buyer_whatsapp }})</span>
                                                @endif
                                            @else
                                                ({{ $order->user?->email }})
                                            @endif
                                        </span>
                                        <span>Nominal: <strong class="text-ink tabular-nums">{{ $order->formattedAmount() }}</strong></span>
                                        <span>Metode: {{ $order->paymentMethodLabel() }}</span>
                                    </div>

                                    @if ($order->isGuestOrder() && filled($order->guest_token))
                                        <div class="pt-1 text-xs text-ink-muted flex items-center gap-2" x-data="{ copiedOrder: false }">
                                            <span class="font-semibold">Link Pesanan Pembeli:</span>
                                            <button
                                                type="button"
                                                @click="navigator.clipboard.writeText(@js($order->accessUrl())); copiedOrder = true; setTimeout(() => copiedOrder = false, 2000)"
                                                class="inline-flex items-center gap-1 underline font-bold text-periwinkle-dark hover:text-ink"
                                            >
                                                <x-icon name="copy" class="w-3.5 h-3.5" />
                                                <span x-text="copiedOrder ? 'Link pesanan tersalin!' : 'Salin Link Unduhan Pembeli'"></span>
                                            </button>
                                        </div>
                                    @endif

                                    @if ($order->module?->secret?->hasSafeExternalLink())
                                        <div class="pt-1 text-xs text-periwinkle-dark flex items-center gap-2" x-data="{ copied: false }">
                                            <span class="font-semibold">Link Full untuk dikirim via WA:</span>
                                            <button
                                                type="button"
                                                @click="navigator.clipboard.writeText(@js($order->module->secret->full_link_url)); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="inline-flex items-center gap-1 underline font-bold hover:text-ink"
                                            >
                                                <x-icon name="copy" class="w-3.5 h-3.5" />
                                                <span x-text="copied ? 'Tautan tersalin!' : 'Salin Tautan Penuh'"></span>
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                <form
                                    method="POST"
                                    action="{{ route('admin.orders.update-status', ['order' => $order, 'status' => $statusFilter]) }}"
                                    class="w-full lg:w-[340px] space-y-2.5 bg-warmcard/70 border border-warmcard-border rounded-2xl p-4"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="note-{{ $order->id }}" class="block text-xs font-semibold text-ink">Catatan Verifikasi (Opsional)</label>
                                        <input
                                            id="note-{{ $order->id }}"
                                            type="text"
                                            name="admin_note"
                                            value="{{ $order->admin_note }}"
                                            placeholder="Contoh: Transfer BCA terverifikasi"
                                            class="mt-1 field-input !min-h-[38px] !py-1.5 !text-xs"
                                        >
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <button
                                            type="submit"
                                            name="status"
                                            value="paid"
                                            class="btn-butter !min-h-[40px] !px-3 !text-xs w-full"
                                        >
                                            <x-icon name="check-circle" class="w-4 h-4" />
                                            <span>{{ $order->isPaid() ? 'Simpan Lunas' : 'Tandai Lunas' }}</span>
                                        </button>
                                        <button
                                            type="submit"
                                            name="status"
                                            value="rejected"
                                            class="inline-flex items-center justify-center gap-1.5 min-h-[40px] px-3 rounded-full border border-red-200 bg-white text-red-800 text-xs font-semibold hover:bg-red-50 transition-colors"
                                        >
                                            <x-icon name="x-circle" class="w-4 h-4" />
                                            <span>Tolak</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.site>
