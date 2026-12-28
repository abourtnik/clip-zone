<?php

namespace App\Sidebars;

final class AdminSidebar extends Sidebar
{
    public function groups(): array
    {
        return [
            new SidebarItem('Dashboard', 'chart-line', route('admin.index')),
            new SidebarItem('Users', 'users', route('admin.users.index')),
            new SidebarItem('Videos', 'video', route('admin.videos.index')),
            new SidebarItem('Comments', 'comment', route('admin.comments.index')),
            new SidebarItem('Reports', 'flag', route('admin.reports.index')),
            new SidebarItem('Categories', 'folder', route('admin.categories.index')),
            new SidebarItem('Exports', 'file-export', route('admin.exports.index')),
            new SidebarItem('Plans', 'toolbox', route('admin.plans.index')),
            new SidebarItem('Invoices', 'envelope', route('admin.spams.index')),
            new SidebarItem('Invoices', 'envelope', route('admin.spams.index')),
            new SidebarItem('Logs', 'file-lines', route('admin.logs'), newTab: true),
            new SidebarItem('Horizon', 'bars-progress', route('admin.horizon'), newTab: true),
        ];
    }
}
