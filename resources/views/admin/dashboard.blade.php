<x-layouts.site title="Panel Admin">
    <section class="bg-warmcard/60 py-8 sm:py-14 flex-1">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-ink">
                        Panel Pengelolaan Admin
                    </h1>
                    <p class="mt-1 text-sm text-ink-muted">
                        Ringkasan data bahan ajar dan transaksi secara langsung dari database.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
                    @if (auth()->user()?->hasTwoFactorEnabled())
                        <a href="{{ route('admin.security.2fa') }}" class="inline-flex items-center gap-1.5 min-h-[42px] px-4 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold hover:bg-emerald-100 transition-colors">
                            <x-icon name="shield-lock" class="w-4 h-4" />
                            <span>2FA Aktif</span>
                        </a>
                    @else
                        <a href="{{ route('admin.security.2fa') }}" class="inline-flex items-center gap-1.5 min-h-[42px] px-4 rounded-full bg-white border border-amber-300 text-amber-900 text-xs font-bold hover:bg-amber-50 transition-colors">
                            <x-icon name="alert" class="w-4 h-4 text-amber-600" />
                            <span>Aktifkan 2FA Admin</span>
                        </a>
                    @endif
                    <a href="{{ route('admin.modules.create') }}" class="btn-butter">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Tambah Bahan Ajar</span>
                    </a>
                </div>
            </div>

            <div class="mt-6">
                <x-admin-nav />
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-warmcard-border rounded-[22px] p-5 shadow-soft">
                    <div class="flex items-center justify-between text-ink-muted">
                        <span class="text-xs font-semibold">Total Modul</span>
                        <span class="w-9 h-9 rounded-xl bg-periwinkle-soft text-periwinkle-dark inline-flex items-center justify-center"><x-icon name="folder" class="w-5 h-5" /></span>
                    </div>
                    <div class="mt-3 font-heading text-2xl font-extrabold text-ink tabular-nums">{{ $totalModules }}</div>
                    <div class="mt-1 text-xs text-ink-muted">{{ $publishedModules }} terpublikasi di katalog</div>
                </div>

                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="block bg-butter rounded-[22px] p-5 text-ink shadow-soft hover:-translate-y-0.5 transition-transform">
                    <div class="flex items-center justify-between text-ink/80">
                        <span class="text-xs font-semibold">Menunggu Verifikasi</span>
                        <span class="w-9 h-9 rounded-xl bg-white/80 text-ink inline-flex items-center justify-center"><x-icon name="clock" class="w-5 h-5" /></span>
                    </div>
                    <div class="mt-3 font-heading text-2xl font-extrabold text-ink tabular-nums">{{ $pendingOrdersCount }}</div>
                    <div class="mt-1 text-xs text-ink/80">Klik untuk cek mutasi & tandai Lunas</div>
                </a>

                <div class="bg-freshlime rounded-[22px] p-5 text-ink shadow-soft">
                    <div class="flex items-center justify-between text-ink/80">
                        <span class="text-xs font-semibold">Pesanan Lunas</span>
                        <span class="w-9 h-9 rounded-xl bg-ink text-freshlime inline-flex items-center justify-center"><x-icon name="check-circle" class="w-5 h-5" /></span>
                    </div>
                    <div class="mt-3 font-heading text-2xl font-extrabold text-ink tabular-nums">{{ $paidOrdersCount }}</div>
                    <div class="mt-1 text-xs text-ink/80">Akses penuh sudah dibuka</div>
                </div>

                <div class="bg-periwinkle text-white rounded-[22px] p-5 shadow-soft">
                    <div class="flex items-center justify-between text-white/85">
                        <span class="text-xs font-semibold">Total Terverifikasi</span>
                        <span class="w-9 h-9 rounded-xl bg-white/20 text-white inline-flex items-center justify-center"><x-icon name="bank" class="w-5 h-5" /></span>
                    </div>
                    <div class="mt-3 font-heading text-2xl font-extrabold text-white tabular-nums">
                        Rp {{ number_format($verifiedRevenue, 0, ',', '.') }}
                    </div>
                    <div class="mt-1 text-xs text-white/80">Akumulasi pesanan Lunas</div>
                </div>
            </div>

            <div class="mt-8 bg-white border border-warmcard-border rounded-[24px] shadow-soft overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
                    <h2 class="font-heading text-base font-extrabold text-ink">Pesanan Terbaru</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-periwinkle-dark hover:underline">
                        Lihat semua pesanan
                    </a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="p-8 text-center text-sm text-ink-muted">
                        Belum ada pesanan masuk dari pengguna.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-warmcard/70 text-xs text-ink-muted border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-3 font-bold">Kode</th>
                                    <th class="px-6 py-3 font-bold">Pengguna</th>
                                    <th class="px-6 py-3 font-bold">Modul</th>
                                    <th class="px-6 py-3 font-bold">Nominal</th>
                                    <th class="px-6 py-3 font-bold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentOrders as $order)
                                    <tr class="hover:bg-warmcard/40 transition-colors">
                                        <td class="px-6 py-3.5 font-bold text-ink tabular-nums whitespace-nowrap">{{ $order->order_code }}</td>
                                        <td class="px-6 py-3.5">
                                            <div class="font-semibold text-ink flex items-center gap-1.5">
                                                <span>{{ $order->buyerDisplayName() }}</span>
                                                @if ($order->isGuestOrder())
                                                    <span class="px-2 py-0.5 rounded-full bg-periwinkle-soft text-periwinkle-dark text-[10px] font-bold">Tamu</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-ink-muted tabular-nums">{{ $order->buyer_whatsapp ?: ($order->user?->email ?? '-') }}</div>
                                        </td>
                                        <td class="px-6 py-3.5 max-w-[260px] truncate text-ink">{{ $order->module?->title }}</td>
                                        <td class="px-6 py-3.5 font-bold text-ink tabular-nums whitespace-nowrap">{{ $order->formattedAmount() }}</td>
                                        <td class="px-6 py-3.5 whitespace-nowrap">
                                            @if ($order->isPaid())
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-freshlime text-ink text-xs font-bold">
                                                    <x-icon name="check-circle" class="w-3.5 h-3.5" /> Lunas
                                                </span>
                                            @elseif ($order->isRejected())
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-900 text-xs font-bold">
                                                    <x-icon name="x-circle" class="w-3.5 h-3.5" /> Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-butter-soft text-[#926200] text-xs font-bold">
                                                    <x-icon name="clock" class="w-3.5 h-3.5" /> Menunggu
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
