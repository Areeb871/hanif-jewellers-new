<?php

namespace App\Support;

use Illuminate\Http\Request;

class SiteDevice
{
    /**
     * True for phones/tablets — skip desktop-only markup, images, and videos.
     *
     * User-Agent wins over Sec-CH-UA-Mobile. PageSpeed / DevTools sometimes
     * send CH Mobile=?0 while using a Mobile UA + narrow viewport; trusting
     * ?0 first caused desktop HTML (and broken logos) on mobile lab runs.
     */
    public static function isMobile(?Request $request = null): bool
    {
        $request ??= request();
        $ua = (string) $request->userAgent();

        if ($ua !== '' && preg_match(
            '/Mobile|Android|iPhone|iPod|iPad|webOS|BlackBerry|IEMobile|Opera Mini|Tablet|Silk|Kindle|PlayBook/i',
            $ua
        )) {
            return true;
        }

        // Lighthouse mobile runs often include this token
        if ($ua !== '' && stripos($ua, 'Chrome-Lighthouse') !== false && stripos($ua, 'Android') !== false) {
            return true;
        }

        $chMobile = strtolower((string) $request->header('Sec-CH-UA-Mobile', ''));
        if ($chMobile === '?1') {
            return true;
        }

        return false;
    }

    public static function isDesktop(?Request $request = null): bool
    {
        return ! self::isMobile($request);
    }
}
