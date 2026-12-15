<?php require_once __DIR__ . '/includes/utils/assets.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  $seo = [
    'title' => 'Cartelux Australia | Dealer Network Marketing for Automotive Brands',
    'description' => 'Cartelux is an Australian adtech platform that helps automotive OEMs, distributors and dealer groups launch and measure hyper-local, brand-compliant campaigns across every dealership in their network.',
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
      'title'   => 'Dealer network marketing, built in Australia',
      'lede'    => 'Cartelux helps Australian OEMs, distributors and dealer groups create and measure hyper-local, brand-compliant digital campaigns for every dealership in their network, in less than 60 seconds.',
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
