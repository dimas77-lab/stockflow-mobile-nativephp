<?php

namespace App\Services\Stockflow;

use Native\Mobile\Facades\SecureStorage;

/**
 * Stores the Sanctum bearer token (and cached user) on the device keychain /
 * keystore when running natively, with a session fallback for web/Jump/test
 * previews where the native bridge is unavailable.
 */
class TokenStore
{
    public function token(): ?string
    {
        $result = SecureStorage::read(config('stockflow.token_key'));

        if ($result->found()) {
            return $result->value;
        }

        // Web preview, Jump and tests have no keychain bridge (or no stored
        // token yet), so fall back to the live session store.
        return session()->get(config('stockflow.token_key'));
    }

    public function saveToken(string $token): void
    {
        if (! SecureStorage::set(config('stockflow.token_key'), $token)) {
            session()->put(config('stockflow.token_key'), $token);
        }
    }

    public function user(): ?array
    {
        $raw = SecureStorage::get(config('stockflow.user_key'))
            ?? session()->get(config('stockflow.user_key'));

        if (! is_string($raw)) {
            return is_array($raw) ? $raw : null;
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : null;
    }

    public function saveUser(array $user): void
    {
        $json = json_encode($user);

        if (! SecureStorage::set(config('stockflow.user_key'), $json)) {
            session()->put(config('stockflow.user_key'), $user);
        }
    }

    public function clear(): void
    {
        SecureStorage::delete(config('stockflow.token_key'));
        SecureStorage::delete(config('stockflow.user_key'));

        session()->forget([
            config('stockflow.token_key'),
            config('stockflow.user_key'),
        ]);
    }

    public function authenticated(): bool
    {
        return filled($this->token());
    }
}
