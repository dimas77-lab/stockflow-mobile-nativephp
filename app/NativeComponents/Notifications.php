<?php

namespace App\NativeComponents;

class Notifications extends StockflowScreen
{
    public array $notifications = [];

    public int $unreadCount = 0;

    public bool $loading = true;

    public function navTitle(): string
    {
        return 'Notifikasi';
    }

    public function mount(): void
    {
        parent::mount();
        $this->load();
    }

    public function refresh(): void
    {
        $this->load();
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/notifications'), function ($result) {
            $this->notifications = $result->items();
            $paginator = is_array($result->data['data'] ?? null) ? $result->data['data'] : [];
            $this->unreadCount = (int) ($paginator['unread_count'] ?? $result->value('unread_count') ?? 0);
        });

        $this->loading = false;
    }

    public function markRead(int|string $notification): void
    {
        $this->handle($this->apiPost('/notifications/'.$notification.'/read'), function () {
            $this->load();
        });
    }

    public function markAllRead(): void
    {
        $this->handle($this->apiPost('/notifications/mark-all-read'), function () {
            $this->load();
        });
    }
}
