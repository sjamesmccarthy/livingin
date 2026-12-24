<?php

/**
 * Shared header, ported from mccarthygrouprealty's components/Header.tsx.
 * Expects the including page to have set:
 *   $pageTitle, $pageDescription, $canonicalPath (e.g. "/carson-city")
 * before requiring this file.
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/site-links.php';
require_once __DIR__ . '/blocks.php';

$pageTitle = $pageTitle ?? 'Northern Nevada City Guides | McCarthy Group';
$pageDescription = $pageDescription ?? 'Explore Northern Nevada city guides with McCarthy Group at Dickson Realty.';
$canonicalPath = $canonicalPath ?? '/';

header('Link: </sitemap.xml>; rel="sitemap", </llms.txt>; rel="describedby"; type="text/plain"', false);
header('Vary: Accept', false);
require_once __DIR__ . '/agent-tools.php';

$orgId = 'https://mccarthygrouprealty.com/#agent';
$jsonLd = [
    [
        '@context' => 'https://schema.org',
        '@type' => ['RealEstateAgent', 'LocalBusiness'],
        '@id' => $orgId,
        'name' => 'James & Michele McCarthy | McCarthy Group',
        'url' => 'https://mccarthygrouprealty.com',
        'telephone' => '+1-775-391-0565',
        'email' => 'mccarthygroup@mccarthygrouprealty.com',
        'image' => 'https://mccarthygrouprealty.com/mccarthy-group-logo-2048-gold.jpg',
        'logo' => 'https://mccarthygrouprealty.com/mccarthy-group-logo-2048-gold.jpg',
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => '308 N Curry St Ste 101', 'addressLocality' => 'Carson City', 'addressRegion' => 'NV', 'postalCode' => '89703', 'addressCountry' => 'US'],
        'parentOrganization' => ['@type' => 'Organization', 'name' => 'Dickson Realty'],
        'sameAs' => [
            'https://facebook.com/REALTORsoldnevada',
            'https://instagram.com/REALTORsoldnevada',
            'https://tiktok.com/@soldnevada',
            'https://youtube.com/@soldnevada',
            'https://x.com/SoldNevada',
            'https://mccarthygrouprealty.com',
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => SITE_URL . '/#website',
        'name' => 'Living in Northern Nevada | McCarthy Group',
        'url' => SITE_URL,
        'publisher' => ['@id' => $orgId],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => SITE_URL . $canonicalPath . '#webpage',
        'url' => SITE_URL . $canonicalPath,
        'name' => $pageTitle,
        'description' => $pageDescription,
        'isPartOf' => ['@id' => SITE_URL . '/#website'],
        'about' => ['@id' => $orgId],
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
<link rel="canonical" href="<?= htmlspecialchars(SITE_URL . $canonicalPath) ?>">
<meta name="robots" content="index, follow">
<?php
// Share image: this page's header photo, or the logo where that is an SVG placeholder.
$heroCity = $data['citySlug'] ?? $data['slug'] ?? '';
$heroFile = hero_image($heroCity);
$ogImage = is_file(__DIR__ . '/..' . $heroFile) ? SITE_URL . $heroFile : SITE_URL . '/assets/images/mccarthy-group-logo-2048-gold.jpg';
?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="McCarthy Group">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
<meta property="og:url" content="<?= htmlspecialchars(SITE_URL . $canonicalPath) ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= htmlspecialchars(main_site_href('/favicon.ico')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;1,300&display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
<link rel="alternate" type="text/markdown" href="<?= htmlspecialchars(SITE_URL . $canonicalPath) ?>" title="Markdown (send Accept: text/markdown)">
<?php foreach ($jsonLd as $node): ?>
<script type="application/ld+json"><?= json_encode($node, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<script>
(function () {
  var mc = navigator.modelContext;
  if (!mc || !mc.registerTool) return;
  var contact = <?= json_encode(agent_contact_info(), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  var guides = <?= json_encode(agent_city_guides(), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
  function res(v) { return { content: [{ type: 'text', text: JSON.stringify(v) }] }; }
  try {
    mc.registerTool({ name: 'get_contact_info', description: 'Get McCarthy Group phone, email and office address.', inputSchema: { type: 'object', properties: {} }, execute: function () { return Promise.resolve(res(contact)); } });
    mc.registerTool({ name: 'list_city_guides', description: 'List Northern Nevada city guides with URLs.', inputSchema: { type: 'object', properties: {} }, execute: function () { return Promise.resolve(res({ guides: guides })); } });
    mc.registerTool({ name: 'open_city_guide', description: 'Navigate to a Northern Nevada city guide.', inputSchema: { type: 'object', properties: { slug: { type: 'string', enum: guides.map(function (g) { return g.slug; }) } }, required: ['slug'] }, execute: function (a) {
      var g = guides.filter(function (x) { return x.slug === (a && a.slug); })[0];
      if (!g) return Promise.resolve(res({ error: 'Unknown guide' }));
      window.location.assign(g.url); return Promise.resolve(res({ navigating: g.url }));
    } });
  } catch (e) {}
})();
</script>
</head>
<body>
<?php
$navLinks = [
    ['Meet The Team', main_site_href('/about-mccarthy-group')],
    ['Living In Northern Nevada', hub_href()],
    ['Relocation', main_site_href('/resources/moving-from-california-to-northern-nevada')],
    ['Blog', main_site_href('/blog')],
    ['Testimonials', main_site_href('/reviews')],
    ['Lending', main_site_href('/financing')],
    ['Resources', main_site_href('/resources')],
];
$buyHref = main_site_href('/buy-a-home-northern-nevada');
$sellHref = main_site_href('/sell-my-home-northern-nevada');
?>
<header class="site-header" id="site-header">
  <div class="container">
    <div class="logos">
      <a class="brand" href="<?= htmlspecialchars(main_site_href('/')) ?>">
        <img class="mccarthy-logo" src="/assets/images/mccarthy-group-logo-2048-gold.jpg" alt="McCarthy Group">
        <span class="brand-name">McCarthy Group</span>
      </a>
      <div class="divider"></div>
      <a href="<?= htmlspecialchars(main_site_href('/')) ?>">
        <img class="dickson-logo" src="/assets/images/dickson_logo.webp" alt="Dickson Realty">
      </a>
    </div>

    <nav class="site-nav" aria-label="Main">
      <a class="tight" href="<?= htmlspecialchars($buyHref) ?>">Buy</a>
      <span class="sep" aria-hidden="true">|</span>
      <a class="tight" href="<?= htmlspecialchars($sellHref) ?>">Sell</a>
      <?php foreach ($navLinks as [$label, $href]): ?>
        <a href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <button type="button" class="mobile-menu-toggle" aria-label="Open navigation menu" onclick="document.getElementById('mobile-menu').classList.add('open'); document.body.style.overflow = 'hidden';">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18v-2H3zm0-5h18v-2H3zm0-7v2h18V6z"></path></svg>
    </button>
  </div>
</header>

<div id="mobile-menu" class="mobile-menu" role="dialog" aria-modal="true" aria-label="Navigation menu">
  <div class="mobile-menu-top">
    <div class="logos">
      <a class="brand" href="<?= htmlspecialchars(main_site_href('/')) ?>">
        <img class="mccarthy-logo" src="/assets/images/mccarthy-group-logo-2048-gold.jpg" alt="McCarthy Group">
        <span class="brand-name">McCarthy Group</span>
      </a>
      <div class="divider"></div>
      <img class="dickson-logo" src="/assets/images/dickson_logo.webp" alt="Dickson Realty">
    </div>
    <button type="button" class="mobile-menu-close" aria-label="Close navigation menu" onclick="document.getElementById('mobile-menu').classList.remove('open'); document.body.style.overflow = '';"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg></button>
  </div>

  <nav class="mobile-menu-links" aria-label="Mobile">
    <?php foreach (array_merge([['Home', main_site_href('/')], ['Buy', $buyHref], ['Sell', $sellHref]], $navLinks) as [$label, $href]): ?>
      <a href="<?= htmlspecialchars($href) ?>"<?= $href === $canonicalPath ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a>
    <?php endforeach; ?>
  </nav>

  <div class="mobile-menu-contact">
    <a class="row" href="tel:+17753910565">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
      (775) 391-0565
    </a>
    <a class="row email" href="mailto:mccarthygroup@mccarthygrouprealty.com">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path d="M3 5h18v14H3z"/><path d="m3 6 9 7 9-7"/></svg>
      <span>mccarthygroup@mccarthygrouprealty.com</span>
    </a>
    <div class="social">
      <a href="https://facebook.com/REALTORsoldnevada" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2m13 2h-2.5A3.5 3.5 0 0 0 12 8.5V11h-2v3h2v7h3v-7h3v-3h-3V9a1 1 0 0 1 1-1h2V5z"/></svg></a>
      <a href="https://instagram.com/REALTORsoldnevada" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg></a>
      <a href="https://g.page/r/CXaCAoeDUVXzEAI/review" target="_blank" rel="noopener noreferrer" aria-label="Google"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09zM12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23zM5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93zM12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg></a>
      <a href="https://tiktok.com/@soldnevada" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 1h-3.2v14.6c0 1.5-1.2 2.7-2.7 2.7s-2.7-1.2-2.7-2.7 1.2-2.7 2.7-2.7c.3 0 .6 0 .9.1V9.7c-.3 0-.6-.1-.9-.1-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6V8.3c1.2.9 2.7 1.4 4.3 1.4V6.5c-2.5 0-4.4-2-4.4-4.5V1z"/></svg></a>
    </div>
  </div>
</div>

<script>
(function () {
  var header = document.getElementById('site-header');
  function update() { header.toggleAttribute('data-scrolled', window.scrollY > 40); }
  update();
  window.addEventListener('scroll', update, { passive: true });
})();
</script>
