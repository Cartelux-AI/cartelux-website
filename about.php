<?php require_once __DIR__ . '/includes/utils/assets.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  $seo = [
    'title' => 'About Cartelux | The AI demand engine for automotive networks',
    'description' => 'Cartelux launched in 2020 to solve one problem for automotive networks: demand at every dealer. It now runs local demand in 14 countries. Meet the team.',
    'path' => '/about',
  ];
  include __DIR__ . '/includes/seo-head.php';
  ?>

  <link rel="preload" as="font" type="font/woff2" href="/fonts/web/plus-jakarta-sans-latin-var.woff2" crossorigin>
  <link rel="preload" as="font" type="font/woff2" href="/fonts/web/sora-latin-var.woff2" crossorigin>

  <link rel="stylesheet" href="<?php echo asset_url('css/site.css'); ?>">
</head>
<body>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main">
    <?php include __DIR__ . '/includes/about-hero.php'; ?>
    <?php include __DIR__ . '/includes/about-story.php'; ?>
    <?php include __DIR__ . '/includes/about-quote.php'; ?>
    <?php include __DIR__ . '/includes/about-beliefs.php'; ?>
    <?php include __DIR__ . '/includes/about-team.php'; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</body>
</html>
