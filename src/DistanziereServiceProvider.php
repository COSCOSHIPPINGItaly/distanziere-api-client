<?php

namespace CoscoShipping\DistanziereApiClient;

use CoscoShipping\DistanziereApiClient\Commands\CheckVersionCommand;
use CoscoShipping\DistanziereApiClient\Commands\InvalidateCacheCommand;
use CoscoShipping\DistanziereApiClient\Contracts\DistanziereClientInterface;
use CoscoShipping\DistanziereApiClient\Decorators\CachedDistanziereClient;
use Illuminate\Cache\CacheManager;
use Illuminate\Log\LogManager;
use Illuminate\Support\ServiceProvider;

class DistanziereServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/distanziere.php',
            'distanziere'
        );

        $this->app->singleton(DistanziereClientInterface::class, function ($app) {
            $config = $app['config']['distanziere'];

            $logChannel = $config['logging']['channel'] ?? null;
            $logger = null;
            if (is_string($logChannel) && $logChannel !== ''
                && $app['config']->has('logging.channels.'.$logChannel)) {
                $logger = $app->make(LogManager::class)->channel($logChannel);
            }

            $client = new DistanziereApiClient(
                baseUrl: $config['base_url'],
                bearerToken: $config['bearer_token'] ?? null,
                logger: $logger,
                timeout: $config['timeout'] ?? 30
            );

            // Wrap with caching decorator if enabled
            if ($config['cache']['enabled'] ?? true) {
                $cacheManager = $app->make(CacheManager::class);
                $cacheStore = $cacheManager->store($config['cache']['store'] ?? null);

                $client = new CachedDistanziereClient(
                    client: $client,
                    cache: $cacheStore,
                    defaultTtl: $config['cache']['ttl'] ?? 2592000, // 30 days
                    cachePrefix: $config['cache']['prefix'] ?? 'distanziere',
                    versionCacheKey: $config['cache']['version_key'] ?? 'distanziere:api_version'
                );
            }

            return $client;
        });

        // Also bind the concrete class for direct access
        $this->app->alias(DistanziereClientInterface::class, DistanziereApiClient::class);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/distanziere.php' => config_path('distanziere.php'),
        ], 'distanziere-config');

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                InvalidateCacheCommand::class,
                CheckVersionCommand::class,
            ]);
        }
    }

    public function provides(): array
    {
        return [
            DistanziereClientInterface::class,
            DistanziereApiClient::class,
        ];
    }
}
