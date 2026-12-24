<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-3 p-4 safe-area">
        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        <native:outlined-text-input label="Nama Produk" native:model.blur="name" />
        <native:outlined-text-input label="SKU" native:model.blur="sku" />
        <native:outlined-text-input label="Kategori" native:model.blur="category" />
        <native:outlined-text-input label="Harga" keyboard="decimal" native:model.blur="price" />
        @if (! $productId)
            <native:outlined-text-input label="Stok Awal" keyboard="number" native:model.blur="stock" />
        @endif
        <native:outlined-text-input label="Minimum Stok" keyboard="number" native:model.blur="minimumStock" />
        <native:toggle label="Produk Aktif" :value="$isActive" @change="toggleActive" />

        <native:button label="Simpan Produk" icon="save" :loading="$saving" @press="save" class="w-full mt-2" />
    </native:column>
</native:scroll-view>
