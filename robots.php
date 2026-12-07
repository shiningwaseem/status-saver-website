<?php

header(
    'Content-Type: text/plain; charset=UTF-8'
);

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /includes/\n";
echo "\n";
echo "Sitemap: https://statussaver.site/sitemap.xml\n";