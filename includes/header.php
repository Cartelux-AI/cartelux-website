<?php
// Language switcher. Pages without a translation link to the /fr and /de home pages.
$cx_lang = getenv('CX_LANG') ?: '';
$cx_path = $seo_base_path ?? '/';
$cx_has_translation = in_array($cx_path, ['/', '/solutions', '/request-demo'], true);
$cx_tail = $cx_has_translation ? rtrim($cx_path, '/') : '';
$cx_links = ['en' => $cx_has_translation ? $cx_path : '/', 'fr' => '/fr' . $cx_tail, 'de' => '/de' . $cx_tail];
$cx_names = ['en' => 'English', 'fr' => 'Français', 'de' => 'Deutsch'];
?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="site-header">
  <div class="wrap">
    <a class="logo" href="/" aria-label="Cartelux home">
      <img src="<?php echo $asset_base ?? ''; ?>images/Logo.svg" alt="Cartelux" width="135" height="12">
    </a>

    <nav class="main-nav" id="main-nav" aria-label="Primary">
      <ul>
        <li><a href="/solutions">Solutions</a></li>
<?php if ($cx_lang === ''): // these pages are in English only; translated pages link to them from the footer ?>
        <li><a href="/about">About</a></li>
        <li><a href="/investors">Investors</a></li>
        <li><a href="/careers">Careers</a></li>
        <li><a href="/press">Newsroom</a></li>
<?php endif; ?>
        <li><a href="/request-demo">Book a Demo</a></li>
      </ul>
      <a class="nav-login" href="https://app.cartelux.com/account/auth/login">Login <span aria-hidden="true">&rarr;</span></a>
      <div class="lang-switch" translate="no" role="group" aria-label="Language">
<?php foreach ($cx_links as $code => $href): ?>
        <a href="<?php echo $href; ?>" hreflang="<?php echo $code; ?>" lang="<?php echo $code; ?>" title="<?php echo $cx_names[$code]; ?>"<?php echo $code === ($cx_lang ?: 'en') ? ' aria-current="true"' : ''; ?>><?php echo strtoupper($code); ?></a>
<?php endforeach; ?>
      </div>
    </nav>

    <button class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Toggle menu">
      <span></span>
    </button>
  </div>
</header>
