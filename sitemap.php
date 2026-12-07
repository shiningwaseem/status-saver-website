<?php

declare(strict_types=1);

header('Content-Type: application/xml; charset=UTF-8');

$baseUrl = 'https://statussaver.site';

// Only include canonical, publicly accessible pages.
$pages = [
    ['url' => '/', 'file' => 'index.php'],
    ['url' => '/about', 'file' => 'about.php'],
    ['url' => '/how-it-works', 'file' => 'how-it-works.php'],
    ['url' => '/resources', 'file' => 'resources.php'],
    ['url' => '/android-status-folder-guide', 'file' => 'android-status-folder-guide.php'],
    ['url' => '/android-storage-access-framework-guide', 'file' => 'android-storage-access-framework-guide.php'],
    ['url' => '/faqs', 'file' => 'faqs.php'],
    ['url' => '/privacy-policy', 'file' => 'privacy-policy.php'],
    ['url' => '/terms-and-conditions', 'file' => 'terms.php'],
    ['url' => '/contact', 'file' => 'contact.php'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as $page) {
    $filePath = __DIR__ . DIRECTORY_SEPARATOR . $page['file'];

    // Don't advertise URLs whose backing pages are missing.
    if (!is_file($filePath) || !is_readable($filePath)) {
        continue;
    }

    $url = htmlspecialchars($baseUrl . $page['url'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
    echo "  <url>\n";
    echo "    <loc>{$url}</loc>\n";

    $modifiedAt = filemtime($filePath);
    if ($modifiedAt !== false) {
        echo '    <lastmod>' . gmdate('Y-m-d', $modifiedAt) . "</lastmod>\n";
    }

    echo "  </url>\n";
}

echo "</urlset>\n";
