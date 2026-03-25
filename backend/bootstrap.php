<?php

declare(strict_types=1);

/**
 * App base URL path (e.g. /BLUINQ) for assets — from the root entry script.
 */
if (!defined('BLUINQ_PUBLIC_BASE')) {
    $sn = (string) ($_SERVER['SCRIPT_NAME'] ?? '/');
    $base = rtrim(str_replace('\\', '/', dirname($sn)), '/');
    define('BLUINQ_PUBLIC_BASE', $base === '/' ? '' : $base);
}

/** Public URL path (no .php), e.g. url_path('dashboard') → /BLUINQ/dashboard */
function url_path(string $path = ''): string
{
    $path = trim($path, '/');
    $base = BLUINQ_PUBLIC_BASE;

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}
