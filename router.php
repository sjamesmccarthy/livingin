<?php

/**
 * Router for `php -S localhost:8007 router.php`, mapping the hyphenated
 * public URLs (matching the source Next.js site) to this repo's directory
 * names (e.g. /carson-city -> /carsoncity/index.php).
 */

$map = [
    '/northern-nevada-city-guides' => '/index.php',

    '/washoe-valley' => '/washoe-valley/index.php',
    '/incline-village' => '/incline-village/index.php',
    '/spanish-springs' => '/spanish-springs/index.php',
    '/verdi' => '/verdi/index.php',
    '/smith-valley' => '/smith-valley/index.php',
];

// Guides that moved to their own sites; those are now the canonical versions.
$moved = [
    '/dayton' => 'https://livingindaytonvalley.com/',
    '/dayton/dayton-valley' => 'https://livingindaytonvalley.com/dayton/dayton-valley',
    '/dayton/santa-maria-ranch' => 'https://livingindaytonvalley.com/dayton/santa-maria-ranch',
    '/dayton/new-empire' => 'https://livingindaytonvalley.com/dayton/new-empire',
    '/dayton/sutro-heights' => 'https://livingindaytonvalley.com/dayton/sutro-heights',
    '/dayton/riverpark' => 'https://livingindaytonvalley.com/dayton/riverpark',
    '/fernley' => 'https://livinginfernley.com/',
    '/yerington' => 'https://livinginyerington.com/',
];
$requested = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (isset($moved[$requested])) {
    header('Location: ' . $moved[$requested], true, 301);
    return true;
}

if ($_SERVER['REQUEST_URI'] === '/mcp') { require __DIR__ . '/mcp.php'; return true; }
if (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'text/markdown') !== false && !isset($_SERVER['HTTP_X_MD_INTERNAL'])
    && !preg_match('#^/(assets|\.well-known|mcp)|\.(txt|xml|json)$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    $_GET['path'] = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    require __DIR__ . '/md.php';
    return true;
}

$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$path = $path === '' ? '/' : $path;

if (isset($map[$path])) {
    require __DIR__ . $map[$path];
    return true;
}

$file = __DIR__ . $path;
if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // serve the requested static asset as-is
}

require __DIR__ . '/index.php';
