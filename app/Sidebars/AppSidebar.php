<?php

namespace App\Sidebars;

use App\Enums\CustomPlaylistType;
use Illuminate\Support\Facades\Auth;

final class AppSidebar extends Sidebar
{
    public function groups(): array
    {
        return [
            SidebarGroup::make(
                new SidebarItem(
                    title: 'Home',
                    icon: 'home',
                    url: route('pages.home')
                ),
                new SidebarItem(
                    title: 'Trend',
                    icon: 'fire',
                    url: route('pages.trend')
                ),
                new SidebarItem(
                    title: 'Subscriptions',
                    icon: 'user-check',
                    url: route('subscription.index')
                ),
            ),
            SidebarGroup::make(
                new SidebarItem(
                    title: 'History',
                    icon: 'history',
                    url: route('pages.history'),
                ),
                new SidebarItem(
                    title: 'Your videos',
                    icon: 'video',
                    url: route('profile.videos.index'),
                    newTab: true
                ),
                new SidebarItem(
                    title: 'Watch later',
                    icon: 'clock',
                    url: route('custom-playlist.show', ['type' => CustomPlaylistType::WATCH_LATER]),
                ),
                new SidebarItem(
                    title: 'Liked videos',
                    icon: 'thumbs-up',
                    url: route('custom-playlist.show', ['type' => CustomPlaylistType::LIKED_VIDEOS]),
                ),
            )->when(Auth::check()),
        ];
    }
}
