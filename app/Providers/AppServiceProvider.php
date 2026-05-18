<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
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
        // Partager la variable 'theme' avec toutes les vues (layout inclus)
        view()->share('theme', session('theme', 'light'));

        // Optionnel : si tu veux utiliser un Blade directive @theme
        Blade::directive('theme', function ($expression) {
            return "<?php echo session('theme', 'light') === {$expression} ? 'active' : ''; ?>";
        });
    }
}