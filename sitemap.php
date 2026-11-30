<?php
// sitemap.php — Dynamic & Static Google XML Sitemap Generator for Online Education
require_once __DIR__ . '/includes/db.php';

function getSitemapSiteUrl(): string {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    $scheme = $isHttps ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'oedu.in';

    if ($host === 'localhost' || str_contains($host, '.test')) {
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $siteUrl = $scheme . $host . ($scriptDir ? $scriptDir : '');
    } else {
        $siteUrl = 'https://oedu.in';
    }
    return rtrim($siteUrl, '/');
}

/**
 * Generate XML Sitemap string for a given section
 */
function generateSitemapXmlContent(string $section, string $siteUrl, PDO $pdo): string {
    $today = date('Y-m-d');

    if (!$section || $section === 'index') {
        $subSitemaps = [
            'main' => 'sitemap-main.xml',
            'universities' => 'sitemap-universities.xml',
            'colleges-1' => 'sitemap-colleges-1.xml',
            'colleges-2' => 'sitemap-colleges-2.xml',
            'colleges-3' => 'sitemap-colleges-3.xml',
            'institutes' => 'sitemap-institutes.xml',
            'schools' => 'sitemap-schools.xml',
            'law-colleges' => 'sitemap-law-colleges.xml',
            'books' => 'sitemap-books.xml'
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($subSitemaps as $key => $file) {
            $xml .= "    <sitemap>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/{$file}") . "</loc>\n";
            $xml .= "        <lastmod>{$today}</lastmod>\n";
            $xml .= "    </sitemap>\n";
        }
        $xml .= '</sitemapindex>';
        return $xml;
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    if ($section === 'main') {
        $mainPages = [
            ['loc' => '', 'priority' => '1.0', 'freq' => 'daily'],
            ['loc' => '/institution.php', 'priority' => '0.9', 'freq' => 'daily'],
            ['loc' => '/college.php', 'priority' => '0.9', 'freq' => 'daily'],
            ['loc' => '/law-college.php', 'priority' => '0.9', 'freq' => 'daily'],
            ['loc' => '/institute.php', 'priority' => '0.9', 'freq' => 'daily'],
            ['loc' => '/school/', 'priority' => '0.9', 'freq' => 'daily'],
            ['loc' => '/search.php', 'priority' => '0.8', 'freq' => 'weekly'],
            ['loc' => '/syllabus.php', 'priority' => '0.8', 'freq' => 'weekly'],
            ['loc' => '/ncert.php', 'priority' => '0.95', 'freq' => 'daily'],
            ['loc' => '/exam.php', 'priority' => '0.8', 'freq' => 'weekly'],
            ['loc' => '/scholarship.php', 'priority' => '0.8', 'freq' => 'weekly'],
            ['loc' => '/government.php', 'priority' => '0.7', 'freq' => 'monthly'],
            ['loc' => '/global.php', 'priority' => '0.7', 'freq' => 'monthly'],
            ['loc' => '/learn.php', 'priority' => '0.7', 'freq' => 'weekly'],
            ['loc' => '/tutor.php', 'priority' => '0.7', 'freq' => 'weekly'],
            ['loc' => '/register.php', 'priority' => '0.6', 'freq' => 'monthly'],
            ['loc' => '/login.php', 'priority' => '0.6', 'freq' => 'monthly'],
            ['loc' => '/contact.php', 'priority' => '0.8', 'freq' => 'monthly'],
            ['loc' => '/about.php', 'priority' => '0.8', 'freq' => 'monthly'],
            ['loc' => '/mission.php', 'priority' => '0.7', 'freq' => 'monthly'],
            ['loc' => '/vision.php', 'priority' => '0.7', 'freq' => 'monthly'],
            ['loc' => '/terms.php', 'priority' => '0.5', 'freq' => 'monthly'],
            ['loc' => '/disclaimer.php', 'priority' => '0.5', 'freq' => 'monthly'],
            ['loc' => '/privacy.php', 'priority' => '0.5', 'freq' => 'monthly'],
        ];

        foreach ($mainPages as $p) {
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars($siteUrl . $p['loc']) . "</loc>\n";
            $xml .= "        <lastmod>{$today}</lastmod>\n";
            $xml .= "        <changefreq>{$p['freq']}</changefreq>\n";
            $xml .= "        <priority>{$p['priority']}</priority>\n";
            $xml .= "    </url>\n";
        }

        // Add Individual NCERT & Learning Resources
        try {
            $stmtRes = $pdo->query("SELECT slug, updated_at FROM learning_resource WHERE slug IS NOT NULL AND slug != '' ORDER BY id DESC");
            while ($r = $stmtRes->fetch()) {
                $lastmod = !empty($r['updated_at']) ? substr($r['updated_at'], 0, 10) : $today;
                $xml .= "    <url>\n";
                $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/resource-detail.php?slug=" . urlencode($r['slug'])) . "</loc>\n";
                $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "        <changefreq>weekly</changefreq>\n";
                $xml .= "        <priority>0.85</priority>\n";
                $xml .= "    </url>\n";
            }
        } catch (Throwable $e) {}
    } elseif ($section === 'universities') {
        $stmt = $pdo->query("SELECT slug, updated_at FROM university WHERE slug IS NOT NULL AND slug != '' ORDER BY id ASC");
        while ($row = $stmt->fetch()) {
            $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/university/" . urlencode($row['slug'])) . "</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>weekly</changefreq>\n";
            $xml .= "        <priority>0.9</priority>\n";
            $xml .= "    </url>\n";
        }
    } elseif ($section === 'colleges-1') {
        // 1 to 25,000
        $stmt = $pdo->query("SELECT slug, updated_at FROM college WHERE slug IS NOT NULL AND slug != '' ORDER BY id ASC LIMIT 25000 OFFSET 0");
        while ($row = $stmt->fetch()) {
            $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/college/" . urlencode($row['slug'])) . "</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>monthly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }
    } elseif ($section === 'colleges-2') {
        // 25,001 to 50,000
        $stmt = $pdo->query("SELECT slug, updated_at FROM college WHERE slug IS NOT NULL AND slug != '' ORDER BY id ASC LIMIT 25000 OFFSET 25000");
        while ($row = $stmt->fetch()) {
            $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/college/" . urlencode($row['slug'])) . "</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>monthly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }
    } elseif ($section === 'colleges-3') {
        // 50,001 onwards
        $stmt = $pdo->query("SELECT slug, updated_at FROM college WHERE slug IS NOT NULL AND slug != '' ORDER BY id ASC LIMIT 25000 OFFSET 50000");
        while ($row = $stmt->fetch()) {
            $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/college/" . urlencode($row['slug'])) . "</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>monthly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }
    } elseif ($section === 'institutes') {
        $stmt = $pdo->query("SELECT slug, updated_at FROM institute WHERE slug IS NOT NULL AND slug != '' ORDER BY id ASC");
        while ($row = $stmt->fetch()) {
            $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/institute/" . urlencode($row['slug'])) . "</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>monthly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }
    } elseif ($section === 'schools') {
        $stmt = $pdo->query("SELECT slug, updated_at FROM `school` WHERE slug IS NOT NULL AND slug != '' ORDER BY id ASC");
        while ($row = $stmt->fetch()) {
            $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/school/" . urlencode($row['slug'])) . "</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>monthly</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }
    } elseif ($section === 'law-colleges') {
        try {
            $stmt = $pdo->query("SELECT slug, MAX(updated_at) as updated_at FROM `law_college` WHERE slug IS NOT NULL AND slug != '' AND status = 'ACTIVE' GROUP BY slug ORDER BY slug ASC");
            while ($row = $stmt->fetch()) {
                $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
                $xml .= "    <url>\n";
                $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/law-college/" . urlencode($row['slug'])) . "</loc>\n";
                $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "        <changefreq>monthly</changefreq>\n";
                $xml .= "        <priority>0.8</priority>\n";
                $xml .= "    </url>\n";
            }
        } catch (Throwable $e) {}
    } elseif ($section === 'books') {
        try {
            $stmt = $pdo->query("SELECT slug, updated_at FROM books WHERE is_active = 1 AND slug IS NOT NULL AND slug != '' ORDER BY class_numeric DESC, id ASC");
            while ($row = $stmt->fetch()) {
                $lastmod = !empty($row['updated_at']) ? substr($row['updated_at'], 0, 10) : $today;
                $xml .= "    <url>\n";
                $xml .= "        <loc>" . htmlspecialchars("{$siteUrl}/book/" . urlencode($row['slug'])) . "</loc>\n";
                $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "        <changefreq>weekly</changefreq>\n";
                $xml .= "        <priority>0.9</priority>\n";
                $xml .= "    </url>\n";
            }
        } catch (Throwable $e) {}
    }

    $xml .= '</urlset>';
    return $xml;
}

// If accessed directly via HTTP request
if (!defined('SITEMAP_INTERNAL_CALL')) {
    $siteUrl = getSitemapSiteUrl();
    $section = trim($_GET['section'] ?? $_GET['type'] ?? '');
    
    header('Content-Type: application/xml; charset=utf-8');
    echo generateSitemapXmlContent($section, $siteUrl, $pdo);
}
