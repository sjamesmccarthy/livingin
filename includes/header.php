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
      <a href="https://facebook.com/REALTORsoldnevada" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
      <a href="https://instagram.com/REALTORsoldnevada" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01" stroke-width="2"/></svg></a>
      <a href="https://g.page/r/CXaCAoeDUVXzEAI/review" target="_blank" rel="noopener noreferrer" aria-label="Google"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19.5 6.5A9 9 0 1 0 21 11.5h-9"/></svg></a>
      <a href="https://tiktok.com/@soldnevada" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3v12.5a4.5 4.5 0 1 1-4.5-4.5M14 3c.5 3 2.5 5 5.5 5.5"/></svg></a>
      <a href="https://youtube.com/@soldnevada" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/></svg></a>
      <a href="https://x.com/SoldNevada" target="_blank" rel="noopener noreferrer" aria-label="X"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4l11.5 16H20L8.5 4zM4 20l6.8-7.3M20 4l-6.8 7.3"/></svg></a>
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
