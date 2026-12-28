<?php

namespace App\View\Components\Layouts;

use Illuminate\View\Component;
use Illuminate\View\View;

class App extends Component
{
    public function __construct(
        public bool $statistics = false,
        public bool $ads = false,
    ) {}

    public function render(): View
    {
        return view('components.layouts.app', [
            'showStatistics' => $this->shouldShowStatistics(),
            'showAds' => $this->shouldShowAds(),
        ]);
    }

    public function shouldShowStatistics(): bool
    {
        return $this->statistics
            && config('tracking.statistics_enabled')
            && app()->isProduction()
            && !auth()->user()?->is_admin
            && !in_array(request()->ip(), config('tracking.ignore_ips'));
    }

    public function shouldShowAds(): bool
    {
        return $this->ads
            && config('app.ads_enabled')
            && app()->isProduction();
    }
}
