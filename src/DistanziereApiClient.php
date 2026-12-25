<?php

namespace CoscoShipping\DistanziereApiClient;

use CoscoShipping\DistanziereApiClient\Contracts\DistanziereClientInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Psr\Log\LoggerInterface;

class DistanziereApiClient implements DistanziereClientInterface
{
    protected Client $client;

    protected string $baseUrl;

    protected ?string $bearerToken;

    protected ?LoggerInterface $logger;

    public function __construct(
        string $baseUrl = 'https://distanziere.resdata.it/service/api',
        ?string $bearerToken = null,
        ?LoggerInterface $logger = null,
        int $timeout = 30
    ) {
        $this->baseUrl = $baseUrl;
        $this->bearerToken = $bearerToken;
        $this->logger = $logger;
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => $timeout,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function setBearerToken(string $token): self
    {
        $this->bearerToken = $token;

        return $this;
    }

    public function setLogger(?LoggerInterface $logger): self
    {
        $this->logger = $logger;

        return $this;
    }

    protected function makeRequest(string $method, string $endpoint, array $options = []): array
    {
        $headers = $options['headers'] ?? [];
        if ($this->bearerToken) {
            $headers['Authorization'] = 'Bearer '.$this->bearerToken;
        }
        $options['headers'] = $headers;

        try {
            $response = $this->client->request($method, $endpoint, $options);
            $body = json_decode($response->getBody()->getContents(), true);

            return [
                'success' => true,
                'status_code' => $response->getStatusCode(),
                'data' => $body,
            ];
        } catch (RequestException $e) {
            $errorResponse = [
                'success' => false,
                'status_code' => $e->getCode(),
                'error' => $e->getMessage(),
            ];

            $response = $e->getResponse();
            if ($response !== null) {
                $errorBody = json_decode($response->getBody()->getContents(), true);
                $errorResponse['data'] = $errorBody;
            }

            $this->logError('Distanziere API request failed', [
                'method' => $method,
                'endpoint' => $endpoint,
                'error' => $errorResponse,
            ]);

            return $errorResponse;
        } catch (\Exception $e) {
            $this->logError('Distanziere API unexpected error', [
                'method' => $method,
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status_code' => 500,
                'error' => 'Unexpected error: '.$e->getMessage(),
            ];
        }
    }

    protected function logError(string $message, array $context = []): void
    {
        if ($this->logger) {
            $this->logger->error($message, $context);
        }
    }

    public function getErrorMessages(?string $language = null): array
    {
        $query = $language ? ['language' => $language] : [];

        return $this->makeRequest('GET', 'services/V1.Registry/ErrorMessageList', [
            'query' => $query,
        ]);
    }

    public function getRegions(?string $language = null): array
    {
        $query = $language ? ['language' => $language] : [];

        return $this->makeRequest('GET', 'services/V1.Registry/RegionList', [
            'query' => $query,
        ]);
    }

    public function getProvinces(?string $regionId = null): array
    {
        $query = $regionId ? ['regionId' => $regionId] : [];

        return $this->makeRequest('GET', 'services/V1.Registry/ProvinceList', [
            'query' => $query,
        ]);
    }

    public function getPoints(array $filters = []): array
    {
        return $this->makeRequest('POST', 'services/V1.Registry/PointList', [
            'json' => $filters,
        ]);
    }

    public function getRouteInfoV1(array $params): array
    {
        return $this->makeRequest('POST', 'services/V1.Route/Info', [
            'json' => $params,
        ]);
    }

    public function getRouteInfoV2(array $params): array
    {
        return $this->makeRequest('POST', 'services/V2.Route/Info', [
            'json' => $params,
        ]);
    }

    public function getVersion(): array
    {
        return $this->makeRequest('GET', 'services/V1.Registry/Version', []);
    }
}
