<?php

namespace CoscoShipping\DistanziereApiClient\Decorators;

use CoscoShipping\DistanziereApiClient\Contracts\DistanziereClientInterface;
use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

class CachedDistanziereClient implements DistanziereClientInterface
{
    protected DistanziereClientInterface $client;

    protected CacheRepository|CacheFactory $cache;

    protected int $defaultTtl;

    protected string $cachePrefix;

    protected string $versionCacheKey;

    public function __construct(
        DistanziereClientInterface $client,
        CacheRepository|CacheFactory $cache,
        int $defaultTtl = 2592000, // 30 days default
        string $cachePrefix = 'distanziere',
        string $versionCacheKey = 'distanziere:api_version'
    ) {
        $this->client = $client;
        $this->cache = $cache;
        $this->defaultTtl = $defaultTtl;
        $this->cachePrefix = $cachePrefix;
        $this->versionCacheKey = $versionCacheKey;
    }

    public function getErrorMessages(?string $language = null): array
    {
        return $this->cachedCall('error_messages', [$language], fn () => $this->client->getErrorMessages($language));
    }

    public function getRegions(?string $language = null): array
    {
        return $this->cachedCall('regions', [$language], fn () => $this->client->getRegions($language));
    }

    public function getProvinces(?string $regionId = null): array
    {
        return $this->cachedCall('provinces', [$regionId], fn () => $this->client->getProvinces($regionId));
    }

    public function getPoints(array $filters = []): array
    {
        return $this->cachedCall('points', [$filters], fn () => $this->client->getPoints($filters));
    }

    public function getRouteInfoV1(array $params): array
    {
        return $this->cachedCall('route:v1', [$params], fn () => $this->client->getRouteInfoV1($params), 31536000); // 1 year
    }

    public function getRouteInfoV2(array $params): array
    {
        return $this->cachedCall('route:v2', [$params], fn () => $this->client->getRouteInfoV2($params), 31536000); // 1 year
    }

    public function getVersion(): array
    {
        // Version is always fetched fresh to check for changes
        return $this->client->getVersion();
    }

    /**
     * Get the current API version, using cache with short TTL.
     */
    public function getCachedVersion(): string
    {
        return $this->cache->remember($this->versionCacheKey, 3600, function () {
            $response = $this->client->getVersion();

            return $response['success'] ? ($response['data']['version'] ?? 'unknown') : 'unknown';
        });
    }

    /**
     * Invalidate all cached data when version changes.
     */
    public function invalidateCache(): void
    {
        // Clear all cache entries with our prefix
        if (method_exists($this->cache, 'flush')) {
            // If using a tagged cache, we could use tags
            // For now, we'll rely on version-based keys
        }

        // Force version refresh
        $this->cache->forget($this->versionCacheKey);
    }

    protected function cachedCall(string $endpoint, array $params, callable $callback, ?int $ttl = null): array
    {
        $ttl = $ttl ?? $this->defaultTtl;
        $version = $this->getCachedVersion();

        // Create cache key including version for automatic invalidation
        $cacheKey = $this->buildCacheKey($endpoint, $params, $version);

        return $this->cache->remember($cacheKey, $ttl, $callback);
    }

    protected function buildCacheKey(string $endpoint, array $params, string $version): string
    {
        $paramHash = hash('sha256', serialize($params));

        return "{$this->cachePrefix}:{$version}:{$endpoint}:{$paramHash}";
    }
}
