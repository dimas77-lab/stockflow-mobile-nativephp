<?php

namespace App\NativeComponents;

use Illuminate\Support\Facades\Validator;

class OrderForm extends StockflowScreen
{
    public const MAX_ITEMS = 5;

    public ?string $orderId = null;

    public int $itemCount = 1;

    public string $customerName = '';

    public string $customerPhone = '';

    public string $customerEmail = '';

    public string $notes = '';

    public string $productId1 = '';

    public string $quantity1 = '1';

    public string $productId2 = '';

    public string $quantity2 = '1';

    public string $productId3 = '';

    public string $quantity3 = '1';

    public string $productId4 = '';

    public string $quantity4 = '1';

    public string $productId5 = '';

    public string $quantity5 = '1';

    public bool $saving = false;

    public function mount(): void
    {
        parent::mount();

        $id = $this->param('order');
        if ($id !== null && $id !== '') {
            $this->orderId = (string) $id;
            $this->loadOrder();
        }
    }

    public function navTitle(): string
    {
        return $this->orderId ? 'Ubah Draft Order' : 'Buat Order';
    }

    protected function loadOrder(): void
    {
        $this->handle($this->apiGet('/orders/'.$this->orderId), function ($result) {
            $order = $result->data['data'] ?? $result->data;
            $this->customerName = (string) ($order['customer_name'] ?? '');
            $this->customerPhone = (string) ($order['customer_phone'] ?? '');
            $this->customerEmail = (string) ($order['customer_email'] ?? '');
            $this->notes = (string) ($order['notes'] ?? '');

            $loaded = array_values($order['items'] ?? []);
            $this->itemCount = max(1, min(count($loaded), self::MAX_ITEMS));

            foreach ($loaded as $index => $item) {
                if ($index >= self::MAX_ITEMS) {
                    break;
                }

                $n = $index + 1;
                $this->{"productId{$n}"} = (string) ($item['product_id'] ?? '');
                $this->{"quantity{$n}"} = (string) ($item['quantity'] ?? 1);
            }
        });
    }

    public function addItem(): void
    {
        if ($this->itemCount < self::MAX_ITEMS) {
            $this->itemCount++;
        }
    }

    public function removeLastItem(): void
    {
        if ($this->itemCount > 1) {
            $n = $this->itemCount;
            $this->{"productId{$n}"} = '';
            $this->{"quantity{$n}"} = '1';
            $this->itemCount--;
        }
    }

    public function save(): void
    {
        $this->error = '';

        $payloadItems = [];
        for ($n = 1; $n <= $this->itemCount; $n++) {
            $productId = trim((string) $this->{"productId{$n}"});
            if ($productId !== '') {
                $payloadItems[] = [
                    'product_id' => $productId,
                    'quantity' => (int) ($this->{"quantity{$n}"} ?: 1),
                ];
            }
        }

        $validator = Validator::make([
            'customer_name' => $this->customerName,
            'customer_email' => $this->customerEmail,
            'items' => $payloadItems,
        ], [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'items.required' => 'Minimal satu produk harus dipilih.',
            'items.*.product_id.required' => 'ID produk wajib diisi.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
        ]);

        if ($validator->fails()) {
            $this->error = $validator->errors()->first();

            return;
        }

        $payload = [
            'customer_name' => trim($this->customerName),
            'customer_phone' => trim($this->customerPhone) ?: null,
            'customer_email' => trim($this->customerEmail) ?: null,
            'notes' => trim($this->notes) ?: null,
            'items' => $payloadItems,
        ];

        $this->saving = true;

        $endpoint = $this->orderId ? '/orders/'.$this->orderId : '/orders';
        $method = $this->orderId ? 'apiPut' : 'apiPost';

        $this->handle($this->{$method}($endpoint, $payload), function ($result) {
            $order = $result->data['data'] ?? $result->data;

            if ($this->orderId) {
                $this->back();

                return;
            }

            $this->replace(isset($order['id']) ? '/orders/'.$order['id'] : '/orders');
        });

        $this->saving = false;
    }
}
