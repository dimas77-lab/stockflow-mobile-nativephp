<?php

namespace App\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\Tab;
use Native\Mobile\Edge\Layouts\Builders\TabBar;

/**
 * Shared sticky bottom navigation used by every authenticated screen.
 *
 * `hideOnPush(false)` keeps the tab bar pinned while detail/form screens are
 * pushed onto the stack, so the app behaves like a native phone app.
 */
final class StockflowTabBar
{
    public static function make(): TabBar
    {
        return TabBar::make()
            ->activeColor('#18181B')
            ->backgroundColor('#FFFFFF')
            ->textColor('#71717A')
            ->labelVisibility('labeled')
            ->hideOnPush(false)
            ->add(Tab::link('Beranda', '/', icon: 'dashboard'))
            ->add(Tab::link('Produk', '/products', icon: 'products'))
            ->add(Tab::link('Order', '/orders', icon: 'orders'))
            ->add(Tab::link('Lainnya', '/more', icon: 'more'));
    }
}
