<?php

namespace App\NativeComponents;

class More extends StockflowScreen
{
    public function navTitle(): string
    {
        return 'Lainnya';
    }

    public function logout(): void
    {
        $this->signOut();
    }
}
