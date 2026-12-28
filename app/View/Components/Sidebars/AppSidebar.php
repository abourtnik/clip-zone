<?php

namespace App\View\Components\Sidebars;

use App\Models\Category;
use App\Sidebars\AppSidebar as Sidebar;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;
use Illuminate\View\View;

class AppSidebar extends Component
{
    public function __construct(public Sidebar $menu) {}

    public function render(): View
    {
        $data = [
            'categories' => $this->getCategories(),
            'show_sidebar' => $this->showSidebar(),
        ];

        if (Auth::check()) {
            $data['subscriptions'] = $this->getAuthUserSubscriptions();
            $data['favorite_playlists'] = $this->getAuthUserFavoritePlaylists();
        }

        return view('components.sidebars.app', $data);
    }

    private function getCategories(): Collection
    {
        return Cache::rememberForever('categories', function () {
            return Category::query()
                ->where('in_menu', true)
                ->ordered()
                ->get();
        });
    }

    private function showSidebar(): bool
    {
        return !in_array(request()->route()?->getName(), ['video.show', 'pages.premium']);
    }

    private function getAuthUserSubscriptions(): Collection
    {
        return Auth::user()
            ->subscriptions()
            ->withExists([
                'videos as has_new_video' => function ($query) {
                    return $query
                        ->active()
                        ->where('published_at', '>', DB::raw('subscriptions.read_at'));
                },
            ])
            ->latest('subscribe_at')
            ->get();
    }

    private function getAuthUserFavoritePlaylists(): Collection
    {
        return Auth::user()
            ->favorites_playlist()
            ->latest('added_at')
            ->get();
    }
}
