<?php

namespace App\Sidebars;

final class UserSidebar extends Sidebar
{
    public function groups(): array
    {
        return [
            new SidebarItem('Dashboard', 'chart-line', route('profile.index')),
            new SidebarItem('Videos', 'video', route('profile.videos.index')),
            new SidebarItem('Playlists', 'rectangle-list', route('profile.playlists.index')),
            new SidebarItem('Subscribers', 'users', route('profile.subscribers')),
            new SidebarItem('Activities', 'bars-staggered', route('profile.activity.index')),
            new SidebarItem('Reports', 'flag', route('profile.reports.index')),
            new SidebarItem('Invoices', 'receipt', route('profile.invoices.index')),
        ];
    }
}
