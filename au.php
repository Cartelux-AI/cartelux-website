<?php require_once __DIR__ . '/includes/utils/assets.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  $seo = [
    'title' => 'Cartelux Australia | The AI demand engine for automotive networks',
    'description' => 'Australian OEMs, national distributors and large dealer groups use Cartelux to run every dealer\'s local demand on one neutral platform, live in days, with leads reported by dealer.',
    'path' => '/au',
    'locale' => 'en_AU',
  ];
  include __DIR__ . '/includes/seo-head.php';
  ?>

  <link rel="preload" as="font" type="font/woff2" href="/fonts/web/plus-jakarta-sans-latin-var.woff2" crossorigin>
  <link rel="preload" as="font" type="font/woff2" href="/fonts/web/sora-latin-var.woff2" crossorigin>

  <link rel="stylesheet" href="<?php echo asset_url('css/site.css'); ?>">
  <link rel="preload" as="image" href="/images/hero-poster.webp" type="image/webp" fetchpriority="high">
</head>
<body>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main">
    <?php
    $hero = [
      'eyebrow' => 'CARTELUX AUSTRALIA',
      'title'   => 'Demand for every dealer.',
      'lede'    => 'Australian OEMs, national distributors and large dealer groups use Cartelux to run every dealer&rsquo;s local demand on one neutral platform. One brief in. Dealer-ready campaigns out across digital channels, including Google and Meta, live in days, with leads reported by dealer.',
    ];
    include __DIR__ . '/includes/hero.php';
    ?>
    <?php include __DIR__ . '/includes/stats.php'; ?>
    <?php include __DIR__ . '/includes/features.php'; ?>
    <?php include __DIR__ . '/includes/testimonials.php'; ?>
    <?php include __DIR__ . '/includes/cta.php'; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</body>
</html>
