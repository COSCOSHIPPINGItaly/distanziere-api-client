# Distanziere API Client

Laravel package for Distanziere route calculation and location services with long-term caching.

## Installation

```bash
composer require coscoshippingitaly/distanziere-api-client
```

Publish the config:

```bash
php artisan vendor:publish --tag=distanziere-config
```

## Configuration

Add to your `.env`:

```env
DISTANZIERE_BASE_URL=https://distanziere.resdata.it/service/api
DISTANZIERE_BEARER_TOKEN=your_token_here
DISTANZIERE_TIMEOUT=30
DISTANZIERE_CACHE_ENABLED=true
DISTANZIERE_CACHE_TTL=2592000
```

## Usage

### Via Facade

```php
use CoscoShipping\DistanziereApiClient\Facades\Distanziere;

$regions = Distanziere::getRegions('it-IT');
$provinces = Distanziere::getProvinces('009');
$route = Distanziere::getRouteInfoV2([
    'startPoint' => ['postalCode' => '20159'],
    'endPoint' => ['code' => 9112],
    'language' => 'it-IT',
]);
```

### Via Dependency Injection

```php
use CoscoShipping\DistanziereApiClient\Contracts\DistanziereClientInterface;

class MyController extends Controller
{
    public function __construct(
        protected DistanziereClientInterface $distanziereClient
    ) {}

    public function index()
    {
        return $this->distanziereClient->getRegions();
    }
}
```

## Available Methods

| Method | Description |
|--------|-------------|
| `getErrorMessages(?string $language)` | Get error messages |
| `getRegions(?string $language)` | Get regions |
| `getProvinces(?string $regionId)` | Get provinces |
| `getPoints(array $filters)` | Get points/locations |
| `getRouteInfoV1(array $params)` | Route info v1 |
| `getRouteInfoV2(array $params)` | Route info v2 |
| `getVersion()` | Get API version |

## Caching

The package uses version-based cache invalidation. Cache is automatically invalidated when the Distanziere API version changes.

### Commands

```bash
# Check for API version changes and invalidate cache
php artisan distanziere:check-version

# Manually invalidate cache
php artisan distanziere:invalidate-cache
```

### Cache TTL

- Route info: 1 year (31536000 seconds)
- Regions/Provinces: 1 year
- Other endpoints: 30 days (configurable)

## License

Proprietary - COSCO Shipping Italy