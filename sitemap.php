<?php
/**
 * EVO Soluções Protéticas — sitemap.xml dinâmico (página inicial, blog, posts publicados e privacidade).
 * Rota via .htaccess: /sitemap.xml
 */
declare(strict_types=1);

require __DIR__ . '/_inc/site.php';

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

$urls = [
    ['loc' => evo_abs_url(''),            'changefreq' => 'weekly',  'priority' => '1.0', 'lastmod' => null],
    ['loc' => evo_abs_url('blog'),        'changefreq' => 'weekly',  'priority' => '0.8', 'lastmod' => null],
    ['loc' => evo_abs_url('privacidade'), 'changefreq' => 'yearly',  'priority' => '0.3', 'lastmod' => '2026-12-24'],
];

foreach (evo_posts() as $p) {
    $urls[] = [
        'loc'        => evo_abs_url('blog/' . rawurlencode($p['slug'])),
        'changefreq' => 'monthly',
        'priority'   => '0.7',
        'lastmod'    => $p['iso'] ?: null,
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . evo_h($u['loc']) . "</loc>\n";
    if (!empty($u['lastmod'])) {
        echo '    <lastmod>' . evo_h($u['lastmod']) . "</lastmod>\n";
    }
    echo '    <changefreq>' . evo_h($u['changefreq']) . "</changefreq>\n";
    echo '    <priority>' . evo_h($u['priority']) . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
