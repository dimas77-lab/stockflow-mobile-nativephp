<native:column class="w-full h-full bg-theme-background">
    <native:refreshable @refresh="refresh" class="w-full">
        <native:column class="w-full gap-3 p-4 safe-area">
            <native:text class="text-xl font-bold text-theme-on-background">Permission Access</native:text>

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
                <native:text class="text-sm font-bold text-theme-on-surface">{{ $editingId ? 'Ubah Permission' : 'Tambah Permission' }}</native:text>
                <native:outlined-text-input label="Nama Permission" native:model.blur="permissionName" />
                <native:outlined-text-input label="Parent ID (opsional)" keyboard="number" native:model.blur="parentId" />
                <native:outlined-text-input label="Submit Action (opsional)" native:model.blur="submitAction" />
                <native:row class="w-full gap-2 mt-1">
                    <native:button label="Simpan" icon="save" size="sm" :loading="$saving" @press="save" />
                    @if ($editingId)
                        <native:button label="Batal" variant="secondary" size="sm" @press="resetForm" />
                    @endif
                </native:row>
            </native:column>

            <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                <native:text class="text-xs font-semibold text-theme-on-surface-variant">TOGGLE AKSES (PILIH ROLE / USER, LALU TEKAN ITEM)</native:text>
                @if ($roleOptions !== [])
                    <native:select label="Role" :options="$roleOptions" placeholder="Pilih role" native:model="selectedRole" />
                @endif
                @if ($userOptions !== [])
                    <native:select label="User" :options="$userOptions" placeholder="Pilih user" native:model="selectedUser" />
                @endif
            </native:column>

            <native:bare-text-input placeholder="Cari permission..." leading-icon="search" native:model.debounce.300ms="search" />

            @if ($loading)
                <native:column class="w-full center py-6"><native:activity-indicator /></native:column>
            @elseif ($items === [])
                <native:text class="text-sm text-theme-on-surface-variant">Belum ada permission access.</native:text>
            @else
                <native:column class="w-full gap-2">
                    @foreach ($items as $item)
                        <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                            <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $item['permission_access_name'] ?? '-' }}</native:text>
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $item['permission_access_full_route_name'] ?? '' }}</native:text>
                            <native:row class="w-full gap-2">
                                <native:button label="Toggle Role" variant="secondary" size="sm" @press="toggleRole('{{ $item['id'] }}')" />
                                <native:button label="Toggle User" variant="secondary" size="sm" @press="toggleUser('{{ $item['id'] }}')" />
                            </native:row>
                            <native:row class="w-full gap-2">
                                <native:button label="Ubah" variant="ghost" size="sm" @press="editItem('{{ $item['id'] }}')" />
                                <native:button label="Hapus" variant="destructive" size="sm" @press="destroy('{{ $item['id'] }}')" />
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
