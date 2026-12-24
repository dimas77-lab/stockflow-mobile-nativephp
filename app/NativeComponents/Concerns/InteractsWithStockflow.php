<?php

namespace App\NativeComponents\Concerns;

use App\Services\Stockflow\ApiClient;
use App\Services\Stockflow\ApiResult;
use App\Services\Stockflow\TokenStore;
use App\Support\StockflowFormat;

trait InteractsWithStockflow
{
    public string $error = '';

    public string $notice = '';

    public bool $loading = false;

    public array $currentUser = [];

    public function api(): ApiClient
    {
        return app(ApiClient::class);
    }

    public function tokens(): TokenStore
    {
        return app(TokenStore::class);
    }

    protected function bootStockflow(): void
    {
        $this->currentUser = $this->tokens()->user() ?? [];
    }

    protected function apiGet(string $endpoint, array $query = []): ApiResult
    {
        return $this->api()->get($endpoint, $this->cleanParams($query));
    }

    protected function apiPost(string $endpoint, array $payload = []): ApiResult
    {
        return $this->api()->post($endpoint, $payload);
    }

    protected function apiPut(string $endpoint, array $payload = []): ApiResult
    {
        return $this->api()->put($endpoint, $payload);
    }

    protected function apiDelete(string $endpoint): ApiResult
    {
        return $this->api()->delete($endpoint);
    }

    /**
     * Apply an API result to screen state: sets errors, handles 401 sign-out,
     * and calls $onSuccess with the decoded response when successful.
     */
    protected function handle(ApiResult $result, ?callable $onSuccess = null): bool
    {
        if ($result->unauthenticated) {
            $this->tokens()->clear();
            $this->currentUser = [];
            $this->replace('/login');

            return false;
        }

        if (! $result->ok) {
            $this->error = $result->errorSummary();

            return false;
        }

        $this->error = '';

        if ($onSuccess !== null) {
            $onSuccess($result);
        }

        return true;
    }

    protected function requireAuth(): bool
    {
        if (! $this->api()->authenticated()) {
            $this->replace('/login');

            return false;
        }

        return true;
    }

    protected function signOut(): void
    {
        $this->api()->post('/logout');
        $this->tokens()->clear();
        $this->currentUser = [];
        $this->replace('/login');
    }

    protected function cleanParams(array $params): array
    {
        return array_filter($params, fn ($value) => $value !== null && $value !== '');
    }

    public function money(mixed $amount): string
    {
        return StockflowFormat::money($amount);
    }

    public function statusLabel(?string $status): string
    {
        return StockflowFormat::statusLabel($status);
    }

    public function statusVariant(?string $status): string
    {
        return StockflowFormat::statusVariant($status);
    }

    public function date(?string $value): string
    {
        return StockflowFormat::date($value);
    }
}
