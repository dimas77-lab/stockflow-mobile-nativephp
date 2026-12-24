<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-3 p-4 safe-area">
        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        <native:outlined-text-input label="Nama" native:model.blur="name" />
        <native:outlined-text-input label="Email" keyboard="email" native:model.blur="email" />
        @if ($roleOptions !== [])
            <native:select label="Role" :options="$roleOptions" placeholder="Pilih role" native:model="roleLabel" />
        @endif
        <native:outlined-text-input label="Password" secure :revealable="true" native:model.blur="password" />
        <native:outlined-text-input label="Konfirmasi Password" secure :revealable="true" native:model.blur="passwordConfirmation" />
        <native:toggle label="User Aktif" :value="$isActive" @change="toggleActive" />

        <native:button label="Simpan User" icon="save" :loading="$saving" @press="save" class="w-full mt-2" />
    </native:column>
</native:scroll-view>
