<?php

namespace App\Providers;

use App\Services\Mobizon\MobizonClient;
use App\Services\OneC\OneCClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(OneCClient::class, function ($app) {
            $config = $app['config']->get('services.onec');

            return new OneCClient(
                baseUrl: $config['base_url'],
                login: $config['login'],
                password: (string) $config['password'],
                timeout: $config['timeout'],
                verify: $config['verify_ssl'],
                historyCacheTtl: $config['history_cache_ttl'] ?? 0,
                levelsCacheTtl: $config['levels_cache_ttl'] ?? 0,
            );
        });

        $this->app->singleton(MobizonClient::class, function ($app) {
            $config = $app['config']->get('services.mobizon');

            return new MobizonClient(
                apiKey: (string) $config['api_key'],
                apiServer: (string) $config['api_server'],
                alphaname: (string) $config['alphaname'],
                timeout: $config['timeout'],
                verify: $config['verify_ssl'],
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
