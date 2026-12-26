<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if (config('app.env') === 'local') {
           \URL::forceScheme('https');
       }

        Paginator::useBootstrapFive();

        // @rp($angka) -> Rp 25.000
        Blade::directive('rp', fn ($expr) => "<?php echo 'Rp ' . number_format((float) ($expr), 0, ',', '.'); ?>");
    }
}
