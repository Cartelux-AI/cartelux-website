<?php require_once __DIR__ . '/includes/utils/assets.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  $seo = [
    'title' => 'Careers | Cartelux',
    'description' => 'Work at Cartelux, the AI demand engine for automotive networks. We don\'t have open roles right now; send us your CV for future roles.',
    'path' => '/careers',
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
    <?php include __DIR__ . '/includes/careers-hero.php'; ?>
    <?php include __DIR__ . '/includes/careers-values.php'; ?>
    <?php include __DIR__ . '/includes/careers-positions.php'; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?php echo asset_url('js/main.js'); ?>"></script>
</body>
</html>
