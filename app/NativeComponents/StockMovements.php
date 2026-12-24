<?php

namespace App\NativeComponents;

class StockMovements extends StockflowScreen
{
    public string $search = '';

    public string $type = '';

    public string $productId = '';

    public int $page = 1;

    public int $lastPage = 1;

    public array $movements = [];

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Pergerakan Stok';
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

    public function setType(string $type): void
    {
        $this->type = $type;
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

        $this->handle($this->apiGet('/stock-movements', [
            'search' => trim($this->search),
            'type' => $this->type,
            'product_id' => $this->productId,
            'per_page' => 15,
            'page' => $this->page,
        ]), function ($result) {
            $this->movements = $result->items();
            $this->lastPage = (int) ($result->meta()['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
