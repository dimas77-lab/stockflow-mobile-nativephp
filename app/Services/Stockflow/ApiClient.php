<?php

namespace App\Services\Stockflow;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Thin HTTP client for the external StockFlow API described in task-mobile.md.
 * Every screen talks to this client; the backend host comes from config/env.
 */
class ApiClient
{
    public function __construct(protected TokenStore $tokens) {}

    public function baseUrl(): string
    {
        $configured = trim((string) config('stockflow.api_url', ''));

        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        $scheme = trim((string) config('stockflow.api_scheme', 'http'), ':/');
        $domain = trim((string) config('stockflow.api_domain', 'stockflow.test'), '/');
        $prefix = trim((string) config('stockflow.api_prefix', 'api'), '/');

        return rtrim("{$scheme}://{$domain}".($prefix !== '' ? "/{$prefix}" : ''), '/');
    }

    public function host(): string
    {
        return (string) (parse_url($this->baseUrl(), PHP_URL_HOST) ?: config('stockflow.api_domain'));
    }

    public function token(): ?string
    {
        return $this->tokens->token();
    }

    public function authenticated(): bool
    {
        return $this->tokens->authenticated();
    }

    public function get(string $endpoint, array $query = []): ApiResult
    {
        return $this->send('get', $endpoint, ['query' => $query]);
    }

    public function post(string $endpoint, array $payload = []): ApiResult
    {
        return $this->send('post', $endpoint, ['json' => $payload]);
    }

    public function put(string $endpoint, array $payload = []): ApiResult
    {
        return $this->send('put', $endpoint, ['json' => $payload]);
    }

    public function patch(string $endpoint, array $payload = []): ApiResult
    {
        return $this->send('patch', $endpoint, ['json' => $payload]);
    }

    public function delete(string $endpoint, array $payload = []): ApiResult
    {
        return $this->send('delete', $endpoint, $payload !== [] ? ['json' => $payload] : []);
    }

    public function upload(string $endpoint, array $payload, string $field, string $contents, string $filename, string $method = 'post'): ApiResult
    {
        return $this->send($method, $endpoint, function (PendingRequest $request) use ($payload, $field, $contents, $filename) {
            $request->attach($field, $contents, $filename);

            foreach ($payload as $key => $value) {
                if (! is_array($value)) {
                    $request->data($key, (string) $value);
                }
            }
        });
    }

    public function downloadUrl(string $endpoint): string
    {
        return $this->url($endpoint);
    }

    /**
     * Fetch an authenticated export download and save it inside app storage,
     * returning the local path so it can be shared / opened natively.
     */
    public function download(string $endpoint, string $filename): ApiResult
    {
        try {
            $response = $this->request()->get($this->url($endpoint));
        } catch (ConnectionException) {
            return ApiResult::networkError('Tidak dapat terhubung ke '.$this->host().'.');
        }

        if (! $response->successful()) {
            $data = $response->json();

            return ApiResult::failure($response->status(), is_array($data) ? $data : [], 'File export belum siap atau tidak ditemukan.');
        }

        $directory = storage_path('app/stockflow-exports');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($filename)) ?: 'export.xlsx';
        $path = $directory.DIRECTORY_SEPARATOR.$safeName;
        file_put_contents($path, $response->body());

        return ApiResult::success(['path' => $path, 'file_name' => $safeName], $response->status());
    }

    public function url(string $endpoint): string
    {
        return $this->baseUrl().'/'.ltrim($endpoint, '/');
    }

    protected function send(string $method, string $endpoint, array|callable $options = []): ApiResult
    {
        $request = $this->request();

        try {
            if (is_callable($options)) {
                $options($request);
                $response = $request->{$method}($this->url($endpoint));
            } elseif ($method === 'get') {
                $response = $request->get($this->url($endpoint), $options['query'] ?? []);
            } else {
                $response = $request->{$method}($this->url($endpoint), $options['json'] ?? []);
            }
        } catch (ConnectionException $e) {
            return ApiResult::networkError('Tidak dapat terhubung ke '.$this->host().'. Periksa koneksi atau STOCKFLOW_API_DOMAIN.');
        }

        $data = $response->json();

        if (! is_array($data)) {
            $data = [];
        }

        if ($response->successful()) {
            return ApiResult::success($data, $response->status());
        }

        if ($response->status() === 401) {
            $this->tokens->clear();
        }

        return ApiResult::failure($response->status(), $data, 'Request gagal ('.$response->status().').');
    }

    protected function request(): PendingRequest
    {
        $request = Http::acceptJson()
            ->timeout((int) config('stockflow.timeout', 20))
            ->connectTimeout(8);

        if ($token = $this->token()) {
            $request = $request->withToken($token);
        }

        return $request;
    }
}
