<native:column class="w-full h-full bg-theme-background">
    <native:refreshable @refresh="refresh" class="w-full">
        <native:column class="w-full gap-3 p-4 safe-area">
            <native:text class="text-xl font-bold text-theme-on-background">Roles</native:text>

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

            <native:column class="w-full p-4 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                <native:text class="text-sm font-bold text-theme-on-surface">{{ $editingRoleId ? 'Ubah Role' : 'Tambah Role' }}</native:text>
                <native:outlined-text-input label="Nama Role" native:model.blur="roleName" />
                <native:outlined-text-input label="Deskripsi (opsional)" native:model.blur="roleDescription" />
                <native:toggle label="Super Admin" :value="$isSuperAdmin" @change="toggleSuperAdmin" />
                <native:row class="w-full gap-2 mt-1">
                    <native:button label="Simpan" icon="save" size="sm" :loading="$saving" @press="save" />
                    @if ($editingRoleId)
                        <native:button label="Batal" variant="secondary" size="sm" @press="resetForm" />
                    @endif
                </native:row>
            </native:column>

            <native:bare-text-input placeholder="Cari role..." leading-icon="search" native:model.debounce.300ms="search" />

            @if ($loading)
                <native:column class="w-full center py-6"><native:activity-indicator /></native:column>
            @elseif ($roles === [])
                <native:text class="text-sm text-theme-on-surface-variant">Belum ada role.</native:text>
            @else
                <native:column class="w-full gap-2">
                    @foreach ($roles as $role)
                        <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                            <native:row class="w-full items-center justify-between">
                                <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $role['name'] ?? '-' }}</native:text>
                                @if (! empty($role['is_super_admin']))
                                    <native:badge label="Super Admin" variant="accent" />
                                @endif
                            </native:row>
                            @if (! empty($role['description']))
                                <native:text class="text-xs text-theme-on-surface-variant">{{ $role['description'] }}</native:text>
                            @endif
                            <native:text class="text-xs text-theme-on-surface-variant">Slug: {{ $role['slug'] ?? '-' }}</native:text>
                            <native:row class="w-full gap-2">
                                <native:button label="Ubah" variant="secondary" size="sm" @press="editRole('{{ $role['id'] }}')" />
                                <native:button label="Hapus" variant="destructive" size="sm" @press="destroy('{{ $role['id'] }}')" />
                            </native:row>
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
</native:column>
