<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-4 p-4 safe-area">
        <native:column class="w-full p-4 gap-1 rounded-xl bg-theme-surface border border-theme-outline">
            <native:text class="text-xs font-semibold text-theme-on-surface-variant">PRODUK</native:text>
            <native:text class="text-lg font-bold text-theme-on-surface">{{ $productData['name'] ?? 'Memuat...' }}</native:text>
            <native:text class="text-sm text-theme-on-surface-variant">Stok saat ini: {{ $productData['stock'] ?? 0 }}</native:text>
        </native:column>

        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        <native:outlined-text-input label="Jumlah Masuk" placeholder="0" keyboard="number" native:model.blur="quantity" />
        <native:outlined-text-input label="Referensi (opsional)" placeholder="No. PO / invoice" native:model.blur="reference" />
        <native:outlined-text-input label="Catatan (opsional)" multiline :max-lines="3" native:model.blur="note" />

        <native:button label="Simpan Stok Masuk" icon="save" :loading="$saving" @press="submit" class="w-full" />
    </native:column>
</native:scroll-view>
