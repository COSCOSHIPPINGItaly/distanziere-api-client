<?php

namespace CoscoShipping\DistanziereApiClient\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class InvalidateCacheCommand extends Command
{
    protected $signature = 'distanziere:invalidate-cache 
                            {--prefix= : Cache prefix to invalidate (default: config value)}';

    protected $description = 'Manually invalidate Distanziere API cache';

    public function handle(): int
    {
        $prefix = $this->option('prefix') ?? config('distanziere.cache.prefix', 'distanziere');
        $versionKey = config('distanziere.cache.version_key', 'distanziere:api_version');

        $this->info("Invalidating cache with prefix: {$prefix}");

        // Forget version key to force refresh
        Cache::forget($versionKey);
        $this->info('Version cache cleared.');

        // Note: With version-based keys, old entries become orphaned
        // They will expire naturally based on TTL
        // For immediate cleanup, you'd need a taggable cache store

        $this->warn('Note: Old cache entries with previous version will expire naturally.');
        $this->info("Run 'distanziere:check-version' to fetch and cache new version.");

        return Command::SUCCESS;
    }
}
