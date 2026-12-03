<?php

namespace CoscoShipping\DistanziereApiClient\Commands;

use CoscoShipping\DistanziereApiClient\Contracts\DistanziereClientInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CheckVersionCommand extends Command
{
    protected $signature = 'distanziere:check-version';

    protected $description = 'Check Distanziere API version and invalidate cache if changed';

    public function handle(DistanziereClientInterface $client): int
    {
        $versionCacheKey = config('distanziere.cache.version_key', 'distanziere:api_version');
        $currentVersion = Cache::get($versionCacheKey);

        $this->info('Current cached version: '.($currentVersion ?? 'none'));

        $response = $client->getVersion();

        if (! $response['success']) {
            $this->error('Failed to fetch version: '.($response['error'] ?? 'Unknown error'));

            return Command::FAILURE;
        }

        $newVersion = $response['data']['version'] ?? 'unknown';
        $this->info("API version: {$newVersion}");

        if ($currentVersion !== $newVersion) {
            $this->warn('Version changed! Invalidating cache...');

            Cache::put($versionCacheKey, $newVersion, config('distanziere.cache.version_check_ttl', 3600));

            // The version-based cache keys will automatically be invalidated
            // because they include the version in the key

            $this->info('Cache invalidated. New version cached.');
        } else {
            $this->info('Version unchanged. Cache remains valid.');
        }

        return Command::SUCCESS;
    }
}
