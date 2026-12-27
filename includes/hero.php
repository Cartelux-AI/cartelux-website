<?php
// Optional per-page overrides (used by the /au page).
$hero = array_merge([
  'eyebrow' => 'THE AI DEMAND ENGINE FOR AUTOMOTIVE NETWORKS',
  'title'   => 'Demand for every dealer.',
  'lede'    => 'OEMs, national distributors and large dealer groups use Cartelux to run every dealer&rsquo;s local demand on one neutral platform. One brief in. Dealer-ready campaigns out across digital channels, including Google and Meta, live in days, with leads reported by dealer.',
], $hero ?? []);
?>
<section class="hero">


  <div class="wrap">
    <div class="hero-row">
      <div class="hero-copy">
        <p class="eyebrow"><?php echo $hero['eyebrow']; ?></p>
        <h1><?php echo $hero['title']; ?></h1>
        <p class="lede"><?php echo $hero['lede']; ?></p>

        <div class="hero-cta">
          <a class="btn btn-light" href="/request-demo">BOOK A DEMO</a>
          <a class="btn btn-ghost-light" href="/solutions">SEE HOW IT WORKS</a>
        </div>
      </div>

      <div class="hero-media">
        <video autoplay muted loop playsinline preload="metadata" poster="/images/hero-poster.webp" width="400" height="320" aria-hidden="true" tabindex="-1">
          <source src="/images/cartelux_main_sm.mp4" type="video/mp4">
        </video>
      </div>
    </div>
  </div>
</section>
<div class="logo-strip" role="group" aria-label="Trusted by leading automotive brands">
  <div class="marquee">
    <div class="marquee-track">
      <div class="marquee-group">
        <div class="logo-slot"><img src="images/mini.svg" alt="MINI" width="53" height="24" loading="lazy"></div>
        <div class="logo-slot"><img src="images/kia.svg" alt="Kia" width="52" height="12" loading="lazy"></div>
        <div class="logo-slot"><img src="images/google.svg" alt="Google" width="61" height="20" loading="lazy"></div>
        <div class="logo-slot"><img src="images/ford.svg" alt="Ford" width="56" height="20" loading="lazy"></div>
        <div class="logo-slot"><img src="images/renault.png" alt="Renault" width="131" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/toyota.png" alt="Toyota" width="153" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/honda.png" alt="Honda" width="174" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/nissan.png" alt="Nissan" width="132" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/astonmartin.png" alt="Aston Martin" width="300" height="68" loading="lazy"></div>
      </div>
      <div class="marquee-group" aria-hidden="true">
        <div class="logo-slot"><img src="images/mini.svg" alt="" width="53" height="24" loading="lazy"></div>
        <div class="logo-slot"><img src="images/kia.svg" alt="" width="52" height="12" loading="lazy"></div>
        <div class="logo-slot"><img src="images/google.svg" alt="" width="61" height="20" loading="lazy"></div>
        <div class="logo-slot"><img src="images/ford.svg" alt="" width="56" height="20" loading="lazy"></div>
        <div class="logo-slot"><img src="images/renault.png" alt="" width="131" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/toyota.png" alt="" width="153" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/honda.png" alt="" width="174" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/nissan.png" alt="" width="132" height="110" loading="lazy"></div>
        <div class="logo-slot"><img src="images/astonmartin.png" alt="" width="300" height="68" loading="lazy"></div>
      </div>
    </div>
  </div>
</div>

  <div class="wrap">
   
        <h2 class="pillars-lead">Brands set strategy globally, regionally and nationally. Demand is won or lost at every dealer.</h2>
   
    <div class="pillars">

          <div class="pillar">
            <img class="pillar-icon" src="images/icon-pillar-reach.svg" alt="" aria-hidden="true" width="112" height="112" loading="lazy">
            <p><strong>One brief in.</strong> Your team sets the offer, creative and rules once, for the whole network.</p>
          </div>
          <div class="pillar">
            <img class="pillar-icon" src="images/icon-pillar-efficiency.svg" alt="" aria-hidden="true" width="112" height="112" loading="lazy">
            <p><strong>Every dealer goes live.</strong> Each campaign is localised for each dealer, on brand, and in market in days.</p>
          </div>
          <div class="pillar">
            <img class="pillar-icon" src="images/icon-pillar-scale.svg" alt="" aria-hidden="true" width="112" height="112" loading="lazy">
            <p><strong>Leads by dealer.</strong> Every lead is reported by dealer, so you see where demand lands.</p>
          </div>
          <div class="pillar">
            <img class="pillar-icon" src="images/icon-pillar-analytics.svg" alt="" aria-hidden="true" width="112" height="112" loading="lazy">
            <p><strong>The whole chain.</strong> Channel, delivery, dealer and offer, in one view no single dealer, agency or ad platform has.</p>
          </div>
        </div>
    </div>
  </div>
