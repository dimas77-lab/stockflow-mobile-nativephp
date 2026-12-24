<?php

namespace App\NativeComponents;

class ProductDetail extends StockflowScreen
{
    public array $productData = [];

    public bool $loading = true;

    public function mount(): void
    {
        parent::mount();
        $this->load();
    }

    public function navTitle(): string
    {
        return 'Detail Produk';
    }

    public function load(): void
    {
        $this->loading = true;

        $this->handle($this->apiGet('/products/'.$this->param('product')), function ($result) {
            $this->productData = $result->data['data'] ?? $result->data;
        });

        $this->loading = false;
    }

    public function deactivate(): void
    {
        $this->handle($this->apiDelete('/products/'.$this->param('product')), function () {
            $this->notice = 'Produk dinonaktifkan.';
            $this->load();
        });
    }
}
