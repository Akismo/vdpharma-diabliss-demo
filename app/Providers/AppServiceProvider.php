<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // En production derrière un proxy TLS (Render, etc.), forcer les URL HTTPS.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useTailwind();

        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(4)->by($request->ip()),
            Limit::perDay(20)->by($request->ip()),
        ]);

        RateLimiter::for('orders', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perDay(30)->by($request->ip()),
        ]);

        RateLimiter::for('payments', fn (Request $request) => [
            Limit::perMinute(6)->by($request->ip()),
            Limit::perDay(30)->by($request->ip()),
        ]);

        // Webhooks SasPay : authentifiés par signature ; la limite protège
        // seulement la base contre un flot de requêtes invalides.
        RateLimiter::for('webhooks', fn (Request $request) => [
            Limit::perMinute(300)->by($request->ip()),
        ]);

        View::composer('*', function ($view) {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $settings = SiteSetting::allCached();

            $view->with([
                'siteName' => $settings['site_name'] ?? config('vdpharma.company.site_name'),
                'companyName' => $settings['legal_name'] ?? config('vdpharma.company.legal_name'),
                'contactPhone' => $settings['contact_phone'] ?? config('vdpharma.company.contact_phone'),
                'orderPhone' => $settings['order_phone'] ?? config('vdpharma.company.order_phone'),
                'contactEmail' => $settings['email'] ?? config('vdpharma.company.email'),
                'companyAddress' => $settings['address'] ?? config('vdpharma.company.address'),
                'openingHours' => $settings['hours'] ?? config('vdpharma.company.hours'),
                'whatsappNumber' => SiteSetting::whatsappNumber(),
                'productWarning' => $settings['product_warning']
                    ?? 'Diabliss est un produit alimentaire et ne remplace pas un traitement médical. Les personnes vivant avec un diabète doivent prendre en compte les glucides consommés et demander conseil à leur professionnel de santé.',
                'navProducts' => Product::query()->published()->ordered()->get(['name', 'slug', 'net_weight_grams']),
            ]);
        });
    }
}
