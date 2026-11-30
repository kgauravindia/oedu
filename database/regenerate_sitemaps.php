<?php
define('SITEMAP_INTERNAL_CALL', true);
require_once dirname(__DIR__) . '/sitemap.php';

$siteUrl = 'https://oedu.in';
$rootDir = dirname(__DIR__);

// 1. Generate sitemap-books.xml
$booksXml = generateSitemapXmlContent('books', $siteUrl, $pdo);
file_put_contents($rootDir . '/sitemap-books.xml', $booksXml);
echo "Generated sitemap-books.xml (" . strlen($booksXml) . " bytes)\n";

// 2. Generate sitemap.xml (index)
$indexXml = generateSitemapXmlContent('index', $siteUrl, $pdo);
file_put_contents($rootDir . '/sitemap.xml', $indexXml);
echo "Generated sitemap.xml (" . strlen($indexXml) . " bytes)\n";

// 3. Generate sitemap-main.xml
$mainXml = generateSitemapXmlContent('main', $siteUrl, $pdo);
file_put_contents($rootDir . '/sitemap-main.xml', $mainXml);
echo "Generated sitemap-main.xml (" . strlen($mainXml) . " bytes)\n";
