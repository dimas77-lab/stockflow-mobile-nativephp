<?php

namespace App\NativeComponents;

class AdminUsers extends StockflowScreen
{
    public string $search = '';

    public int $page = 1;

    public int $lastPage = 1;

    public array $users = [];

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Admin · Users';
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

    public function refresh(): void
    {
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

    public function deactivate(string $user): void
    {
        $this->handle($this->apiDelete('/admin/users/'.$user), function () {
            $this->notice = 'User dinonaktifkan.';
            $this->load();
        });
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/admin/users', [
            'search' => trim($this->search),
            'per_page' => 15,
            'page' => $this->page,
        ]), function ($result) {
            $this->users = $result->items();
            $this->lastPage = (int) ($result->meta()['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
