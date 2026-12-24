<native:refreshable @refresh="load" class="w-full bg-theme-background">
    <native:column class="w-full gap-4 p-4 safe-area">
        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif
        @if ($notice !== '')
            <native:column class="w-full p-3 rounded-xl bg-green-100">
                <native:text class="text-sm font-medium text-green-900">{{ $notice }}</native:text>
            </native:column>
        @endif

        @if ($loading)
            <native:column class="w-full center py-10">
                <native:activity-indicator size="lg" />
            </native:column>
        @elseif ($productData !== [])
            <native:column class="w-full p-4 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-xl font-bold text-theme-on-surface">{{ $productData['name'] ?? 'Produk' }}</native:text>
                    <native:badge
                        :label="($productData['is_active'] ?? true) ? 'Aktif' : 'Nonaktif'"
                        :variant="($productData['is_active'] ?? true) ? 'success' : 'destructive'"
                    />
                </native:row>
                <native:text class="text-sm text-theme-on-surface-variant">SKU: {{ $productData['sku'] ?? '-' }} · Kategori: {{ $productData['category'] ?? '-' }}</native:text>
            </native:column>

            <native:row class="w-full gap-3">
                <native:column class="p-4 gap-1 rounded-xl bg-theme-surface border border-theme-outline" :flex-grow="1">
                    <native:text class="text-xs font-semibold text-theme-on-surface-variant">Harga</native:text>
                    <native:text class="text-lg font-bold text-theme-primary">{{ $this->money($productData['price'] ?? 0) }}</native:text>
                </native:column>
                <native:column class="p-4 gap-1 rounded-xl bg-theme-surface border border-theme-outline" :flex-grow="1">
                    <native:text class="text-xs font-semibold text-theme-on-surface-variant">Stok Tersedia</native:text>
                    <native:text class="text-lg font-bold text-theme-on-surface">{{ $productData['available_stock'] ?? $productData['stock'] ?? 0 }}</native:text>
                </native:column>
            </native:row>

            <native:column class="w-full p-3 gap-1 rounded-xl bg-theme-surface border border-theme-outline">
                <native:text class="text-xs text-theme-on-surface-variant">Stok fisik: {{ $productData['stock'] ?? 0 }} · Dipesan: {{ $productData['reserved_stock'] ?? 0 }} · Minimum: {{ $productData['minimum_stock'] ?? 0 }}</native:text>
                @if (! empty($productData['is_low_stock']))
                    <native:badge label="Stok Menipis" variant="destructive" />
                @endif
            </native:column>

            <native:column class="w-full gap-2 mt-2">
                <native:button label="Stok Masuk" icon="add" @navigate="'/products/' . $productData['id'] . '/stock-in'" />
                <native:button label="Ubah Produk" variant="secondary" icon="edit" @navigate="'/products/' . $productData['id'] . '/edit'" />
                <native:button label="Nonaktifkan" variant="destructive" icon="delete" @press="deactivate" />
                <native:button label="Riwayat Stok" variant="ghost" @navigate="'/stock-movements'" />
            </native:column>
        @endif
    </native:column>
</native:refreshable>
