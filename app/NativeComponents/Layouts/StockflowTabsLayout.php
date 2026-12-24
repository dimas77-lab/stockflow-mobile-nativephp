<?php

namespace App\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\NavBar;
use Native\Mobile\Edge\Layouts\Builders\Tab;
use Native\Mobile\Edge\Layouts\Builders\TabBar;
use Native\Mobile\Edge\Layouts\NativeLayout;
use Native\Mobile\Edge\NativeComponent;

class StockflowTabsLayout extends NativeLayout
{
    public function navBar(NativeComponent $screen): ?NavBar
    {
        return NavBar::make()
            ->title($screen->navTitle())
            ->backgroundColor('#1D4ED8')
            ->textColor('#FFFFFF')
            ->action(
                \Native\Mobile\Edge\Layouts\Builders\NavAction::make('notifications')
                    ->icon('notifications')
                    ->a11yLabel('Notifikasi')
                    ->url('/notifications')
            );
    }

    public function tabBar(NativeComponent $screen): ?TabBar
    {
        return TabBar::make()
            ->activeColor('#1D4ED8')
            ->labelVisibility('labeled')
            ->add(Tab::link('Beranda', '/', icon: 'dashboard'))
            ->add(Tab::link('Produk', '/products', icon: 'products'))
            ->add(Tab::link('Order', '/orders', icon: 'orders'))
            ->add(Tab::link('Lainnya', '/more', icon: 'more'));
    }
}
