<?php
// Languages of the site. To add one: add a line here and a copy file, lang/<code>.php.
// 'live' => false keeps a language off cartelux.ai (menu, pages, hreflang, sitemap)
// until a native speaker has approved it. Preview builds (CX_PREVIEW=1) show them all.
$languages = [
  'en' => ['name' => 'English',  'locale' => 'en_AU', 'live' => true],
  'fr' => ['name' => 'Français', 'locale' => 'fr_CH', 'live' => false],
  'de' => ['name' => 'Deutsch',  'locale' => 'de_CH', 'live' => false],
  'it' => ['name' => 'Italiano', 'locale' => 'it_CH', 'live' => false],
  'es' => ['name' => 'Español',  'locale' => 'es_ES', 'live' => false],
  'th' => ['name' => 'ไทย',      'locale' => 'th_TH', 'live' => false],
  'ja' => ['name' => '日本語',    'locale' => 'ja_JP', 'live' => false],
];
return getenv('CX_PREVIEW') === '1' ? $languages : array_filter($languages, fn ($l) => $l['live']);
