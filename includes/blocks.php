<?php

/**
 * Page banner and contact box shared by the guide templates and hub pages,
 * matching mccarthygrouprealty.com's partials/page-hero and partials/cta.
 */

require_once __DIR__ . '/site-links.php';

function hero_image(string $citySlug): string
{
    $photos = ['carson-city' => 1, 'gardnerville' => 3, 'minden' => 3, 'sparks' => 4, 'washoe-valley' => 5, 'reno' => 6];

    return '/assets/images/hero-' . ($photos[$citySlug] ?? 2) . '.jpg';
}

/**
 * BreadcrumbList items from [name, url] pairs, skipping a repeated URL.
 *
 * @param array<int, array{0: string, 1: string}> $trail
 * @return array<int, array<string, mixed>>
 */
function breadcrumb_items(array $trail): array
{
    $items = [];
    $seen = [];
    foreach ($trail as [$name, $url]) {
        if (!isset($seen[$url])) {
            $seen[$url] = count($items);
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $name, 'item' => $url];
        } else {
            $items[$seen[$url]]['name'] = $name;
        }
    }

    return $items;
}

/** Describes what each header photo shows, for screen readers and search. */
function hero_alt(string $image): string
{
    return [
        'hero-1.jpg' => 'Aerial view of the Nevada State Capitol dome among trees in Carson City',
        'hero-2.jpg' => 'View across a Northern Nevada valley from a pine-covered hillside',
        'hero-3.jpg' => 'Aerial view of a town park and gazebo below the Sierra Nevada in the Carson Valley',
        'hero-4.jpg' => 'Aerial view of a Northern Nevada city with a pond and mountains in autumn',
        'hero-5.jpg' => 'Golden meadow, lake and mountains in Washoe Valley',
        'hero-6.jpg' => 'The Reno Arch lit up at night',
        'hero-placeholder.svg' => 'Illustration of Northern Nevada mountains',
    ][basename($image)] ?? 'Northern Nevada landscape';
}

/** $kickerHref turns the small label above the heading into a link. */
function page_hero(string $image, string $kicker, string $title, ?string $accent = null, ?string $kickerHref = null): void
{
    $label = htmlspecialchars($kicker);
    if ($kickerHref !== null) {
        $label = '<a href="' . htmlspecialchars($kickerHref) . '">' . $label . '</a>';
    }
    ?>
<section class="page-hero">
  <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars(hero_alt($image)) ?>" fetchpriority="high">
  <div class="container">
    <p class="kicker"><?= $label ?></p>
    <h1><?= htmlspecialchars($title) ?><?php if ($accent !== null): ?> <em><?= htmlspecialchars($accent) ?></em><?php endif; ?></h1>
  </div>
</section>
<?php
}

/** $title is the start of the heading, $accent its italic ending. */
function cta_box(string $title, string $accent, string $text): void
{
    ?>
<div class="cta-box">
  <h2><span class="eyebrow">Get In Touch</span> <span class="section-title"><?= htmlspecialchars($title) ?> <em><?= htmlspecialchars($accent) ?></em></span></h2>
  <p><?= htmlspecialchars($text) ?></p>
  <div class="cta-actions">
    <a class="btn btn-primary" href="tel:+17753910565">Call (775) 391-0565</a>
    <a class="btn" href="<?= htmlspecialchars(main_site_href('/#get-in-touch')) ?>">Make Appointment With McCarthy Group</a>
  </div>
</div>
<?php
}
