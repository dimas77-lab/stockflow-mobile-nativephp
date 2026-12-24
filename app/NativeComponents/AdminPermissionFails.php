<?php

namespace App\NativeComponents;

class AdminPermissionFails extends StockflowScreen
{
    public string $search = '';

    public int $page = 1;

    public int $lastPage = 1;

    public array $fails = [];

    public array $selectedFail = [];

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Admin · Permission Fails';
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

    public function showFail(string $permissionFail): void
    {
        $this->handle($this->apiGet('/admin/permission-fails/'.$permissionFail), function ($result) {
            $this->selectedFail = $result->data['data'] ?? $result->data;
            $this->error = '';
            $this->notice = '';
        });
    }

    public function closeDetail(): void
    {
        $this->selectedFail = [];
    }

    public function destroy(string $permissionFail): void
    {
        $this->handle($this->apiDelete('/admin/permission-fails/'.$permissionFail), function () {
            if ((string) ($this->selectedFail['id'] ?? '') === $permissionFail) {
                $this->selectedFail = [];
            }

            $this->notice = 'Log permission fail dihapus.';
            $this->load();
        });
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/admin/permission-fails', [
            'search' => trim($this->search),
            'per_page' => 15,
            'page' => $this->page,
        ]), function ($result) {
            $this->fails = $result->items();
            $this->lastPage = (int) ($result->meta()['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
