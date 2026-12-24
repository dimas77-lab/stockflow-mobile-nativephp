<native:column class="w-full h-full bg-theme-background">
    <native:refreshable @refresh="refresh" class="w-full">
        <native:column class="w-full gap-3 p-4 safe-area">
            <native:row class="w-full items-center justify-between">
                <native:text class="text-xl font-bold text-theme-on-background">Order</native:text>
                <native:button label="Buat Order" icon="add" size="sm" @navigate="'/orders/create'" />
            </native:row>

            <native:bare-text-input placeholder="Cari nomor order..." leading-icon="search" native:model.debounce.300ms="search" />

            <native:scroll-view axis="horizontal" :shows-indicators="false">
                <native:row class="gap-2">
                    <native:button label="Semua" :variant="$status === '' ? 'primary' : 'secondary'" size="sm" @press="setStatus('')" />
                    <native:button label="Draft" :variant="$status === 'draft' ? 'primary' : 'secondary'" size="sm" @press="setStatus('draft')" />
                    <native:button label="Dikonfirmasi" :variant="$status === 'confirmed' ? 'primary' : 'secondary'" size="sm" @press="setStatus('confirmed')" />
                    <native:button label="Selesai" :variant="$status === 'fulfilled' ? 'primary' : 'secondary'" size="sm" @press="setStatus('fulfilled')" />
                    <native:button label="Batal" :variant="$status === 'cancelled' ? 'primary' : 'secondary'" size="sm" @press="setStatus('cancelled')" />
                </native:row>
            </native:scroll-view>

            @if ($error !== '')
                <native:column class="w-full p-3 rounded-xl bg-red-100">
                    <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
                </native:column>
            @endif

            @if ($loading)
                <native:column class="w-full center py-8"><native:activity-indicator /></native:column>
            @elseif ($orders === [])
                <native:column class="w-full center gap-2 py-10">
                    <native:icon name="orders" :size="40" class="text-theme-on-surface-variant" />
                    <native:text class="text-base font-semibold text-theme-on-surface">Belum ada order</native:text>
                </native:column>
            @else
                <native:column class="w-full gap-2">
                    @foreach ($orders as $order)
                        <native:pressable @navigate="'/orders/' . $order['id']" class="w-full p-3 rounded-xl bg-theme-surface border border-theme-outline">
                            <native:column class="w-full gap-2">
                                <native:row class="w-full items-center justify-between">
                                    <native:text class="text-sm font-bold text-theme-on-surface">{{ $order['order_number'] ?? ('Order #'.($order['id'] ?? '?')) }}</native:text>
                                    <native:badge :label="$this->statusLabel($order['status'] ?? null)" :variant="$this->statusVariant($order['status'] ?? null)" />
                                </native:row>
                                <native:row class="w-full items-center justify-between">
                                    <native:text class="text-xs text-theme-on-surface-variant">{{ $order['customer_name'] ?? '' }} · {{ $this->date($order['created_at'] ?? null) }}</native:text>
                                    <native:text class="text-sm font-bold text-theme-primary">{{ $this->money($order['grand_total'] ?? 0) }}</native:text>
                                </native:row>
                            </native:column>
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
