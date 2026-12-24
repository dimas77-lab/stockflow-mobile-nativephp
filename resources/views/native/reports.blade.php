<native:refreshable @refresh="refresh" class="w-full bg-theme-background">
    <native:column class="w-full gap-4 p-4 safe-area">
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
            <native:text class="text-base font-bold text-theme-on-surface">Buat Export Order</native:text>
            <native:outlined-text-input label="Dari Tanggal (YYYY-MM-DD)" native:model.blur="dateFrom" />
            <native:outlined-text-input label="Sampai Tanggal (YYYY-MM-DD)" native:model.blur="dateTo" />
            <native:row class="w-full gap-2">
                <native:button label="XLSX" :variant="$format === 'xlsx' ? 'primary' : 'secondary'" size="sm" @press="setFormat('xlsx')" />
                <native:button label="CSV" :variant="$format === 'csv' ? 'primary' : 'secondary'" size="sm" @press="setFormat('csv')" />
            </native:row>
            <native:button label="Antrikan Export" icon="download" :loading="$queuing" @press="queueExport" class="w-full mt-1" />
        </native:column>

        <native:text class="text-base font-bold text-theme-on-background">Riwayat Export</native:text>

        @if ($loading)
            <native:column class="w-full center py-6"><native:activity-indicator /></native:column>
        @elseif ($exports === [])
            <native:text class="text-sm text-theme-on-surface-variant">Belum ada riwayat export.</native:text>
        @else
            <native:column class="w-full gap-2">
                @foreach ($exports as $export)
                    <native:column class="w-full p-3 gap-2 rounded-xl bg-theme-surface border border-theme-outline">
                        <native:row class="w-full items-center justify-between">
                            <native:text class="text-sm font-bold text-theme-on-surface">Export {{ strtoupper((string) ($export['format'] ?? 'xlsx')) }} #{{ $export['id'] ?? '?' }}</native:text>
                            <native:badge :label="$this->statusLabel($export['status'] ?? null)" :variant="$this->statusVariant($export['status'] ?? null)" />
                        </native:row>
                        <native:text class="text-xs text-theme-on-surface-variant">{{ $this->date($export['created_at'] ?? null) }}</native:text>
                        @if (! empty($export['error_message']))
                            <native:text class="text-xs text-red-700">{{ $export['error_message'] }}</native:text>
                        @endif
                        @if (($export['status'] ?? '') === 'completed' && ! empty($export['file_path']))
                            <native:button
                                label="Unduh File"
                                variant="secondary"
                                icon="download"
                                size="sm"
                                @navigate="'/reports/' . $export['id'] . '/download'"
                            />
                        @endif
                    </native:column>
                @endforeach
            </native:column>
        @endif
    </native:column>
</native:refreshable>
