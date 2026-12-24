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
            <native:column class="w-full center py-10"><native:activity-indicator size="lg" /></native:column>
        @elseif ($orderData !== [])
            <native:column class="w-full p-4 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-lg font-bold text-theme-on-surface">{{ $orderData['order_number'] ?? ('Order #'.($orderData['id'] ?? '?')) }}</native:text>
                    <native:badge :label="$this->statusLabel($orderData['status'] ?? null)" :variant="$this->statusVariant($orderData['status'] ?? null)" />
                </native:row>
                <native:text class="text-xs text-theme-on-surface-variant">Pelanggan: {{ $orderData['customer_name'] ?? '-' }}</native:text>
                @if (! empty($orderData['customer_phone']))
                    <native:text class="text-xs text-theme-on-surface-variant">Telepon: {{ $orderData['customer_phone'] }}</native:text>
                @endif
                @if (! empty($orderData['notes']))
                    <native:text class="text-xs text-theme-on-surface-variant">Catatan: {{ $orderData['notes'] }}</native:text>
                @endif
                <native:text class="text-xs text-theme-on-surface-variant">{{ $this->date($orderData['created_at'] ?? null) }}</native:text>
            </native:column>

            <native:column class="w-full gap-2">
                <native:text class="text-base font-bold text-theme-on-background">Item Order</native:text>
                @foreach ($orderData['items'] ?? [] as $item)
                    <native:column class="w-full p-3 gap-1 rounded-xl bg-theme-surface border border-theme-outline">
                        <native:row class="w-full items-center justify-between">
                            <native:text class="text-sm font-semibold text-theme-on-surface" :max-lines="1">{{ $item['product_name_snapshot'] ?? $item['product']['name'] ?? ('Produk #'.($item['product_id'] ?? '?')) }}</native:text>
                            <native:text class="text-sm font-bold text-theme-primary">{{ $this->money($item['subtotal'] ?? 0) }}</native:text>
                        </native:row>
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $item['quantity'] ?? 0 }} × {{ $this->money($item['unit_price'] ?? 0) }}</native:text>
                    </native:column>
                @endforeach
            </native:column>

            <native:row class="w-full items-center justify-between p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:text class="text-sm font-semibold text-theme-on-surface">Grand Total</native:text>
                <native:text class="text-xl font-bold text-theme-primary">{{ $this->money($orderData['grand_total'] ?? $orderData['subtotal'] ?? 0) }}</native:text>
            </native:row>

            @if (($orderData['status'] ?? '') === 'draft')
                <native:column class="w-full gap-2">
                    <native:button label="Ubah Draft" variant="secondary" icon="edit" @navigate="'/orders/' . $orderData['id'] . '/edit'" />
                    <native:button label="Konfirmasi Order" icon="check" :loading="$acting" @press="confirm" />
                    <native:button label="Batalkan" variant="destructive" :loading="$acting" @press="cancel" />
                </native:column>
            @elseif (($orderData['status'] ?? '') === 'confirmed')
                <native:column class="w-full gap-2">
                    <native:button label="Selesaikan Order (Fulfil)" icon="check" :loading="$acting" @press="fulfil" />
                    <native:button label="Batalkan" variant="destructive" :loading="$acting" @press="cancel" />
                </native:column>
            @endif
        @endif
    </native:column>
</native:refreshable>
