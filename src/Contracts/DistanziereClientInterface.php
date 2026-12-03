<?php

namespace CoscoShipping\DistanziereApiClient\Contracts;

interface DistanziereClientInterface
{
    /**
     * Get all error messages.
     *
     * @param  string|null  $language  Language code (e.g., 'it-IT', 'en-US')
     * @return array Response with success, status_code, and data/error
     */
    public function getErrorMessages(?string $language = null): array;

    /**
     * Get all regions.
     *
     * @param  string|null  $language  Language code (e.g., 'it-IT', 'en-US')
     * @return array Response with success, status_code, and data/error
     */
    public function getRegions(?string $language = null): array;

    /**
     * Get provinces, optionally filtered by region ID.
     *
     * @param  string|null  $regionId  Region ID to filter by
     * @return array Response with success, status_code, and data/error
     */
    public function getProvinces(?string $regionId = null): array;

    /**
     * Get points (locations) with optional filters.
     *
     * @param  array  $filters  Filter parameters
     * @return array Response with success, status_code, and data/error
     */
    public function getPoints(array $filters = []): array;

    /**
     * Get route info (version 1).
     *
     * @param  array  $params  Route parameters
     * @return array Response with success, status_code, and data/error
     */
    public function getRouteInfoV1(array $params): array;

    /**
     * Get route info (version 2).
     *
     * @param  array  $params  Route parameters
     * @return array Response with success, status_code, and data/error
     */
    public function getRouteInfoV2(array $params): array;

    /**
     * Get the API version to check for cache invalidation.
     *
     * @return array Response with success, status_code, and data/error
     */
    public function getVersion(): array;
}
