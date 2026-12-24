<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class StockIn extends StockflowScreen
{
    public array $productData = [];

    public string $quantity = '';

    public string $reference = '';

    public string $note = '';

    public bool $saving = false;

    public function navTitle(): string
    {
        return 'Stok Masuk';
    }

    public function mount(): void
    {
        parent::mount();

        $this->handle($this->apiGet('/products/'.$this->param('product')), function ($result) {
            $this->productData = $result->data['data'] ?? $result->data;
        });
    }

    public function submit(): void
    {
        $this->error = '';

        $validator = Validator::make([
            'quantity' => $this->quantity,
        ], [
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $this->saving = true;

        $this->handle($this->apiPost('/products/'.$this->param('product').'/stock-in', [
            'quantity' => (int) $this->quantity,
            'reference' => trim($this->reference) ?: null,
            'notes' => trim($this->note) ?: null,
        ]), function () {
            $this->back();
        });

        $this->saving = false;
    }
}
