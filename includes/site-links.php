<?php

/**
 * Cross-repo link helpers shared by header.php and footer.php.
 *
 * Each repo's config.php defines $localCitySlugs: the city slugs whose pages
 * actually live in THIS repo, so links to them stay root-relative. Every
 * other city slug resolves to its own domain (falling back to
 * mccarthygrouprealty.com for cities that don't have one yet). Non-city
 * McCarthy Group pages always resolve to the absolute MAIN_SITE_URL.
 */

$cityDomains = [
    'reno' => 'https://livinginrenosparks.com',
    'sparks' => 'https://livinginrenosparks.com',
    'carson-city' => 'https://livingincarsoncity.com',
    'minden' => 'https://livinginminden.com',
    'gardnerville' => 'https://livingingardnerville.com',
    'dayton' => 'https://livingindaytonvalley.com',
    'fernley' => 'https://livinginfernley.com',
    'yerington' => 'https://livinginyerington.com',
    'fallon' => 'https://livinginfallon.com',
];

// Cities whose domain serves that city's guide directly at "/" (as opposed
// to livinginrenosparks.com, whose "/" is a combined Reno+Sparks landing
// page and whose city guides live at "/reno" and "/sparks").
$cityDomainRoots = ['carson-city', 'minden', 'gardnerville', 'dayton', 'fernley', 'fallon', 'yerington'];

function main_site_href(string $path): string
{
    return rtrim(MAIN_SITE_URL, '/') . $path;
}

// Links to the Northern Nevada city guides hub (livinginnorthernnevada.com).
// The livingin repo IS that hub, so it just links to its own root; every
// other repo links out to the hub's domain.
function hub_href(): string
{
    return defined('NORTHERN_NEVADA_HUB_URL') ? NORTHERN_NEVADA_HUB_URL . '/' : '/';
}

function city_guide_href(string $citySlug, ?string $neighborhoodSlug = null): string
{
    global $cityDomains, $cityDomainRoots, $localCitySlugs;

    $path = '/' . $citySlug . ($neighborhoodSlug ? '/' . $neighborhoodSlug : '');

    if (in_array($citySlug, $localCitySlugs ?? [], true)) {
        // A town with its own domain serves its guide at "/", its canonical URL.
        if (!$neighborhoodSlug && $localCitySlugs === [$citySlug] && in_array($citySlug, $cityDomainRoots, true)) {
            return '/';
        }

        return $path;
    }

    $domain = $cityDomains[$citySlug] ?? rtrim(MAIN_SITE_URL, '/');

    if (!$neighborhoodSlug && in_array($citySlug, $cityDomainRoots, true) && isset($cityDomains[$citySlug])) {
        return rtrim($domain, '/') . '/';
    }

    return rtrim($domain, '/') . $path;
}
