<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-3 p-4 safe-area">
        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        <native:outlined-text-input label="Nama Pelanggan" native:model.blur="customerName" />
        <native:outlined-text-input label="Telepon (opsional)" keyboard="phone" native:model.blur="customerPhone" />
        <native:outlined-text-input label="Email (opsional)" keyboard="email" native:model.blur="customerEmail" />

        <native:text class="text-base font-bold text-theme-on-background mt-1">Item Order</native:text>

        @for ($n = 1; $n <= 5; $n++)
            @if ($itemCount >= $n)
                <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                    <native:text class="text-xs font-semibold text-theme-on-surface-variant">Item {{ $n }}</native:text>
                    <native:outlined-text-input label="Product ID" keyboard="number" native:model.blur="productId{{ $n }}" />
                    <native:outlined-text-input label="Jumlah" keyboard="number" native:model.blur="quantity{{ $n }}" />
                </native:column>
            @endif
        @endfor

        <native:row class="w-full gap-2">
            <native:button label="Tambah Item" variant="secondary" icon="add" size="sm" :disabled="$itemCount >= 5" @press="addItem" />
            <native:button label="Hapus Item" variant="ghost" icon="delete" size="sm" :disabled="$itemCount <= 1" @press="removeLastItem" />
        </native:row>

        <native:outlined-text-input label="Catatan (opsional)" multiline :max-lines="3" native:model.blur="notes" />

        <native:button label="Simpan Draft Order" icon="save" :loading="$saving" @press="save" class="w-full mt-2" />
    </native:column>
</native:scroll-view>
