<native:column class="w-full h-full gap-4 p-4 bg-theme-background safe-area">
    @if ($error !== '')
        <native:column class="w-full p-3 rounded-xl bg-red-100 gap-2">
            <native:text class="text-sm font-medium text-red-900">{{ $error }}</native:text>
            <native:text class="text-xs text-red-800">Pastikan status export sudah selesai (completed) sebelum mengunduh.</native:text>
        </native:column>
    @elseif ($loading)
        <native:column class="w-full center gap-3 py-10">
            <native:activity-indicator size="lg" />
            <native:text class="text-sm text-theme-on-surface-variant">Mengunduh file...</native:text>
        </native:column>
    @else
        <native:column class="w-full p-4 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
            <native:icon name="download" :size="32" class="text-theme-primary" />
            <native:text class="text-base font-bold text-theme-on-surface">{{ $fileName }}</native:text>
            <native:text class="text-sm text-theme-on-surface-variant">{{ $notice }}</native:text>
        </native:column>
    @endif

    <native:button label="Kembali" variant="secondary" @navigate.back />
</native:column>
