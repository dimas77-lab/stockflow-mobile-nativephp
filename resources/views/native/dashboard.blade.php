<native:refreshable @refresh="refresh" class="w-full bg-theme-background">
    <native:column class="w-full gap-4 p-4">
        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
                <native:button label="Coba lagi" variant="secondary" size="sm" @press="load" />
            </native:column>
        @endif

        @if ($loading)
            <native:column class="w-full center gap-3 py-10">
                <native:activity-indicator size="lg" />
                <native:text class="text-sm text-theme-on-surface-variant">Memuat ringkasan...</native:text>
            </native:column>
        @else
            <native:column class="w-full gap-1">
                <native:text class="text-2xl font-bold text-theme-on-background">Dashboard</native:text>
                <native:text class="text-xs text-theme-on-surface-variant">Ringkasan penjualan, stok, dan order hari ini · {{ $this->api()->host() }}</native:text>
            </native:column>

            <native:column class="w-full gap-3">
                @foreach ($cards as $card)
                    <native:column class="w-full p-4 gap-1 rounded-xl bg-theme-surface border border-theme-outline">
                        <native:row class="w-full items-center justify-between">
                            <native:text class="text-xs font-semibold text-theme-on-surface-variant">{{ $card['label'] }}</native:text>
                            <native:icon name="{{ $card['icon'] }}" :size="18" class="text-theme-on-surface-variant" />
                        </native:row>
                        <native:text class="text-2xl font-bold text-theme-on-surface">{{ $card['value'] }}</native:text>
                        @if (! empty($card['caption']))
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $card['caption'] }}</native:text>
                        @endif
                    </native:column>
                @endforeach
            </native:column>

            @if ($orderStatuses !== [])
                <native:column class="w-full gap-2 mt-1">
                    <native:text class="text-base font-bold text-theme-on-background">Status Order</native:text>
                    <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                        @foreach ($orderStatuses as $status => $count)
                            <native:row class="w-full items-center justify-between">
                                <native:badge :label="$this->statusLabel((string) $status)" :variant="$this->statusVariant((string) $status)" />
                                <native:text class="text-sm font-semibold text-theme-on-surface">{{ is_numeric($count) ? number_format((float) $count, 0, ',', '.') : $count }}</native:text>
                            </native:row>
                        @endforeach
                    </native:column>
                </native:column>
            @endif

            @if ($lowStockProducts !== [])
                <native:column class="w-full gap-2 mt-1">
                    <native:row class="w-full items-center justify-between">
                        <native:text class="text-base font-bold text-theme-on-background">Stok Menipis</native:text>
                        <native:text class="text-xs font-semibold text-theme-primary" @navigate="'/products'">Lihat semua</native:text>
                    </native:row>
                    <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                        @foreach ($lowStockProducts as $product)
                            <native:row class="w-full items-center justify-between">
                                <native:text class="text-sm font-medium text-theme-on-surface" :max-lines="1">{{ $product['name'] ?? '-' }}</native:text>
                                <native:text class="text-sm font-bold text-red-700">{{ $product['available_stock'] ?? $product['stock'] ?? 0 }} / {{ $product['minimum_stock'] ?? 0 }}</native:text>
                            </native:row>
                        @endforeach
                    </native:column>
                </native:column>
            @endif

            @if ($topProducts !== [])
                <native:column class="w-full gap-2 mt-1">
                    <native:text class="text-base font-bold text-theme-on-background">Produk Terlaris Bulan Ini</native:text>
                    <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                        @foreach ($topProducts as $item)
                            <native:row class="w-full items-center justify-between">
                                <native:text class="text-sm font-medium text-theme-on-surface" :max-lines="1">{{ $item['name'] ?? 'Produk' }}</native:text>
                                <native:text class="text-sm font-semibold text-theme-primary">{{ $item['total_sold'] ?? $item['total_quantity'] ?? 0 }} terjual</native:text>
                            </native:row>
                        @endforeach
                    </native:column>
                </native:column>
            @endif

            @if ($recentExports !== [])
                <native:column class="w-full gap-2 mt-1">
                    <native:row class="w-full items-center justify-between">
                        <native:text class="text-base font-bold text-theme-on-background">Export Terbaru</native:text>
                        <native:text class="text-xs font-semibold text-theme-primary" @navigate="'/reports'">Lihat semua</native:text>
                    </native:row>
                    <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                        @foreach ($recentExports as $export)
                            <native:row class="w-full items-center justify-between">
                                <native:text class="text-sm text-theme-on-surface">Export {{ strtoupper((string) ($export['format'] ?? 'xlsx')) }} #{{ $export['id'] ?? '?' }}</native:text>
                                <native:badge :label="$this->statusLabel($export['status'] ?? null)" :variant="$this->statusVariant($export['status'] ?? null)" />
                            </native:row>
                        @endforeach
                    </native:column>
                </native:column>
            @endif
        @endif
    </native:column>
</native:refreshable>
