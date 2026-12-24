<native:column class="w-full h-full bg-theme-background">
    <native:refreshable @refresh="refresh" class="w-full">
        <native:column class="w-full gap-3 p-4 safe-area">
            <native:row class="w-full items-center justify-between">
                <native:text class="text-xl font-bold text-theme-on-background">Produk</native:text>
                <native:button label="Tambah" icon="add" size="sm" @navigate="'/products/create'" />
            </native:row>

            <native:bare-text-input
                placeholder="Cari nama atau SKU..."
                leading-icon="search"
                native:model.debounce.300ms="search"
            />

            <native:row class="w-full gap-2">
                <native:button
                    :label="$lowStockOnly ? 'Stok Menipis ✓' : 'Stok Menipis'"
                    :variant="$lowStockOnly ? 'primary' : 'secondary'"
                    size="sm"
                    @press="toggleLowStock"
                />
                <native:button
                    :label="$activeOnly ? 'Aktif ✓' : 'Aktif'"
                    :variant="$activeOnly ? 'primary' : 'secondary'"
                    size="sm"
                    @press="toggleActive"
                />
            </native:row>

            @if ($error !== '')
                <native:column class="w-full p-3 rounded-xl bg-red-100">
                    <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
                </native:column>
            @endif

            @if ($loading)
                <native:column class="w-full center py-8">
                    <native:activity-indicator />
                </native:column>
            @elseif ($products === [])
                <native:column class="w-full center gap-2 py-10">
                    <native:icon name="products" :size="40" class="text-theme-on-surface-variant" />
                    <native:text class="text-base font-semibold text-theme-on-surface">Belum ada produk</native:text>
                </native:column>
            @else
                <native:column class="w-full gap-2">
                    @foreach ($products as $product)
                        <native:pressable @navigate="'/products/' . $product['id']" class="w-full p-3 rounded-xl bg-theme-surface border border-theme-outline">
                            <native:row class="w-full items-center justify-between gap-3">
                                <native:column class="gap-1" :flex-grow="1">
                                    <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $product['name'] ?? 'Produk' }}</native:text>
                                    <native:text class="text-xs text-theme-on-surface-variant">{{ $product['sku'] ?? '-' }} · {{ $product['category'] ?? '-' }} · {{ $this->money($product['price'] ?? 0) }}</native:text>
                                </native:column>
                                <native:column class="items-end gap-1">
                                    <native:text class="text-sm font-bold {{ ($product['is_low_stock'] ?? false) ? 'text-red-700' : 'text-theme-primary' }}">{{ $product['available_stock'] ?? $product['stock'] ?? 0 }} stk</native:text>
                                    @if (! ($product['is_active'] ?? true))
                                        <native:badge label="Nonaktif" variant="destructive" />
                                    @endif
                                </native:column>
                            </native:row>
                        </native:pressable>
                    @endforeach
                </native:column>

                @if ($page > 1 || $page < $lastPage)
                    <native:row class="w-full items-center justify-between mt-2">
                        <native:button label="Sebelumnya" variant="secondary" size="sm" :disabled="$page <= 1" @press="previousPage" />
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $page }} / {{ $lastPage }}</native:text>
                        <native:button label="Berikutnya" variant="secondary" size="sm" :disabled="$page >= $lastPage" @press="nextPage" />
                    </native:row>
                @endif
            @endif
        </native:column>
    </native:refreshable>
</native:column>
