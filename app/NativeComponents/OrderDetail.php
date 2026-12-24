<?php

namespace App\NativeComponents;

class OrderDetail extends StockflowScreen
{
    public array $orderData = [];

    public bool $loading = true;

    public bool $acting = false;

    public function navTitle(): string
    {
        return 'Detail Order';
    }

    public function mount(): void
    {
        parent::mount();
        $this->load();
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/orders/'.$this->param('order')), function ($result) {
            $this->orderData = $result->data['data'] ?? $result->data;
        });

        $this->loading = false;
    }

    public function act(string $action): void
    {
        if (! in_array($action, ['confirm', 'fulfil', 'cancel'], true)) {
            return;
        }

        $this->error = '';
        $this->notice = '';
        $this->acting = true;

        $this->handle($this->apiPost('/orders/'.$this->param('order').'/'.$action), function ($result) use ($action) {
            $this->orderData = $result->data['data'] ?? $result->data;
            $this->notice = 'Order berhasil '.$action.'.';
        });

        $this->acting = false;
    }

    public function confirm(): void
    {
        $this->act('confirm');
    }

    public function fulfil(): void
    {
        $this->act('fulfil');
    }

    public function cancel(): void
    {
        $this->act('cancel');
    }
}
