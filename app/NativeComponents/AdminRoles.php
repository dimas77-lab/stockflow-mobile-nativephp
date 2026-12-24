<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class AdminRoles extends StockflowScreen
{
    public string $search = '';

    public int $page = 1;

    public int $lastPage = 1;

    public array $roles = [];

    public ?string $editingRoleId = null;

    public string $roleName = '';

    public string $roleDescription = '';

    public bool $isSuperAdmin = false;

    public bool $loading = true;

    public bool $saving = false;

    public function navTitle(): string
    {
        return 'Admin · Roles';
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

    public function toggleSuperAdmin(): void
    {
        $this->isSuperAdmin = ! $this->isSuperAdmin;
    }

    public function editRole(string $role): void
    {
        $this->handle($this->apiGet('/admin/roles/'.$role), function ($result) {
            $data = $result->data['data'] ?? $result->data;
            $this->editingRoleId = (string) ($data['id'] ?? $role);
            $this->roleName = (string) ($data['name'] ?? '');
            $this->roleDescription = (string) ($data['description'] ?? '');
            $this->isSuperAdmin = (bool) ($data['is_super_admin'] ?? false);
            $this->error = '';
            $this->notice = '';
        });
    }

    public function resetForm(): void
    {
        $this->editingRoleId = null;
        $this->roleName = '';
        $this->roleDescription = '';
        $this->isSuperAdmin = false;
        $this->error = '';
        $this->notice = '';
    }

    public function save(): void
    {
        $this->error = '';

        $validator = Validator::make(['roleName' => $this->roleName], [
            'roleName' => ['required', 'string', 'max:255'],
        ], [
            'roleName.required' => 'Nama role wajib diisi.',
        ]);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $payload = [
            'name' => trim($this->roleName),
            'description' => trim($this->roleDescription) ?: null,
            'is_super_admin' => $this->isSuperAdmin,
        ];

        $this->saving = true;

        $endpoint = $this->editingRoleId ? '/admin/roles/'.$this->editingRoleId : '/admin/roles';
        $method = $this->editingRoleId ? 'apiPut' : 'apiPost';

        $this->handle($this->{$method}($endpoint, $payload), function () {
            $this->notice = $this->editingRoleId ? 'Role diperbarui.' : 'Role dibuat.';
            $this->resetForm();
            $this->load();
        });

        $this->saving = false;
    }

    public function destroy(string $role): void
    {
        $this->handle($this->apiDelete('/admin/roles/'.$role), function () {
            if ($this->editingRoleId === $role) {
                $this->resetForm();
            }

            $this->notice = 'Role dihapus.';
            $this->load();
        });
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/admin/roles', [
            'search' => trim($this->search),
            'per_page' => 15,
            'page' => $this->page,
        ]), function ($result) {
            $this->roles = $result->items();
            $this->lastPage = (int) ($result->meta()['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
