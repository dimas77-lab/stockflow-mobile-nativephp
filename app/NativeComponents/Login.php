<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class Login extends StockflowScreen
{
    public string $email = '';

    public string $password = '';

    public bool $submitting = false;

    public function mount(): void
    {
        parent::mount();

        if ($this->api()->authenticated()) {
            $this->replace('/');
        }
    }

    public function navTitle(): string
    {
        return 'Masuk';
    }

    public function login(): void
    {
        $this->error = '';

        $validator = Validator::make([
            'email' => $this->email,
            'password' => $this->password,
        ], [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $this->submitting = true;

        $this->handle($this->apiPost('/login', [
            'email' => trim($this->email),
            'password' => $this->password,
        ]), function ($result) {
            $token = (string) ($result->value('token') ?: '');

            if ($token === '') {
                $this->error = 'Server tidak mengembalikan token akses.';

                return;
            }

            $this->tokens()->saveToken($token);

            $user = $result->value('user');
            if (is_array($user)) {
                $this->tokens()->saveUser($user);
                $this->currentUser = $user;
            }

            $this->password = '';
            $this->submitting = false;
            $this->replace('/');
        });

        $this->submitting = false;
    }
}
