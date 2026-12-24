<native:refreshable @refresh="refresh" class="w-full bg-theme-background">
    <native:column class="w-full gap-3 p-4 safe-area">
        <native:text class="text-xl font-bold text-theme-on-background">Pergerakan Stok</native:text>

        <native:bare-text-input placeholder="Cari produk atau referensi..." leading-icon="search" native:model.debounce.300ms="search" />

        <native:row class="w-full gap-2">
            <native:button label="Semua" :variant="$type === '' ? 'primary' : 'secondary'" size="sm" @press="setType('')" />
            <native:button label="Masuk" :variant="$type === 'in' ? 'primary' : 'secondary'" size="sm" @press="setType('in')" />
            <native:button label="Keluar" :variant="$type === 'out' ? 'primary' : 'secondary'" size="sm" @press="setType('out')" />
        </native:row>

        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        @if ($loading)
            <native:column class="w-full center py-8"><native:activity-indicator /></native:column>
        @elseif ($movements === [])
            <native:column class="w-full center py-10">
                <native:text class="text-sm text-theme-on-surface-variant">Belum ada pergerakan stok.</native:text>
            </native:column>
        @else
            <native:column class="w-full gap-2">
                @foreach ($movements as $movement)
                    <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                        <native:row class="w-full items-center justify-between">
                            <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $movement['product']['name'] ?? ('Produk #'.($movement['product_id'] ?? '?')) }}</native:text>
                            <native:badge :label="$this->statusLabel($movement['type'] ?? null)" :variant="$this->statusVariant($movement['type'] ?? null)" />
                        </native:row>
                        <native:row class="w-full items-center justify-between">
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $this->date($movement['created_at'] ?? null) }}</native:text>
                            <native:text class="text-sm font-bold text-theme-primary">{{ ($movement['type'] ?? '') === 'out' ? '-' : '+' }}{{ $movement['quantity'] ?? 0 }}</native:text>
                        </native:row>
                        @if (! empty($movement['reference']))
                            <native:text class="text-xs text-theme-on-surface-variant">Ref: {{ $movement['reference'] }}</native:text>
                        @endif
                    </native:column>
                @endforeach
            </native:column>

            @if ($page > 1 || $page < $lastPage)
                <native:row class="w-full items-center justify-between">
                    <native:button label="Sebelumnya" variant="secondary" size="sm" :disabled="$page <= 1" @press="previousPage" />
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $page }} / {{ $lastPage }}</native:text>
                    <native:button label="Berikutnya" variant="secondary" size="sm" :disabled="$page >= $lastPage" @press="nextPage" />
                </native:row>
            @endif
        @endif
    </native:column>
</native:refreshable>
