<?php

namespace CoscoShipping\DistanziereApiClient\Facades;

use CoscoShipping\DistanziereApiClient\Contracts\DistanziereClientInterface;
use CoscoShipping\DistanziereApiClient\Decorators\CachedDistanziereClient;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array getErrorMessages(?string $language = null)
 * @method static array getRegions(?string $language = null)
 * @method static array getProvinces(?string $regionId = null)
 * @method static array getPoints(array $filters = [])
 * @method static array getRouteInfoV1(array $params)
 * @method static array getRouteInfoV2(array $params)
 * @method static array getVersion()
 * @method static string getCachedVersion()
 * @method static void invalidateCache()
 *
 * @see DistanziereClientInterface
 * @see CachedDistanziereClient
 */
class Distanziere extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistanziereClientInterface::class;
    }
}
