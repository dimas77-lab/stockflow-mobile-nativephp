<?php

namespace App\NativeComponents;

use App\NativeComponents\Concerns\InteractsWithStockflow;
use Native\Mobile\Edge\NativeComponent;

abstract class StockflowScreen extends NativeComponent
{
    use InteractsWithStockflow;

    public function mount(): void
    {
        $this->bootStockflow();
    }

    public function navTitle(): string
    {
        return 'StockFlow';
    }
}
