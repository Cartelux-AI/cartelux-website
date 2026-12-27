<?php
/**
 * Shared SEO <head> tags: title, description, canonical, Open Graph,
 * Twitter card and structured data (JSON-LD).
 *
 * Set $seo before including this file:
 *   $seo = [
 *     'title'       => 'Page title',            // full <title>
 *     'description' => 'Meta description',
 *     'path'        => '/about',                // canonical path ('/' for home)
 *     'noindex'     => false,                   // optional (e.g. 404 page)
 *     'type'        => 'website',               // optional og:type
 *   ];
 */

$site_url  = 'https://cartelux.ai';
$seo       = $seo ?? [];
$seo_title = $seo['title'] ?? 'Cartelux';
$seo_desc  = $seo['description'] ?? '';
$seo_path  = $seo['path'] ?? '/';
// Language build (see lang/build.php): '' for English, otherwise a code from lang/languages.php.
$cx_lang   = getenv('CX_LANG') ?: '';
if ($cx_lang !== '') {
    $cx_dict   = require __DIR__ . '/../lang/' . $cx_lang . '.php';
    $seo_title = $cx_dict[$seo_title] ?? $seo_title;
    $seo_desc  = $cx_dict[$seo_desc] ?? $seo_desc;
}
$seo_base_path = $seo_path;
$seo_path  = $cx_lang === '' ? $seo_path : '/' . $cx_lang . rtrim($seo_path, '/');
$seo_url   = $site_url . $seo_path;
$seo_image = $site_url . '/images/og-image.png';
$seo_type  = $seo['type'] ?? 'website';
$cx_languages = require __DIR__ . '/../lang/languages.php';
$seo_locale = $cx_lang !== '' ? $cx_languages[$cx_lang]['locale'] : ($seo['locale'] ?? 'en_AU');

// Versions of the same page. Each lists all the others so Google shows the
// right one per language (x-default = everyone else).
$hreflang_pages = [];
if (in_array($seo_base_path, ['/', '/au', '/solutions', '/request-demo'], true)) {
    $hl_base = $seo_base_path === '/au' ? '/' : $seo_base_path;
    $hreflang_pages = ['x-default' => $hl_base];
    foreach (array_keys($cx_languages) as $code) {
        $hreflang_pages[$code] = $code === 'en' ? $hl_base : '/' . $code . rtrim($hl_base, '/');
    }
    if ($hl_base === '/') $hreflang_pages['en-AU'] = '/au';
    if (count($hreflang_pages) < 3) $hreflang_pages = [];   // one version only
}

$e = fn ($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
  <title><?php echo $e($seo_title); ?></title>
  <meta name="description" content="<?php echo $e($seo_desc); ?>">
<?php if (!empty($seo['noindex'])): ?>
  <meta name="robots" content="noindex, follow">
<?php else: ?>
  <link rel="canonical" href="<?php echo $e($seo_url); ?>">
<?php foreach ($hreflang_pages as $hl_lang => $hl_path): ?>
  <link rel="alternate" hreflang="<?php echo $hl_lang; ?>" href="<?php echo $e($site_url . $hl_path); ?>">
<?php endforeach; ?>
<?php endif; ?>

  <meta property="og:site_name" content="Cartelux">
  <meta property="og:type" content="<?php echo $e($seo_type); ?>">
  <meta property="og:title" content="<?php echo $e($seo_title); ?>">
  <meta property="og:description" content="<?php echo $e($seo_desc); ?>">
  <meta property="og:url" content="<?php echo $e($seo_url); ?>">
  <meta property="og:image" content="<?php echo $e($seo_image); ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Cartelux, the AI demand engine for automotive networks">
  <meta property="og:locale" content="<?php echo $e($seo_locale); ?>">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@Cartelux">
  <meta name="twitter:title" content="<?php echo $e($seo_title); ?>">
  <meta name="twitter:description" content="<?php echo $e($seo_desc); ?>">
  <meta name="twitter:image" content="<?php echo $e($seo_image); ?>">

  <link rel="icon" href="/images/cartelux-logo.png" type="image/png">
  <link rel="apple-touch-icon" href="/images/cartelux-logo.png">
<?php
$org = [
    '@type'       => 'Organization',
    '@id'         => $site_url . '/#organization',
    'name'        => 'Cartelux',
    'legalName'   => 'Cartelux Australia Pty Ltd',
    'url'         => $site_url . '/',
    'logo'        => $site_url . '/images/cartelux-logo.png',
    'description' => 'Cartelux is the AI demand engine for automotive networks. OEMs, national distributors and large dealer groups use Cartelux to run every dealer\'s local demand on one neutral platform, across digital channels including Google and Meta, with leads reported by dealer. Cartelux launched in 2020 and is the HyperLocal Area Marketing Platform (HLAMP).',
    'foundingDate' => '2020',
    'founder'     => ['@type' => 'Person', 'name' => 'Joshua Williams'],
    'identifier'  => [
        ['@type' => 'PropertyValue', 'propertyID' => 'ABN', 'value' => '88 624 773 422'],
        ['@type' => 'PropertyValue', 'propertyID' => 'ACN', 'value' => '624 773 422'],
    ],
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => '2/77 Mooloolaba Esplanade',
        'addressLocality' => 'Mooloolaba',
        'addressRegion'   => 'QLD',
        'postalCode'      => '4557',
        'addressCountry'  => 'AU',
    ],
    'sameAs' => [
        'https://www.linkedin.com/company/cartelux',
        'https://twitter.com/Cartelux',
        'https://www.youtube.com/user/cartelux',
    ],
];

$graph = [$org, [
    '@type'      => 'WebSite',
    '@id'        => $site_url . '/#website',
    'url'        => $site_url . '/',
    'name'       => 'Cartelux',
    'publisher'  => ['@id' => $site_url . '/#organization'],
    'inLanguage' => array_keys($cx_languages),
]];

if ($seo_base_path === '/') {
    $graph[] = [
        '@type'               => 'SoftwareApplication',
        'name'                => 'Cartelux',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem'     => 'Web',
        'description'         => $seo_desc,
        'url'                 => $site_url . '/',
        'publisher'           => ['@id' => $site_url . '/#organization'],
    ];
}

if (empty($seo['noindex'])) {
    $graph[] = [
        '@type'     => 'WebPage',
        '@id'       => $seo_url . '#webpage',
        'url'       => $seo_url,
        'name'      => $seo_title,
        'description' => $seo_desc,
        'inLanguage' => $cx_lang ?: 'en',
        'isPartOf'  => ['@id' => $site_url . '/#website'],
        'about'     => ['@id' => $site_url . '/#organization'],
    ];
}

$jsonld = ['@context' => 'https://schema.org', '@graph' => $graph];
?>
  <script type="application/ld+json"><?php echo json_encode($jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
