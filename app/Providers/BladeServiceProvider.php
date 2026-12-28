<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::if('premium', fn () => auth()->user()?->is_premium ?? false);

        Blade::directive('size', function ($expression) {
            $sizeVar = trim(explode(',', $expression)[0]);

            return "<?php echo is_null({$sizeVar}) ? '' : Number::fileSize({$expression}) ?>";
        });

        Blade::directive('money', function ($centimes) {
            return "<?php echo \Illuminate\Support\Number::currency($centimes / 100, in: 'EUR', locale: 'fr') ?>";
        });

        Blade::directive('abbreviate', function ($number) {
            return "<?php echo \Illuminate\Support\Number::abbreviate($number, maxPrecision: 1) ?>";
        });
    }
}
