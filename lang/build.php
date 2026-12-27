<?php
/**
 * Builds the translated pages from the English templates.
 *
 *   index.php        -> dist/fr.html, dist/de.html, ...
 *   solutions.php    -> dist/fr/solutions.html, ...
 *   request-demo.php -> dist/fr/request-demo.html, ...
 *
 * Languages are listed in lang/languages.php. Copy lives in lang/<code>.php,
 * keyed by the English text. If a template gains or changes a line that has no translation, the build stops and
 * lists it, so an English line can't slip onto a translated page.
 * Customer quotes are translated and carry a "Translated from English" note.
 */

const PAGES = ['index' => '/', 'solutions' => '/solutions', 'request-demo' => '/request-demo'];
const SKIP_TEXT = ['Cartelux', '→', 'Cartelux Australia Pty Ltd', '2/77 Mooloolaba Esplanade,', 'Mooloolaba QLD 4557, Australia', 'SI'];
const TEXT_ATTRS = ['alt', 'aria-label', 'placeholder', 'title', 'content'];

const THAI_WORDS = ['ดีลเลอร์', 'ดีมานด์', 'แคมเปญ', 'แพลตฟอร์ม', 'แบรนด์', 'เอเจนซี', 'เครือข่าย', 'บรีฟ', 'ดิสเพลย์', 'โชว์รูม', 'ออนไลน์', 'ดิจิทัล'];

function norm(string $s): string {
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function translate(string $raw, array $dict, array $done, array &$missing): string {
    global $skipText;
    $key = norm($raw);
    if ($key === '' || !preg_match('/\p{L}/u', $key) && !isset($dict[$key]) || in_array($key, $skipText, true)) return $raw;
    $out = $dict[$key] ?? null;
    if ($out === null && preg_match('/^Testimonial (\d+) of 7$/', $key, $m)) $out = sprintf($dict['Testimonial %d of 7'], $m[1]);
    if ($out === null && preg_match('/^© (\d{4}) (.+)$/u', $key, $m) && isset($dict[$m[2]])) $out = "© $m[1] " . $dict[$m[2]];
    if ($out === null) {
        if (!isset($done[$key])) $missing[$key] = true;
        return $raw;
    }
    preg_match('/^\s*/u', $raw, $lead);
    preg_match('/\s*$/u', $raw, $trail);
    return $lead[0] . htmlspecialchars($out, ENT_QUOTES, 'UTF-8') . $trail[0];
}

$languages = require __DIR__ . '/languages.php';
$skipText = array_merge(SKIP_TEXT, array_column($languages, 'name'));
$failed = false;
foreach (array_diff(array_keys($languages), ['en']) as $lang) {
    $dict = require __DIR__ . "/$lang.php";
    $js = $dict['js'];
    unset($dict['js']);
    $done = array_flip(array_map('norm', $dict));

    foreach (PAGES as $page => $path) {
        $html = shell_exec('CX_LANG=' . $lang . ' ' . escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . "/../$page.php"));
        $missing = [];
        $skip = null;     // closing tag that ends an untranslated block
        $out = '';

        foreach (preg_split('/(<!--.*?-->|<[^>]+>)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE) as $i => $part) {
            if ($i % 2 === 0) {                                   // text
                $text = $skip ? $part : translate($part, $dict, $done, $missing);
                // Browsers split Thai loanwords mid-word at line ends, so keep them whole.
                if ($lang === 'th' && !$skip && !preg_match('/<(title|option)\b[^>]*>$/', $out)) {
                    $text = preg_replace('/(' . implode('|', THAI_WORDS) . ')/u', '<span class="nb">$1</span>', $text, -1, $n);
                    if ($n) $text = "<span>$text</span>";       // one item inside flex layouts
                }
                $out .= $text;
                continue;
            }
            if ($skip) {
                if (str_starts_with($part, $skip)) $skip = null;
                $out .= $part;
                continue;
            }
            if (preg_match('/^<(script|style|cite)\b/', $part, $m)) {
                $skip = "</$m[1]>";
            } elseif (preg_match('/^<div class="(name|role)">/', $part)) {
                $skip = '</div>';
            }
            if (str_starts_with($part, '<html')) $part = "<html lang=\"$lang\">";
            // Submitted value stays in English for the team, whatever the label says.
            if ($part === '<option>') $part = '<option data-label>';

            foreach (TEXT_ATTRS as $attr) {
                $part = preg_replace_callback('/(?<=\s)' . $attr . '="([^"]*)"/', function ($m) use ($attr, $part, $dict, $done, &$missing) {
                    if ($attr === 'content' && !preg_match('/(description|title|image:alt)"/', $part)) return $m[0];
                    // Names in photo captions and brand logos are not translated.
                    if ($attr === 'alt' && preg_match('/quote-logo-|\.(svg|png)"[^>]*alt="(MINI|Kia|Google|Ford|Renault|Toyota|Honda|Nissan|Aston Martin)"/', $part)) return $m[0];
                    return $attr . '="' . translate($m[1], $dict, $done, $missing) . '"';
                }, $part);
            }
            // Site-root asset paths, because these pages sit in a sub-folder.
            $part = preg_replace('#\b(src|href|poster)="(images|css|js|fonts)/#', '$1="/$2/', $part);
            // Internal links stay in the same language where a translation exists.
            if (!str_contains($part, 'hreflang=')) {
                $part = preg_replace_callback('#^(<a\b[^>]*?)href="(/[a-z-]*)"#', function ($m) use ($lang) {
                    if ($m[2] === '/') return $m[1] . 'href="/' . $lang . '"';
                    return in_array($m[2], PAGES, true)
                        ? $m[1] . 'href="/' . $lang . $m[2] . '"'
                        : $m[1] . 'hreflang="en" href="' . $m[2] . '"';
                }, $part);
            }
            $out .= $part;
        }
        // Say that customer quotes are translated: under each quote, above the name.
        $note = '<p class="quote-note">' . htmlspecialchars($dict['Translated from English']) . '</p>';
        $out = preg_replace('#</blockquote>(?=\s*<figcaption)|(?=<cite>)#', '$0' . $note, $out);

        // <option data-label>1 à 9</option> -> <option value="1 to 9">1 à 9</option>
        $en = array_flip($dict);
        $out = preg_replace_callback('#<option data-label>([^<]*)</option>#', fn ($m) =>
            '<option value="' . htmlspecialchars($en[norm($m[1])]) . '">' . $m[1] . '</option>', $out);
        $i18n = '<script>window.CX_I18N=' . json_encode($js, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . ';</script>';
        $out = preg_replace('#</head>#', "  $i18n\n</head>", $out, 1);

        if ($missing) {
            $failed = true;
            fwrite(STDERR, "\n[$lang] $page.php has text with no translation in lang/$lang.php:\n  - " . implode("\n  - ", array_keys($missing)) . "\n");
        }
        $target = __DIR__ . '/../dist/' . ($path === '/' ? "$lang.html" : "$lang$path.html");
        @mkdir(dirname($target), 0777, true);
        file_put_contents($target, $out);
    }
}

// Translated pages in the sitemap (build.sh copies the English sitemap first).
$urls = '';
foreach (array_diff(array_keys($languages), ['en']) as $lang) {
    foreach (PAGES as $path) {
        $urls .= "  <url>\n    <loc>https://cartelux.ai/$lang" . rtrim($path, '/') . "</loc>\n    <changefreq>monthly</changefreq>\n    <priority>0.7</priority>\n  </url>\n";
    }
}
$sitemap = __DIR__ . '/../dist/sitemap.xml';
file_put_contents($sitemap, str_replace('</urlset>', $urls . '</urlset>', file_get_contents($sitemap)));

exit($failed ? 1 : 0);
