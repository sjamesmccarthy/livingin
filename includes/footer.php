<?php

/**
 * Shared footer, ported from mccarthygrouprealty's components/PublicFooter.tsx.
 */

require_once __DIR__ . '/site-links.php';

$footerAgents = [
    ['name' => 'James McCarthy', 'phone' => '(775) 495-7061', 'email' => 'jmccarthy@dicksonrealty.com', 'license' => 'NV S.204824'],
    ['name' => 'Michele McCarthy', 'phone' => '(775) 622-6061', 'email' => 'mmccarthy@dicksonrealty.com', 'license' => 'NV BS.146763'],
];

// Same brand icon shapes (24x24, filled) as mccarthygrouprealty.com's footer.
$footerSocial = [
    ['label' => 'Facebook', 'href' => 'https://facebook.com/REALTORsoldnevada', 'icon' => '<path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2m13 2h-2.5A3.5 3.5 0 0 0 12 8.5V11h-2v3h2v7h3v-7h3v-3h-3V9a1 1 0 0 1 1-1h2V5z"/>'],
    ['label' => 'Instagram', 'href' => 'https://instagram.com/REALTORsoldnevada', 'icon' => '<path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/>'],
    ['label' => 'Google', 'href' => 'https://g.page/r/CXaCAoeDUVXzEAI/review', 'icon' => '<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09zM12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23zM5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93zM12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>'],
    ['label' => 'TikTok', 'href' => 'https://tiktok.com/@soldnevada', 'icon' => '<path d="M16.6 1h-3.2v14.6c0 1.5-1.2 2.7-2.7 2.7s-2.7-1.2-2.7-2.7 1.2-2.7 2.7-2.7c.3 0 .6 0 .9.1V9.7c-.3 0-.6-.1-.9-.1-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6V8.3c1.2.9 2.7 1.4 4.3 1.4V6.5c-2.5 0-4.4-2-4.4-4.5V1z"/>'],
];

$footerNavColumns = [
    [
        'heading' => 'Explore',
        'links' => [
            ['label' => 'Home', 'href' => main_site_href('/')],
            ['label' => 'Meet the Team', 'href' => main_site_href('/about-mccarthy-group')],
            ['label' => 'Blog', 'href' => main_site_href('/blog')],
            ['label' => 'Testimonials', 'href' => main_site_href('/reviews')],
            ['label' => 'Leave a Testimonial', 'href' => main_site_href('/leave-a-review')],
        ],
    ],
    [
        'heading' => 'Buy & Sell',
        'links' => [
            ['label' => 'Why Buy With Us', 'href' => main_site_href('/buy-a-home-northern-nevada')],
            ['label' => 'Why List With Us', 'href' => main_site_href('/sell-my-home-northern-nevada')],
            ['label' => 'Lending', 'href' => main_site_href('/financing')],
        ],
    ],
    [
        'heading' => 'City Guides',
        'links' => [
            ['label' => 'Reno', 'href' => city_guide_href('reno')],
            ['label' => 'Sparks', 'href' => city_guide_href('sparks')],
            ['label' => 'Carson City', 'href' => city_guide_href('carson-city')],
            ['label' => 'Dayton', 'href' => city_guide_href('dayton')],
            ['label' => 'Minden', 'href' => city_guide_href('minden')],
            ['label' => 'Gardnerville', 'href' => city_guide_href('gardnerville')],
            ['label' => 'Washoe Valley', 'href' => city_guide_href('washoe-valley')],
            ['label' => 'Incline Village', 'href' => city_guide_href('incline-village')],
            ['label' => 'Spanish Springs', 'href' => city_guide_href('spanish-springs')],
            ['label' => 'Verdi', 'href' => city_guide_href('verdi')],
            ['label' => 'Fernley', 'href' => city_guide_href('fernley')],
            ['label' => 'Fallon', 'href' => city_guide_href('fallon')],
            ['label' => 'Yerington', 'href' => city_guide_href('yerington')],
            ['label' => 'Smith Valley', 'href' => city_guide_href('smith-valley')],
        ],
    ],
    [
        'heading' => 'Resources',
        'links' => [
            ['label' => 'Buyer & Seller FAQs', 'href' => main_site_href('/resources')],
            ['label' => 'Buying a House in Nevada', 'href' => main_site_href('/resources/buying-a-house-in-nevada-step-by-step')],
            ['label' => 'Selling Your Home in Nevada', 'href' => main_site_href('/resources/selling-your-home-in-nevada')],
            ['label' => 'Moving from California to NV', 'href' => main_site_href('/resources/moving-from-california-to-northern-nevada')],
            ['label' => 'Living in Northern Nevada', 'href' => main_site_href('/resources/living-in-northern-nevada')],
            ['label' => 'Find a Realtor', 'href' => main_site_href('/find-a-realtor-northern-nevada')],
            ['label' => 'Lending', 'href' => main_site_href('/financing')],
            ['label' => 'Conventional Mortgage Calculator', 'href' => 'https://www.omglending.com/conventional-mortgage-calculator/'],
            ['label' => 'VA Mortgage Calculator', 'href' => 'https://www.omglending.com/va-mortgage-calculator/'],
            ['label' => 'FHA Mortgage Calculator', 'href' => 'https://www.omglending.com/fha-mortgage-calculator/'],
        ],
    ],
    [
        'heading' => 'Other Sites',
        'links' => [
            ['label' => 'LivingInNorthernNevada.com', 'href' => hub_href()],
            ['label' => 'LivingInRenoSparks.com', 'href' => city_guide_href('reno')],
            ['label' => 'LivingInCarsonCity.com', 'href' => city_guide_href('carson-city')],
            ['label' => 'LivingInMinden.com', 'href' => city_guide_href('minden')],
            ['label' => 'LivingInGardnerville.com', 'href' => city_guide_href('gardnerville')],
            ['label' => 'LivingInDaytonValley.com', 'href' => 'https://livingindaytonvalley.com/'],
            ['label' => 'LivingInFernley.com', 'href' => 'https://livinginfernley.com/'],
            ['label' => 'LivingInFallon.com', 'href' => 'https://livinginfallon.com/'],
            ['label' => 'LivingInYerington.com', 'href' => 'https://livinginyerington.com/'],
            ['label' => 'BestRealtorInRenoSparks.com', 'href' => main_site_href('/about-mccarthy-group')],
            ['label' => 'BestRealtorInCarsonCity.com', 'href' => main_site_href('/about-mccarthy-group')],
            ['label' => 'SellingNevadaRealEstate.com', 'href' => main_site_href('/sell-my-home-northern-nevada')],
            ['label' => 'SoldNevada.com', 'href' => main_site_href('/buy-a-home-northern-nevada')],
        ],
    ],
];

function footer_is_external(string $href): bool
{
    return str_starts_with($href, 'http://') || str_starts_with($href, 'https://');
}

$footerYear = date('Y');
?>
<footer class="site-footer">
  <div class="container">

    <div class="footer-top">
      <div class="footer-brand">
        <img src="/assets/images/mccarthy-group-logo-2048-gold.jpg" alt="McCarthy Group">
        <div>
          <p class="name">McCarthy Group</p>
          <p class="brokerage">Dickson Realty</p>
          <p class="address">308 N Curry St Ste 101<br>Carson City, NV 89703</p>
          <a class="phone" href="tel:+17758826300">(775) 882-6300</a>
        </div>
      </div>

      <div class="footer-agents">
        <?php foreach ($footerAgents as $agent): ?>
          <div>
            <p class="agent-name"><?= htmlspecialchars($agent['name']) ?></p>
            <a href="tel:<?= htmlspecialchars(preg_replace('/[^\d+]/', '', $agent['phone'])) ?>"><?= htmlspecialchars($agent['phone']) ?></a>
            <a href="mailto:<?= htmlspecialchars($agent['email']) ?>"><?= htmlspecialchars($agent['email']) ?></a>
            <p class="license"><?= htmlspecialchars($agent['license']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="footer-social">
        <?php foreach ($footerSocial as $social): ?>
          <a href="<?= htmlspecialchars($social['href']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= htmlspecialchars($social['label']) ?>"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><?= $social['icon'] ?></svg></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="footer-columns">
      <?php foreach ($footerNavColumns as $col): ?>
        <div>
          <h3><?= htmlspecialchars($col['heading']) ?></h3>
          <ul>
            <?php foreach ($col['links'] as $link): $ext = footer_is_external($link['href']); ?>
              <li><a href="<?= htmlspecialchars($link['href']) ?>"<?= $ext ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= htmlspecialchars($link['label']) ?><?php if ($ext): ?> <svg class="icon-external-link" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6" /><path d="M10 14 21 3" /><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" /></svg><?php endif; ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="footer-legal">
      <div>
        <p>Information deemed reliable but not guaranteed. Equal Housing Opportunity.</p>
        <p>Copyright <?= htmlspecialchars($footerYear) ?> McCarthy Group LLC at Dickson Realty. All rights reserved. <a href="<?= htmlspecialchars(main_site_href('/privacy')) ?>">Privacy Policy</a> | <a href="<?= htmlspecialchars(main_site_href('/contact')) ?>">Contact</a> | <a href="<?= htmlspecialchars(main_site_href('/terms')) ?>">Terms</a></p>
        <p class="powered-by">Designed by the <button type="button" class="pink-goat-btn" aria-label="Pink Goat"><span>Pink Goat</span><img src="/assets/images/pink-goat-logo.png" alt="" aria-hidden="true"></button></p>
      </div>
      <div class="footer-mls">
        <img src="/assets/images/relator-mls-logo.png" alt="Realtor and MLS logos">
      </div>
    </div>

  </div>
</footer>
<script src="/assets/js/pink-goat.js" defer></script>
</body>
</html>
