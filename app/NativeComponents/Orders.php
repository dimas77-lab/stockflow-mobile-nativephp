<?php

namespace App\NativeComponents;

class Orders extends StockflowScreen
{
    public string $search = '';

    public string $status = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public int $page = 1;

    public int $lastPage = 1;

    public array $orders = [];

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Order';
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

    public function setStatus(string $status): void
    {
        $this->status = $status;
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

        $this->handle($this->apiGet('/orders', [
            'search' => trim($this->search),
            'status' => $this->status,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'per_page' => 15,
            'page' => $this->page,
        ]), function ($result) {
            $this->orders = $result->items();
            $this->lastPage = (int) ($result->meta()['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
