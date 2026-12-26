<?php

namespace App\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\NavAction;
use Native\Mobile\Edge\Layouts\Builders\NavBar;
use Native\Mobile\Edge\Layouts\Builders\TabBar;
use Native\Mobile\Edge\Layouts\NativeLayout;
use Native\Mobile\Edge\NativeComponent;

class StockflowTabsLayout extends NativeLayout
{
    public function navBar(NativeComponent $screen): ?NavBar
    {
        return NavBar::make()
            ->title($screen->navTitle())
            ->backgroundColor('#18181B')
            ->textColor('#FFFFFF')
            ->action(
                NavAction::make('notifications')
                    ->icon('notifications')
                    ->a11yLabel('Notifikasi')
                    ->url('/notifications')
            );
    }

    public function tabBar(NativeComponent $screen): ?TabBar
    {
        return StockflowTabBar::make();
    }
}
