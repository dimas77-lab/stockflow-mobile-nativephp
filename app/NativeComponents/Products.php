<?php

namespace App\NativeComponents;

class Products extends StockflowScreen
{
    public string $search = '';

    public string $category = '';

    public bool $lowStockOnly = false;

    public bool $activeOnly = false;

    public int $page = 1;

    public int $lastPage = 1;

    public array $products = [];

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Produk';
    }

    public function mount(): void
    {
        parent::mount();
        $this->load();
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
        $this->load();
    }

    public function toggleLowStock(): void
    {
        $this->lowStockOnly = ! $this->lowStockOnly;
        $this->page = 1;
        $this->load();
    }

    public function toggleActive(): void
    {
        $this->activeOnly = ! $this->activeOnly;
        $this->page = 1;
        $this->load();
    }

    public function nextPage(): void
    {
        if ($this->page < $this->lastPage) {
            $this->page++;
            $this->load();
        }
    }

    public function previousPage(): void
    {
        if ($this->page > 1) {
            $this->page--;
            $this->load();
        }
    }

    public function refresh(): void
    {
        $this->load();
    }

    public function load(): void
    {
        $this->loading = true;

        $query = [
            'search' => trim($this->search),
            'per_page' => 15,
            'page' => $this->page,
            'low_stock' => $this->lowStockOnly ? 1 : null,
            'is_active' => $this->activeOnly ? 1 : null,
            'category' => $this->category,
        ];

        if ($this->category !== '') {
            $query['category'] = $this->category;
        }

        $this->handle($this->apiGet('/products', $query), function ($result) {
            $this->products = $result->items();
            $meta = $result->meta();
            $this->lastPage = (int) ($meta['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
