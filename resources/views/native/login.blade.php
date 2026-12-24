<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-5 p-6 safe-area">
        <native:column class="gap-2 mt-8">
            <native:column class="w-14 h-14 rounded-2xl bg-theme-primary center">
                <native:icon name="inventory" :size="28" color="#FFFFFF" />
            </native:column>
            <native:text class="text-3xl font-bold text-theme-on-background mt-3">StockFlow</native:text>
            <native:text class="text-base text-theme-on-surface-variant">Manajemen stok, order, dan laporan dalam satu aplikasi.</native:text>
        </native:column>

        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        <native:column class="w-full gap-3">
            <native:outlined-text-input
                label="Email"
                placeholder="nama@perusahaan.com"
                keyboard="email"
                content-type="username"
                native:model.blur="email"
            />
            <native:outlined-text-input
                label="Password"
                placeholder="Masukkan password"
                secure
                revealable
                content-type="password"
                native:model.blur="password"
                @submit="login"
            />
            <native:button
                label="Masuk"
                icon="login"
                :loading="$submitting"
                @press="login"
                class="w-full mt-2"
            />
        </native:column>

        <native:column class="w-full gap-1 mt-4 p-3 rounded-xl bg-theme-surface">
            <native:text class="text-xs font-semibold text-theme-on-surface-variant">SERVER API</native:text>
            <native:text class="text-sm font-medium text-theme-on-surface">{{ $this->api()->baseUrl() }}</native:text>
            <native:text class="text-xs text-theme-on-surface-variant">Ubah STOCKFLOW_API_DOMAIN di .env untuk mengganti backend.</native:text>
        </native:column>
    </native:column>
</native:scroll-view>
