<?php

namespace App\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\NavBar;
use Native\Mobile\Edge\Layouts\Builders\TabBar;
use Native\Mobile\Edge\Layouts\NativeLayout;
use Native\Mobile\Edge\NativeComponent;

class StockflowStackLayout extends NativeLayout
{
    public function navBar(NativeComponent $screen): ?NavBar
    {
        return NavBar::make()
            ->title($screen->navTitle())
            ->back()
            ->backgroundColor('#18181B')
            ->textColor('#FFFFFF');
    }

    public function tabBar(NativeComponent $screen): ?TabBar
    {
        // The sticky bottom menu comes from StockflowTabsLayout::hideOnPush(false).
        return null;
    }
}
