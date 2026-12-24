<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class AdminUserForm extends StockflowScreen
{
    public ?string $userId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public string $roleLabel = '';

    public bool $isActive = true;

    public array $roleOptions = [];

    public array $roleIds = [];

    public bool $saving = false;

    public function mount(): void
    {
        parent::mount();

        $this->loadRoles();

        $id = $this->param('user');
        if ($id !== null && $id !== '') {
            $this->userId = (string) $id;
            $this->loadUser();
        }
    }

    public function navTitle(): string
    {
        return $this->userId ? 'Ubah User' : 'Tambah User';
    }

    public function toggleActive(): void
    {
        $this->isActive = ! $this->isActive;
    }

    protected function loadRoles(): void
    {
        $this->handle($this->apiGet('/admin/roles', ['per_page' => 100]), function ($result) {
            foreach ($result->items() as $role) {
                if (! empty($role['name'])) {
                    $label = (string) $role['name'];
                    $this->roleOptions[] = $label;
                    $this->roleIds[$label] = (string) $role['id'];
                }
            }
        });
    }

    protected function loadUser(): void
    {
        $this->handle($this->apiGet('/admin/users/'.$this->userId), function ($result) {
            $user = $result->data['data'] ?? $result->data;
            $this->name = (string) ($user['name'] ?? '');
            $this->email = (string) ($user['email'] ?? '');
            $this->isActive = (bool) ($user['is_active'] ?? true);

            $roleId = (string) ($user['roles_id'] ?? $user['role']['id'] ?? '');
            $roleName = (string) ($user['role']['name'] ?? '');

            if ($roleName !== '' && ! in_array($roleName, $this->roleOptions, true)) {
                $this->roleOptions[] = $roleName;
                $this->roleIds[$roleName] = $roleId;
            }

            foreach ($this->roleIds as $label => $id) {
                if ($id === $roleId) {
                    $this->roleLabel = (string) $label;
                    break;
                }
            }
        });
    }

    public function save(): void
    {
        $this->error = '';

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => [$this->userId ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];

        $validator = Validator::make([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->passwordConfirmation,
        ], $rules);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $payload = [
            'name' => trim($this->name),
            'email' => trim($this->email),
            'is_active' => $this->isActive,
        ];

        if ($this->roleLabel !== '' && isset($this->roleIds[$this->roleLabel])) {
            $payload['roles_id'] = $this->roleIds[$this->roleLabel];
        }

        if ($this->password !== '') {
            $payload['password'] = $this->password;
            $payload['password_confirmation'] = $this->passwordConfirmation;
        }

        $this->saving = true;

        $endpoint = $this->userId ? '/admin/users/'.$this->userId : '/admin/users';
        $method = $this->userId ? 'apiPut' : 'apiPost';

        $this->handle($this->{$method}($endpoint, $payload), function () {
            $this->replace('/admin/users');
        });

        $this->saving = false;
    }
}
