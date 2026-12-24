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
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => '308 N Curry St Ste 202', 'addressLocality' => 'Carson City', 'addressRegion' => 'NV', 'postalCode' => '89703', 'addressCountry' => 'US'],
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
<link rel="icon" href="<?= htmlspecialchars(main_site_href('/favicon.ico')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;1,300&display=swap">
<link rel="stylesheet" href="/assets/css/style.css">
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
    ['Reviews', main_site_href('/reviews')],
    ['Finance', main_site_href('/financing')],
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

    <button type="button" class="mobile-menu-toggle" aria-label="Open navigation menu" onclick="document.getElementById('mobile-menu').classList.add('open')">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18v-2H3zm0-5h18v-2H3zm0-7v2h18V6z"></path></svg>
    </button>
  </div>
</header>

<div id="mobile-menu" class="mobile-menu">
  <div class="mobile-menu-close">
    <button type="button" aria-label="Close navigation menu" onclick="document.getElementById('mobile-menu').classList.remove('open')"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 7.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"></path></svg></button>
  </div>
  <a href="<?= htmlspecialchars($buyHref) ?>">Buy</a>
  <a href="<?= htmlspecialchars($sellHref) ?>">Sell</a>
  <?php foreach ($navLinks as [$label, $href]): ?>
    <a href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a>
  <?php endforeach; ?>
</div>

<script>
(function () {
  var header = document.getElementById('site-header');
  function update() { header.toggleAttribute('data-scrolled', window.scrollY > 40); }
  update();
  window.addEventListener('scroll', update, { passive: true });
})();
</script>
