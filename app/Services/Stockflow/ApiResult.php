<?php

namespace App\Services\Stockflow;

final readonly class ApiResult
{
    public function __construct(
        public bool $ok,
        public int $status = 0,
        public array $data = [],
        public string $message = '',
        public array $errors = [],
        public bool $unauthenticated = false,
    ) {}

    public static function success(array $data, int $status = 200): self
    {
        return new self(true, $status, $data, (string) ($data['message'] ?? ''));
    }

    public static function failure(int $status, array $data, string $fallback = 'Request gagal.'): self
    {
        $message = (string) ($data['message'] ?? $fallback);

        if ($message === '' && isset($data['error'])) {
            $message = (string) $data['error'];
        }

        return new self(
            ok: false,
            status: $status,
            data: $data,
            message: $message !== '' ? $message : $fallback,
            errors: is_array($data['errors'] ?? null) ? $data['errors'] : [],
            unauthenticated: $status === 401,
        );
    }

    public static function networkError(string $message): self
    {
        return new self(false, 0, [], $message);
    }

    public function value(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    /** Items of a Laravel paginated resource response (including nested paginators). */
    public function items(): array
    {
        $data = $this->data;

        for ($depth = 0; $depth < 3; $depth++) {
            if (is_array($data) && array_is_list($data)) {
                return $data;
            }

            $data = is_array($data) ? ($data['data'] ?? null) : null;
        }

        return [];
    }

    public function meta(): array
    {
        $data = $this->data;

        for ($depth = 0; $depth < 3; $depth++) {
            if (! is_array($data)) {
                break;
            }

            if (is_array($data['meta'] ?? null)) {
                return $data['meta'];
            }

            $data = $data['data'] ?? null;
        }

        return [];
    }

    public function errorSummary(): string
    {
        if ($this->errors !== []) {
            $first = array_values($this->errors)[0] ?? null;

            if (is_array($first)) {
                $first = array_values($first)[0] ?? null;
            }

            if (is_string($first) && $first !== '') {
                if ($this->message === '' || str_contains($this->message, $first)) {
                    return $this->message !== '' ? $this->message : $first;
                }

                return "{$this->message} ({$first})";
            }
        }

        return $this->message ?: "Request gagal (status {$this->status}).";
    }
}
