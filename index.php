<?php require_once __DIR__ . '/includes/utils/assets.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  $seo = [
    'title' => 'Cartelux | The AI demand engine for automotive networks',
    'description' => 'Cartelux runs every dealer\'s local demand on one platform. Dealer-ready campaigns on Google, Meta and other digital channels, live in days, with leads reported by dealer.',
    'path' => '/',
  ];
  include __DIR__ . '/includes/seo-head.php';
  ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet"></noscript>

  <link rel="stylesheet" href="<?php echo asset_url('css/site.css'); ?>">
  <link rel="preload" as="video" href="images/cartelux_main_sm.mp4" type="video/mp4">
</head>
<body>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main">
    <?php include __DIR__ . '/includes/hero.php'; ?>
    <?php include __DIR__ . '/includes/stats.php'; ?>
    <?php include __DIR__ . '/includes/features.php'; ?>
    <?php include __DIR__ . '/includes/testimonials.php'; ?>
    <?php include __DIR__ . '/includes/cta.php'; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</body>
</html>
