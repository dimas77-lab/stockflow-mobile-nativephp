<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class AdminPermissionAccess extends StockflowScreen
{
    public string $search = '';

    public int $page = 1;

    public int $lastPage = 1;

    public array $items = [];

    public ?string $editingId = null;

    public string $permissionName = '';

    public string $parentId = '';

    public string $submitAction = '';

    public array $roleOptions = [];

    public array $roleIds = [];

    public string $selectedRole = '';

    public array $userOptions = [];

    public array $userIds = [];

    public string $selectedUser = '';

    public bool $loading = true;

    public bool $saving = false;

    public function navTitle(): string
    {
        return 'Admin · Permission Access';
    }

    public function mount(): void
    {
        parent::mount();
        $this->load();
        $this->loadOptions();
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

    protected function loadOptions(): void
    {
        $this->handle($this->apiGet('/admin/roles', ['per_page' => 100]), function ($result) {
            foreach ($result->items() as $role) {
                $label = (string) ($role['name'] ?? 'Role');
                $this->roleOptions[] = $label;
                $this->roleIds[$label] = (string) $role['id'];
            }
        });

        $this->handle($this->apiGet('/admin/users', ['per_page' => 100]), function ($result) {
            foreach ($result->items() as $user) {
                $label = (string) ($user['name'] ?? 'User').' ('.($user['email'] ?? '').')';
                $this->userOptions[] = $label;
                $this->userIds[$label] = (string) $user['id'];
            }
        });
    }

    public function editItem(string $permissionAccess): void
    {
        $this->handle($this->apiGet('/admin/permission-access/'.$permissionAccess), function ($result) {
            $data = $result->data['data'] ?? $result->data;
            $this->editingId = (string) ($data['id'] ?? $permissionAccess);
            $this->permissionName = (string) ($data['permission_access_name'] ?? '');
            $this->parentId = (string) ($data['parent_permission_accesses_id'] ?? '');
            $this->submitAction = '';
            $this->error = '';
            $this->notice = '';
        });
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->permissionName = '';
        $this->parentId = '';
        $this->submitAction = '';
        $this->error = '';
        $this->notice = '';
    }

    public function save(): void
    {
        $this->error = '';

        $validator = Validator::make(['permissionName' => $this->permissionName], [
            'permissionName' => ['required', 'string', 'max:255'],
        ], [
            'permissionName.required' => 'Nama permission wajib diisi.',
        ]);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $payload = [
            'permission_access_name' => trim($this->permissionName),
            'parent_permission_accesses_id' => trim($this->parentId) ?: null,
            'submit_action' => trim($this->submitAction) ?: null,
        ];

        $this->saving = true;

        $endpoint = $this->editingId ? '/admin/permission-access/'.$this->editingId : '/admin/permission-access';
        $method = $this->editingId ? 'apiPut' : 'apiPost';

        $this->handle($this->{$method}($endpoint, $payload), function () {
            $this->notice = $this->editingId ? 'Permission diperbarui.' : 'Permission dibuat.';
            $this->resetForm();
            $this->load();
        });

        $this->saving = false;
    }

    public function destroy(string $permissionAccess): void
    {
        $this->handle($this->apiDelete('/admin/permission-access/'.$permissionAccess), function () {
            if ($this->editingId === $permissionAccess) {
                $this->resetForm();
            }

            $this->notice = 'Permission dihapus.';
            $this->load();
        });
    }

    public function toggleRole(string $permissionAccess): void
    {
        $roleId = $this->roleIds[$this->selectedRole] ?? null;

        if (! $roleId) {
            $this->error = 'Pilih role terlebih dahulu.';

            return;
        }

        $this->handle($this->apiPost('/admin/permission-access/'.$permissionAccess.'/toggle-role', [
            'role_id' => $roleId,
        ]), function ($result) {
            $this->notice = $result->message ?: 'Akses role diperbarui.';
            $this->error = '';
        });
    }

    public function toggleUser(string $permissionAccess): void
    {
        $userId = $this->userIds[$this->selectedUser] ?? null;

        if (! $userId) {
            $this->error = 'Pilih user terlebih dahulu.';

            return;
        }

        $this->handle($this->apiPost('/admin/permission-access/'.$permissionAccess.'/toggle-user', [
            'user_id' => $userId,
        ]), function ($result) {
            $this->notice = $result->message ?: 'Akses user diperbarui.';
            $this->error = '';
        });
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/admin/permission-access', [
            'search' => trim($this->search),
            'per_page' => 15,
            'page' => $this->page,
        ]), function ($result) {
            $this->items = $result->items();
            $this->lastPage = (int) ($result->meta()['last_page'] ?? 1);
        });

        $this->loading = false;
    }
}
