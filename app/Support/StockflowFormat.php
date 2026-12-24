<?php

namespace App\Support;

final class StockflowFormat
{
    public static function money(mixed $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }

    public static function number(mixed $value): string
    {
        return number_format((float) ($value ?? 0), 0, ',', '.');
    }

    public static function statusLabel(?string $status): string
    {
        return match ($status) {
            'draft' => 'Draft',
            'confirmed' => 'Dikonfirmasi',
            'fulfilled' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'in' => 'Masuk',
            'out' => 'Keluar',
            'adjustment' => 'Penyesuaian',
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'failed' => 'Gagal',
            default => ucfirst((string) $status),
        };
    }

    public static function statusVariant(?string $status): string
    {
        return match ($status) {
            'draft', 'pending' => 'primary',
            'confirmed', 'processing', 'in' => 'accent',
            'fulfilled', 'completed', 'success' => 'success',
            'cancelled', 'failed', 'out' => 'destructive',
            default => 'primary',
        };
    }

    public static function date(?string $value): string
    {
        if (! $value) {
            return '-';
        }

        try {
            return \Carbon\Carbon::parse($value)->format('d M Y, H:i');
        } catch (\Throwable) {
            return $value;
        }
    }

    public static function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];

        return strtoupper(implode('', array_map(
            fn (string $part) => mb_substr($part, 0, 1),
            array_slice($parts, 0, 2),
        )) ?: 'SF');
    }
}
