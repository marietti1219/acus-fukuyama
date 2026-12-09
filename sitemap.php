<?php
header('Content-Type: application/xml; charset=utf-8');

require __DIR__ . '/includes/microcms.php';

$articles = microcms_fetch_articles('id,publishedAt', 100)['contents'];

function sitemap_lastmod(string $file): string
{
    $mtime = @filemtime(__DIR__ . '/' . $file);
    return date('Y-m-d', $mtime ?: time());
}

$static_pages = [
    ['loc' => 'https://acus-fukuyama.com/', 'file' => 'index.php', 'changefreq' => 'monthly', 'priority' => '1.0'],
    ['loc' => 'https://acus-fukuyama.com/menu.php', 'file' => 'menu.php', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['loc' => 'https://acus-fukuyama.com/staff.php', 'file' => 'staff.php', 'changefreq' => 'yearly', 'priority' => '0.7'],
    ['loc' => 'https://acus-fukuyama.com/access.php', 'file' => 'access.php', 'changefreq' => 'yearly', 'priority' => '0.8'],
    ['loc' => 'https://acus-fukuyama.com/faq.php', 'file' => 'faq.php', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://acus-fukuyama.com/column/', 'file' => 'column/index.php', 'changefreq' => 'weekly', 'priority' => '0.8'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($static_pages as $page) {
  $lastmod = sitemap_lastmod($page['file']);
  echo "  <url>\n";
  echo "    <loc>{$page['loc']}</loc>\n";
  echo "    <lastmod>{$lastmod}</lastmod>\n";
  echo "    <changefreq>{$page['changefreq']}</changefreq>\n";
  echo "    <priority>{$page['priority']}</priority>\n";
  echo "  </url>\n\n";
}

foreach ($articles as $article) {
  $id = htmlspecialchars($article['id'] ?? '', ENT_QUOTES, 'UTF-8');
  $lastmod = htmlspecialchars(substr($article['publishedAt'] ?? '', 0, 10), ENT_QUOTES, 'UTF-8');
  echo "  <url>\n";
  echo "    <loc>https://acus-fukuyama.com/column/{$id}/</loc>\n";
  echo "    <lastmod>{$lastmod}</lastmod>\n";
  echo "    <changefreq>yearly</changefreq>\n";
  echo "    <priority>0.7</priority>\n";
  echo "  </url>\n\n";
}

echo '</urlset>';
?>
