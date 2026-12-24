<?php

namespace App\NativeComponents;

class Reports extends StockflowScreen
{
    public array $exports = [];

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $format = 'xlsx';

    public bool $loading = true;

    public bool $queuing = false;

    public function navTitle(): string
    {
        return 'Laporan & Export';
    }

    public function mount(): void
    {
        parent::mount();
        $this->load();
    }

    public function refresh(): void
    {
        $this->load();
    }

    public function setFormat(string $format): void
    {
        $this->format = $format;
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/reports/orders/exports', ['per_page' => 20]), function ($result) {
            $this->exports = $result->items();
        });

        $this->loading = false;
    }

    public function queueExport(): void
    {
        $this->error = '';
        $this->notice = '';
        $this->queuing = true;

        $this->handle($this->apiPost('/reports/orders/export', [
            'date_from' => $this->dateFrom ?: null,
            'date_to' => $this->dateTo ?: null,
            'format' => $this->format,
        ]), function () {
            $this->notice = 'Export ditambahkan ke antrean. Tarik ke bawah untuk memeriksa status.';
            $this->load();
        });

        $this->queuing = false;
    }
}
