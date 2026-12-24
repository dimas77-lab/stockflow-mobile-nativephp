<?php

namespace App\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\NavBar;
use Native\Mobile\Edge\Layouts\Builders\TabBar;
use Native\Mobile\Edge\Layouts\NativeLayout;
use Native\Mobile\Edge\NativeComponent;

class StockflowAuthLayout extends NativeLayout
{
    public function navBar(NativeComponent $screen): ?NavBar
    {
        return null;
    }

    public function tabBar(NativeComponent $screen): ?TabBar
    {
        return null;
    }
}
