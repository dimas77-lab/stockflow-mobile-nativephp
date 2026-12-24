<native:column class="w-full h-full bg-theme-background">
    <native:refreshable @refresh="refresh" class="w-full">
        <native:column class="w-full gap-3 p-4 safe-area">
            <native:text class="text-xl font-bold text-theme-on-background">Permission Fails</native:text>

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

            @if ($selectedFail !== [])
                <native:column class="w-full p-4 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                    <native:row class="w-full items-center justify-between">
                        <native:text class="text-sm font-bold text-theme-on-surface">Detail #{{ $selectedFail['id'] ?? '?' }}</native:text>
                        <native:text class="text-xs font-semibold text-theme-primary" @press="closeDetail">Tutup</native:text>
                    </native:row>
                    <native:text class="text-xs text-theme-on-surface-variant">User: {{ $selectedFail['user']['name'] ?? $selectedFail['users_id'] ?? '-' }}</native:text>
                    <native:text class="text-xs text-theme-on-surface-variant">Permission: {{ $selectedFail['permission_access']['permission_access_name'] ?? $selectedFail['permission_accesses_id'] ?? '-' }}</native:text>
                    <native:text class="text-xs text-theme-on-surface-variant">Route: {{ $selectedFail['permission_fail_current_route'] ?? '-' }}</native:text>
                    <native:text class="text-xs text-theme-on-surface-variant">URL: {{ $selectedFail['permission_fail_full_url'] ?? '-' }}</native:text>
                    <native:text class="text-xs text-theme-on-surface-variant">Status: {{ $selectedFail['permission_fail_status'] ?? '-' }} · Hits: {{ $selectedFail['hits'] ?? 0 }}</native:text>
                </native:column>
            @endif

            <native:bare-text-input placeholder="Cari route atau URL..." leading-icon="search" native:model.debounce.300ms="search" />

            @if ($loading)
                <native:column class="w-full center py-6"><native:activity-indicator /></native:column>
            @elseif ($fails === [])
                <native:text class="text-sm text-theme-on-surface-variant">Belum ada log permission fail.</native:text>
            @else
                <native:column class="w-full gap-2">
                    @foreach ($fails as $fail)
                        <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                            <native:row class="w-full items-center justify-between">
                                <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $fail['permission_fail_current_route'] ?? ('Fail #'.($fail['id'] ?? '?')) }}</native:text>
                                <native:badge :label="($fail['permission_fail_status'] ?? '-')" variant="destructive" />
                            </native:row>
                            <native:text class="text-xs text-theme-on-surface-variant">{{ $fail['user']['name'] ?? $fail['users_id'] ?? '-' }} · {{ $fail['hits'] ?? 0 }} hits · {{ $this->date($fail['created_at'] ?? null) }}</native:text>
                            <native:row class="w-full gap-2">
                                <native:button label="Detail" variant="secondary" size="sm" @press="showFail('{{ $fail['id'] }}')" />
                                <native:button label="Hapus" variant="destructive" size="sm" @press="destroy('{{ $fail['id'] }}')" />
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
