<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class ProductForm extends StockflowScreen
{
    public ?string $productId = null;

    public string $name = '';

    public string $sku = '';

    public string $category = '';

    public string $price = '0';

    public string $stock = '0';

    public string $minimumStock = '0';

    public bool $isActive = true;

    public bool $saving = false;

    public function mount(): void
    {
        parent::mount();

        $id = $this->param('product');
        if ($id !== null && $id !== '') {
            $this->productId = (string) $id;
            $this->loadProduct();
        }
    }

    public function navTitle(): string
    {
        return $this->productId ? 'Ubah Produk' : 'Tambah Produk';
    }

    public function toggleActive(): void
    {
        $this->isActive = ! $this->isActive;
    }

    protected function loadProduct(): void
    {
        $this->handle($this->apiGet('/products/'.$this->productId), function ($result) {
            $product = $result->data['data'] ?? $result->data;
            $this->name = (string) ($product['name'] ?? '');
            $this->sku = (string) ($product['sku'] ?? '');
            $this->category = (string) ($product['category'] ?? '');
            $this->price = (string) ($product['price'] ?? '0');
            $this->stock = (string) ($product['stock'] ?? '0');
            $this->minimumStock = (string) ($product['minimum_stock'] ?? '0');
            $this->isActive = (bool) ($product['is_active'] ?? true);
        });
    }

    public function save(): void
    {
        $this->error = '';

        $validator = Validator::make([
            'name' => $this->name,
            'sku' => $this->sku,
            'category' => $this->category,
            'price' => $this->price,
            'stock' => $this->stock,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => [$this->productId ? 'nullable' : 'required', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $payload = [
            'name' => trim($this->name),
            'sku' => trim($this->sku),
            'category' => trim($this->category),
            'price' => (float) $this->price,
            'minimum_stock' => (int) $this->minimumStock,
            'is_active' => $this->isActive,
        ];

        if (! $this->productId) {
            $payload['stock'] = (int) $this->stock;
        }

        $this->saving = true;

        $endpoint = $this->productId ? '/products/'.$this->productId : '/products';
        $method = $this->productId ? 'apiPut' : 'apiPost';

        $this->handle($this->{$method}($endpoint, $payload), function ($result) {
            $product = $result->data['data'] ?? $result->data;

            if ($this->productId) {
                $this->back();

                return;
            }

            $this->replace(isset($product['id']) ? '/products/'.$product['id'] : '/products');
        });

        $this->saving = false;
    }
}
