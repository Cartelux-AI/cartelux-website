<?php
// Language menu. Pages without a translation link to that language's home page.
$cx_lang = getenv('CX_LANG') ?: '';
$cx_current = $cx_lang ?: 'en';
$cx_path = $seo_base_path ?? '/';
$cx_has_translation = in_array($cx_path, ['/', '/solutions', '/request-demo'], true);
$cx_languages = require __DIR__ . '/../lang/languages.php';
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
<?php if (count($cx_languages) > 1): ?>
      <details class="lang-switch" translate="no">
        <summary aria-label="Language"><?php echo $cx_languages[$cx_current]['name']; ?></summary>
        <ul>
<?php foreach ($cx_languages as $code => $language):
        $cx_href = $code === 'en'
            ? ($cx_has_translation ? $cx_path : '/')
            : '/' . $code . ($cx_has_translation ? rtrim($cx_path, '/') : ''); ?>
          <li><a href="<?php echo $cx_href; ?>" hreflang="<?php echo $code; ?>" lang="<?php echo $code; ?>"<?php echo $code === $cx_current ? ' aria-current="true"' : ''; ?>><?php echo $language['name']; ?></a></li>
<?php endforeach; ?>
        </ul>
      </details>
<?php endif; ?>
    </nav>

    <button class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Toggle menu">
      <span></span>
    </button>
  </div>
</header>
