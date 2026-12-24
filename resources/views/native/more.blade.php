<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-4 p-4 safe-area">
        <native:column class="w-full gap-2 p-4 rounded-xl bg-theme-surface border border-theme-outline">
            <native:row class="w-full items-center justify-between">
                <native:column class="gap-1">
                    <native:text class="text-base font-bold text-theme-on-surface">{{ $currentUser['name'] ?? 'Pengguna' }}</native:text>
                    <native:text class="text-xs text-theme-on-surface-variant">{{ $currentUser['email'] ?? '' }}</native:text>
                </native:column>
                <native:badge :label="$currentUser['role']['name'] ?? 'User'" variant="primary" />
            </native:row>
            <native:text class="text-xs text-theme-on-surface-variant mt-1">API: {{ $this->api()->baseUrl() }}</native:text>
        </native:column>

        <native:column class="w-full gap-2">
            <native:text class="text-base font-bold text-theme-on-background">Menu</native:text>

            <native:pressable @navigate="'/stock-movements'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Pergerakan Stok</native:text>
                    <native:icon name="history" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>

            <native:pressable @navigate="'/reports'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Laporan & Export</native:text>
                    <native:icon name="report" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>

            <native:pressable @navigate="'/notifications'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Notifikasi</native:text>
                    <native:icon name="notifications" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>
        </native:column>

        <native:column class="w-full gap-2">
            <native:text class="text-base font-bold text-theme-on-background">Administrasi</native:text>

            <native:pressable @navigate="'/admin/users'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Users</native:text>
                    <native:icon name="people" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>

            <native:pressable @navigate="'/admin/roles'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Roles</native:text>
                    <native:icon name="group" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>

            <native:pressable @navigate="'/admin/permission-access'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Permission Access</native:text>
                    <native:icon name="settings" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>

            <native:pressable @navigate="'/admin/permission-fails'" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
                <native:row class="w-full items-center justify-between">
                    <native:text class="text-sm font-semibold text-theme-on-surface">Permission Fails</native:text>
                    <native:icon name="warning" :size="18" class="text-theme-primary" />
                </native:row>
            </native:pressable>
        </native:column>

        <native:button label="Keluar" variant="destructive" icon="logout" @press="logout" class="w-full mt-2" />
    </native:column>
</native:scroll-view>
