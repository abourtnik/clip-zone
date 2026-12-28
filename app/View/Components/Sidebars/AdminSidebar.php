<?php

namespace App\View\Components\Sidebars;

use App\Sidebars\AdminSidebar as Sidebar;
use Illuminate\View\Component;
use Illuminate\View\View;

class AdminSidebar extends Component
{
    public function __construct(public Sidebar $menu) {}

    public function render(): View
    {
        return view('components.sidebars.user');
    }
}
