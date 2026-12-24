<native:column class="w-full h-full bg-theme-background">
    <native:refreshable @refresh="refresh" class="w-full">
        <native:column class="w-full gap-3 p-4 safe-area">
            <native:row class="w-full items-center justify-between">
                <native:text class="text-xl font-bold text-theme-on-background">Users</native:text>
                <native:button label="Tambah" icon="add" size="sm" @navigate="'/admin/users/create'" />
            </native:row>

            <native:bare-text-input placeholder="Cari nama atau email..." leading-icon="search" native:model.debounce.300ms="search" />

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
                <native:column class="w-full center py-8"><native:activity-indicator /></native:column>
            @elseif ($users === [])
                <native:text class="text-sm text-theme-on-surface-variant">Belum ada user.</native:text>
            @else
                <native:column class="w-full gap-2">
                    @foreach ($users as $user)
                        <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                            <native:row class="w-full items-center justify-between">
                                <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $user['name'] ?? '-' }}</native:text>
                                <native:badge :label="($user['is_active'] ?? true) ? 'Aktif' : 'Nonaktif'" :variant="($user['is_active'] ?? true) ? 'success' : 'destructive'" />
                            </native:row>
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $user['email'] ?? '' }} · {{ $user['role']['name'] ?? '-' }}</native:text>
                            <native:row class="w-full gap-2">
                                <native:button label="Ubah" variant="secondary" size="sm" @navigate="'/admin/users/' . $user['id'] . '/edit'" />
                                <native:button label="Nonaktifkan" variant="destructive" size="sm" @press="deactivate('{{ $user['id'] }}')" />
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
