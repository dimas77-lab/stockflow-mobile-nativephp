<?php

namespace App\NativeComponents;

class Dashboard extends StockflowScreen
{
    public array $cards = [];

    public array $orderStatuses = [];

    public array $lowStockProducts = [];

    public array $topProducts = [];

    public array $recentExports = [];

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Dashboard';
    }

    public function mount(): void
    {
        parent::mount();
        $this->load();
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/dashboard'), function ($result) {
            $data = $result->data;
            $statuses = is_array($data['orders_by_status'] ?? null) ? $data['orders_by_status'] : [];
            $totalOrders = (int) array_sum(array_map('intval', $statuses));

            $this->cards = [
                [
                    'label' => 'Penjualan Hari Ini',
                    'value' => $this->money($data['today_sales'] ?? 0),
                    'icon' => 'chart',
                    'caption' => 'Total omzet order selesai hari ini',
                ],
                [
                    'label' => 'Total Order',
                    'value' => number_format($totalOrders, 0, ',', '.'),
                    'icon' => 'orders',
                    'caption' => 'Semua order yang tercatat',
                ],
                [
                    'label' => 'Stok Menipis',
                    'value' => number_format(count($this->listOf($data['low_stock_products'] ?? [])), 0, ',', '.'),
                    'icon' => 'products',
                    'caption' => 'Produk di bawah / sama dengan minimum',
                ],
            ];

            $this->orderStatuses = array_slice($statuses, 0, 6, true);
            $this->lowStockProducts = $this->listOf($data['low_stock_products'] ?? []);
            $this->topProducts = $this->listOf($data['top_products_month'] ?? $data['top_products_this_month'] ?? []);
            $this->recentExports = $this->listOf($data['recent_exports'] ?? []);
        });

        $this->loading = false;
    }

    public function refresh(): void
    {
        $this->load();
    }

    protected function listOf(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_is_list($value) ? array_slice($value, 0, 5) : [$value];
    }
}
