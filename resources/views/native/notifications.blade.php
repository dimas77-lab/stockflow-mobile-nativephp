<native:refreshable @refresh="refresh" class="w-full bg-theme-background">
    <native:column class="w-full gap-3 p-4 safe-area">
        <native:row class="w-full items-center justify-between">
            <native:text class="text-xl font-bold text-theme-on-background">Notifikasi</native:text>
            @if ($unreadCount > 0)
                <native:button label="Tandai Dibaca" variant="secondary" size="sm" @press="markAllRead" />
            @endif
        </native:row>

        @if ($error !== '')
            <native:column class="w-full p-3 rounded-xl bg-red-100">
                <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            </native:column>
        @endif

        @if ($loading)
            <native:column class="w-full center py-8"><native:activity-indicator /></native:column>
        @elseif ($notifications === [])
            <native:column class="w-full center gap-2 py-10">
                <native:icon name="notifications" :size="40" class="text-theme-on-surface-variant" />
                <native:text class="text-sm text-theme-on-surface-variant">Belum ada notifikasi.</native:text>
            </native:column>
        @else
            <native:column class="w-full gap-2">
                @foreach ($notifications as $notification)
                    <native:column class="w-full p-3 gap-1 rounded-xl bg-theme-surface border border-theme-outline">
                        <native:row class="w-full items-center justify-between">
                            <native:text class="text-sm font-bold text-theme-on-surface" :max-lines="1">{{ $notification['data']['title'] ?? $notification['title'] ?? $notification['type'] ?? 'Notifikasi' }}</native:text>
                            @if (empty($notification['read_at']) && empty($notification['is_read']))
                                <native:badge label="Baru" variant="accent" />
                            @endif
                        </native:row>
                        @if (! empty($notification['data']['body']) || ! empty($notification['body']) || ! empty($notification['message']))
                            <native:text class="text-sm text-theme-on-surface-variant">{{ $notification['data']['body'] ?? $notification['body'] ?? $notification['message'] }}</native:text>
                        @endif
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $this->date($notification['created_at'] ?? null) }}</native:text>
                        @if (! empty($notification['id']) && (empty($notification['read_at']) && empty($notification['is_read'])))
                            <native:button label="Tandai Dibaca" variant="ghost" size="sm" @press="markRead('{{ $notification['id'] }}')" />
                        @endif
                    </native:column>
                @endforeach
            </native:column>
        @endif
    </native:column>
</native:refreshable>
