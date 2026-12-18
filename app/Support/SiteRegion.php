<?php

namespace App\Support;

class SiteRegion
{
    public const CODES = [
        'en-pk' => ['locale' => 'en', 'market' => 'pk', 'region' => 'pk'],
        'en-uae' => ['locale' => 'en', 'market' => 'uae', 'region' => 'uae'],
        'ar-uae' => ['locale' => 'ar', 'market' => 'uae', 'region' => 'ar'],
    ];

    public static function isValidCode(?string $code): bool
    {
        return is_string($code) && isset(self::CODES[$code]);
    }

    public static function fromRegion(string $region): string
    {
        return match (strtolower(trim($region))) {
            'uae' => 'en-uae',
            'ar' => 'ar-uae',
            default => 'en-pk',
        };
    }

    public static function fromLocaleMarket(string $locale, string $market): string
    {
        if ($locale === 'ar') {
            return 'ar-uae';
        }

        return $market === 'uae' ? 'en-uae' : 'en-pk';
    }

    /**
     * @return array{locale: string, market: string, region: string}|null
     */
    public static function resolve(?string $code): ?array
    {
        $code = strtolower(trim((string) $code));

        return self::CODES[$code] ?? null;
    }

    public static function homeUrl(string $code, bool $auto = false): string
    {
        $code = self::isValidCode($code) ? $code : 'en-pk';

        // $auto is kept for callers but never shown in the URL (session tracks geo).
        return '/'.$code.'/';
    }

    public static function codeFromRequestPath(?string $path = null): ?string
    {
        $path = trim((string) ($path ?? request()?->path() ?? ''), '/');
        if ($path === '') {
            return null;
        }

        $first = strtolower(explode('/', $path)[0] ?? '');

        return self::isValidCode($first) ? $first : null;
    }
}
