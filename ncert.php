<?php
// ncert.php — Dedicated NCERT Digital Textbooks Library (Class 1 to 12)
// Aligned with NEP 2020 Rationalized Curriculum (2024–2026)
require_once __DIR__ . '/includes/db.php';

// Auto-initialize `books` table if not yet created on deployment
try {
    $pdo->query("SELECT 1 FROM books LIMIT 1");
} catch (Throwable $e) {
    @require_once __DIR__ . '/database/create_books_table.php';
    @require_once __DIR__ . '/database/seed_books_table.php';
}

$selectedClass = trim($_GET['class'] ?? '');
$selectedSubject = trim($_GET['subject'] ?? '');
$selectedLang = trim($_GET['lang'] ?? '');
$searchKeyword = trim($_GET['q'] ?? '');

// Base query for NCERT books from dedicated `books` table
$sql = "
    SELECT b.*, s.slug as subject_slug, el.name as level_name
    FROM books b
    LEFT JOIN subject s ON b.subject_id = s.id
    LEFT JOIN education_level el ON b.education_level_id = el.id
    WHERE b.is_active = 1
";
$params = [];

if ($selectedClass !== '' && $selectedClass !== 'all') {
    $sql .= " AND b.class_number = :class";
    $params[':class'] = $selectedClass;
}

if ($selectedSubject !== '' && $selectedSubject !== 'all') {
    $sql .= " AND (s.slug = :subject OR b.subject_name = :subject_name)";
    $params[':subject'] = $selectedSubject;
    $params[':subject_name'] = $selectedSubject;
}

if ($selectedLang !== '' && $selectedLang !== 'all') {
    $sql .= " AND (b.language = :lang OR b.language = 'bilingual')";
    $params[':lang'] = $selectedLang;
}

if ($searchKeyword !== '') {
    $sql .= " AND (b.title LIKE :kw1 OR b.title_hi LIKE :kw2 OR b.description LIKE :kw3 OR b.subject_name LIKE :kw4)";
    $kwParam = '%' . $searchKeyword . '%';
    $params[':kw1'] = $kwParam;
    $params[':kw2'] = $kwParam;
    $params[':kw3'] = $kwParam;
    $params[':kw4'] = $kwParam;
}

// Order by class descending (12 down to 1), then title
$sql .= " ORDER BY b.class_numeric DESC, b.title ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rawBooks = $stmt->fetchAll();

// Preload relational chapters from `chapters` table
$chaptersByBook = [];
try {
    $chStmt = $pdo->query("
        SELECT book_id, chapter_number, title, pdf_url, read_online_url 
        FROM chapters 
        WHERE is_active = 1 
        ORDER BY chapter_number ASC
    ");
    while ($chRow = $chStmt->fetch()) {
        $chaptersByBook[(int)$chRow['book_id']][] = [
            'no' => (int)$chRow['chapter_number'],
            'title' => $chRow['title'],
            'pdf' => $chRow['pdf_url'],
            'read' => $chRow['read_online_url'] ?? ''
        ];
    }
} catch (Throwable $e) {}

// Map attributes for template consistency
$books = array_map(function($b) {
    $b['official_source_url'] = $b['official_portal_url'] ?? '';
    $b['download_url'] = $b['download_zip_url'] ?? '';
    $b['content_body'] = $b['description'] ?? '';
    $b['chapter_number'] = $b['total_chapters'] ?? 0;
    return $b;
}, $rawBooks);

// Distinct subjects available in NCERT books
$subjects = $pdo->query("
    SELECT DISTINCT s.id, s.name, s.slug 
    FROM subject s 
    INNER JOIN books b ON s.id = b.subject_id 
    WHERE b.is_active = 1
    ORDER BY s.name ASC
")->fetchAll();

// All classes array
$classesList = [
    'Class 12', 'Class 11', 'Class 10', 'Class 9', 
    'Class 8', 'Class 7', 'Class 6', 'Class 5', 
    'Class 4', 'Class 3', 'Class 2', 'Class 1'
];

// Page SEO Settings
$pageTitle = 'NCERT Books PDF Download (Class 1 to 12) — Latest 2024-2026 NEP Edition | Online Education';
$pageDescription = 'Download free NCERT textbooks PDF and read online chapter-wise for Classes 1 to 12 (Maths, Science, Physics, Chemistry, Biology, Social Science, Hindi, English). Updated 2024-2026 rationalized NEP syllabus.';
$canonicalUrl = 'https://oedu.in/ncert';

// FAQ Structured Data Schema
$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'How can I download NCERT books for Class 1 to 12 in PDF format?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'You can download NCERT textbooks directly through Online Education. We provide authentic official links to complete book ZIPs and chapter-wise PDFs hosted by NCERT (National Council of Educational Research and Training) at ncert.nic.in, completely free of charge.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Are these NCERT books based on the latest NEP 2020 rationalized syllabus?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes. All textbooks cataloged here reflect the latest rationalized curriculum implemented by NCERT and CBSE for the academic years 2024, 2025, and 2026. This includes newly introduced textbooks for Class 3 (Joyful Mathematics, Our Wondrous World) and Class 6 (Ganita Prakash, Curiosity, Exploring Society).'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Are NCERT books free for all students?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes, digital editions of all NCERT textbooks are provided free by the Ministry of Education, Government of India. There are no subscription fees or registration requirements to access or read these textbooks.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Are NCERT textbooks sufficient for CBSE Boards, JEE Main, and NEET-UG?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'NCERT textbooks form the primary foundation for CBSE Board examinations and national entrance tests including NEET-UG and JEE Main. Over 90% of NEET Biology and Chemistry questions are formulated directly from NCERT line-by-line statements.'
            ]
        ]
    ]
];

$pageJsonLd = $faqSchema;

require_once __DIR__ . '/includes/header.php';
?>

<div class="ncert-portal-wrapper" style="max-width: 1240px; margin: 0 auto; padding: 24px 16px 64px;">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" style="margin-bottom: 20px;">
        <ol style="display: flex; flex-wrap: wrap; list-style: none; padding: 0; margin: 0; font-size: 0.85rem; color: var(--slate-muted); gap: 6px; align-items: center;">
            <li><a href="index.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Home</a></li>
            <li><span style="color: #CBD5E1;">/</span></li>
            <li><a href="learn.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Learn</a></li>
            <li><span style="color: #CBD5E1;">/</span></li>
            <li style="color: var(--charcoal); font-weight: 700;">NCERT Textbooks (Class 1–12)</li>
        </ol>
    </nav>

    <!-- Hero Header Banner -->
    <div style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); border-radius: var(--radius-lg, 16px); padding: 36px 32px; color: #FFFFFF; margin-bottom: 32px; position: relative; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25);">
        <div style="position: absolute; right: -20px; top: -30px; font-size: 11rem; opacity: 0.05; pointer-events: none; font-weight: 900; line-height: 1;">
            NCERT
        </div>
        
        <div style="position: relative; z-index: 2; max-width: 820px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 107, 0, 0.18); border: 1px solid rgba(255, 107, 0, 0.4); padding: 6px 14px; border-radius: 999px; font-size: 0.82rem; font-weight: 700; color: #FFB37C; margin-bottom: 16px;">
                <span>🏛️ Official National Educational Council (NCERT) Repository</span>
                <span style="background: #16A34A; color: #FFFFFF; font-size: 0.7rem; padding: 2px 7px; border-radius: 999px; text-transform: uppercase; letter-spacing: 0.5px;">2024–2026 NEP Edition</span>
            </div>

            <h1 style="font-size: clamp(1.8rem, 3.5vw, 2.6rem); font-weight: 800; line-height: 1.25; margin-bottom: 14px; color: #FFFFFF;">
                📚 NCERT Books PDF Download <span style="color: var(--orange, #FF6B00);">(Class 1 to 12)</span>
            </h1>
            
            <p style="font-size: 1.02rem; line-height: 1.65; color: #CBD5E1; margin-bottom: 24px;">
                Complete collection of official NCERT textbooks in English, Hindi, and Bilingual mediums. Instant one-click links to read online flipbooks or download complete textbook ZIPs &amp; chapter PDFs. Aligned with the latest National Curriculum Framework (NCF) and NEP 2020 rationalized syllabus.
            </p>

            <!-- Quick Stat Badges -->
            <div style="display: flex; flex-wrap: wrap; gap: 14px; font-size: 0.85rem;">
                <div style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); padding: 8px 14px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                    <span style="color: #4ADE80;">✓</span> <strong>100% Free</strong> &amp; Legal
                </div>
                <div style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); padding: 8px 14px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                    <span style="color: #60A5FA;">✓</span> <strong>Classes 1 to 12</strong> Covered
                </div>
                <div style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); padding: 8px 14px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                    <span style="color: #FBBF24;">✓</span> <strong>Direct NCERT Portal</strong> CDN Links
                </div>
                <div style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); padding: 8px 14px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                    <span style="color: #F472B6;">✓</span> Essential for <strong>CBSE, JEE, NEET &amp; CUET</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Class Pills Carousel / Horizontal Selector -->
    <div style="margin-bottom: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
            <div style="font-weight: 800; font-size: 0.95rem; color: var(--charcoal, #1E293B); text-transform: uppercase; letter-spacing: 0.5px;">
                ⚡ Select Class / कक्षा चुनें
            </div>
            <?php if ($selectedClass !== '' && $selectedClass !== 'all'): ?>
                <a href="ncert.php" style="font-size: 0.82rem; color: var(--primary, #FF6B00); font-weight: 700; text-decoration: none;">
                    ✕ Clear Filter (Show All)
                </a>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 8px; -webkit-overflow-scrolling: touch; scrollbar-width: thin;">
            <a href="ncert.php?class=all<?= $selectedSubject ? '&subject=' . urlencode($selectedSubject) : '' ?><?= $selectedLang ? '&lang=' . urlencode($selectedLang) : '' ?>" 
               style="flex-shrink: 0; padding: 10px 18px; border-radius: 999px; font-size: 0.88rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; <?= ($selectedClass === '' || $selectedClass === 'all') ? 'background: var(--charcoal, #0F172A); color: #FFFFFF; box-shadow: 0 4px 10px rgba(15,23,42,0.2);' : 'background: #FFFFFF; color: #475569; border: 1.5px solid #E2E8F0;' ?>">
                All Classes (1–12)
            </a>
            <?php foreach ($classesList as $c): ?>
                <?php $isActive = ($selectedClass === $c); ?>
                <a href="ncert.php?class=<?= urlencode($c) ?><?= $selectedSubject ? '&subject=' . urlencode($selectedSubject) : '' ?><?= $selectedLang ? '&lang=' . urlencode($selectedLang) : '' ?>" 
                   style="flex-shrink: 0; padding: 10px 18px; border-radius: 999px; font-size: 0.88rem; font-weight: 700; text-decoration: none; transition: all 0.2s ease; <?= $isActive ? 'background: var(--primary, #FF6B00); color: #FFFFFF; box-shadow: 0 4px 10px rgba(255,107,0,0.3); border: 1.5px solid var(--primary, #FF6B00);' : 'background: #FFFFFF; color: #475569; border: 1.5px solid #E2E8F0;' ?>">
                    <?= htmlspecialchars($c) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: var(--radius-md, 12px); padding: 18px 20px; margin-bottom: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
        <form action="ncert.php" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 110px; gap: 14px; align-items: flex-end;">
            
            <!-- Hidden current class if set -->
            <?php if ($selectedClass && $selectedClass !== 'all'): ?>
                <input type="hidden" name="class" value="<?= htmlspecialchars($selectedClass) ?>">
            <?php endif; ?>

            <!-- Keyword Search -->
            <div>
                <label style="font-size: 0.78rem; font-weight: 700; color: #64748B; display: block; margin-bottom: 5px; text-transform: uppercase;">
                    🔍 Search Book or Topic
                </label>
                <input 
                    type="text" 
                    name="q" 
                    value="<?= htmlspecialchars($searchKeyword) ?>" 
                    placeholder="e.g. Physics, Calculus, Curiosity..." 
                    style="width: 100%; padding: 10px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-family: inherit; font-size: 0.9rem; outline: none;"
                >
            </div>

            <!-- Subject Filter -->
            <div>
                <label style="font-size: 0.78rem; font-weight: 700; color: #64748B; display: block; margin-bottom: 5px; text-transform: uppercase;">
                    Subject / विषय
                </label>
                <select name="subject" style="width: 100%; padding: 10px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-family: inherit; font-size: 0.9rem; background-color: #FFFFFF;">
                    <option value="all">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= htmlspecialchars($s['slug']) ?>" <?= ($selectedSubject === $s['slug'] || $selectedSubject === $s['name']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Medium / Language Filter -->
            <div>
                <label style="font-size: 0.78rem; font-weight: 700; color: #64748B; display: block; margin-bottom: 5px; text-transform: uppercase;">
                    Medium / माध्यम
                </label>
                <select name="lang" style="width: 100%; padding: 10px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-family: inherit; font-size: 0.9rem; background-color: #FFFFFF;">
                    <option value="all" <?= ($selectedLang === '' || $selectedLang === 'all') ? 'selected' : '' ?>>All Mediums</option>
                    <option value="english" <?= $selectedLang === 'english' ? 'selected' : '' ?>>English Medium</option>
                    <option value="hindi" <?= $selectedLang === 'hindi' ? 'selected' : '' ?>>Hindi Medium (हिन्दी)</option>
                    <option value="bilingual" <?= $selectedLang === 'bilingual' ? 'selected' : '' ?>>Bilingual (Eng + Hindi)</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px 16px; font-size: 0.9rem; font-weight: 700; justify-content: center; border-radius: 8px;">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Active Filter Summary & Result Count -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <div style="font-size: 0.95rem; color: #475569;">
            Showing <strong style="color: #0F172A;"><?= count($books) ?></strong> official NCERT textbooks 
            <?php if ($selectedClass && $selectedClass !== 'all'): ?>
                for <span style="background: #E0F2FE; color: #0369A1; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 0.85rem;"><?= htmlspecialchars($selectedClass) ?></span>
            <?php endif; ?>
            <?php if ($selectedSubject && $selectedSubject !== 'all'): ?>
                in <span style="background: #FEF3C7; color: #92400E; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 0.85rem;"><?= htmlspecialchars($selectedSubject) ?></span>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="syllabus.php" style="font-size: 0.85rem; color: var(--primary); text-decoration: none; font-weight: 600;">
                📖 View CBSE Syllabus →
            </a>
        </div>
    </div>

    <!-- Books Grid -->
    <?php if (empty($books)): ?>
        <div style="background: #FFFFFF; border: 1.5px dashed #CBD5E1; border-radius: 12px; padding: 48px 24px; text-align: center; margin: 30px 0;">
            <div style="font-size: 3rem; margin-bottom: 12px;">📚</div>
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #1E293B; margin-bottom: 6px;">No NCERT textbooks matched your filters</h3>
            <p style="color: #64748B; font-size: 0.92rem; max-width: 500px; margin: 0 auto 20px;">
                Try choosing another class, clearing your search keywords, or selecting "All Subjects" to browse the full catalog.
            </p>
            <a href="ncert.php" class="btn btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">
                Reset All Filters
            </a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 24px; margin-bottom: 48px;">
            <?php foreach ($books as $b): ?>
                <?php
                // Distinct thematic subject accents
                $subjectName = strtolower($b['subject_name'] ?? '');
                $accentColor = '#FF6B00';
                $accentBg = '#FFF7ED';
                $icon = '📖';

                if (str_contains($subjectName, 'math')) {
                    $accentColor = '#2563EB';
                    $accentBg = '#EFF6FF';
                    $icon = '📐';
                } elseif (str_contains($subjectName, 'physic')) {
                    $accentColor = '#7C3AED';
                    $accentBg = '#F5F3FF';
                    $icon = '⚡';
                } elseif (str_contains($subjectName, 'chemist')) {
                    $accentColor = '#D97706';
                    $accentBg = '#FFFBEB';
                    $icon = '⚗️';
                } elseif (str_contains($subjectName, 'bio')) {
                    $accentColor = '#059669';
                    $accentBg = '#ECFDF5';
                    $icon = '🧬';
                } elseif (str_contains($subjectName, 'science')) {
                    $accentColor = '#0D9488';
                    $accentBg = '#F0FDFA';
                    $icon = '🔬';
                } elseif (str_contains($subjectName, 'social') || str_contains($subjectName, 'histor') || str_contains($subjectName, 'geograph')) {
                    $accentColor = '#E11D48';
                    $accentBg = '#FFF1F2';
                    $icon = '🌍';
                } elseif (str_contains($subjectName, 'politic') || str_contains($subjectName, 'economic')) {
                    $accentColor = '#4F46E5';
                    $accentBg = '#EEF2FF';
                    $icon = '📊';
                } elseif (str_contains($subjectName, 'english')) {
                    $accentColor = '#0284C7';
                    $accentBg = '#F0F9FF';
                    $icon = '🔤';
                } elseif (str_contains($subjectName, 'hindi') || str_contains($subjectName, 'sanskrit')) {
                    $accentColor = '#B45309';
                    $accentBg = '#FEF3C7';
                    $icon = '🕉️';
                } elseif (str_contains($subjectName, 'evs') || str_contains($subjectName, 'environ')) {
                    $accentColor = '#15803D';
                    $accentBg = '#F0FDF4';
                    $icon = '🌱';
                }
                ?>
                <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: var(--radius-lg, 14px); padding: 22px; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease, box-shadow 0.2s ease; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); position: relative;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 20px -3px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                    
                    <div>
                        <!-- Top Meta Badges -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 14px;">
                            <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
                                <span style="background: <?= $accentBg ?>; color: <?= $accentColor ?>; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 6px; border: 1px solid <?= $accentColor ?>30; display: inline-flex; align-items: center; gap: 5px;">
                                    <span><?= $icon ?></span> <?= htmlspecialchars($b['class_number']) ?>
                                </span>
                                <span style="background: #F1F5F9; color: #475569; font-weight: 700; font-size: 0.78rem; padding: 4px 9px; border-radius: 6px;">
                                    <?= htmlspecialchars($b['subject_name'] ?? 'General') ?>
                                </span>
                            </div>

                            <span style="background: #DEF7EC; color: #03543F; font-size: 0.72rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; border: 1px solid #BCF0DA;">
                                NEP 2024–26
                            </span>
                        </div>

                        <!-- Book Title -->
                        <h2 style="font-size: 1.15rem; font-weight: 800; color: #0F172A; line-height: 1.4; margin-bottom: 4px;">
                            <a href="book/<?= urlencode($b['slug']) ?>" style="color: inherit; text-decoration: none;">
                                <?= htmlspecialchars($b['title']) ?>
                            </a>
                        </h2>

                        <!-- Hindi Title -->
                        <?php if (!empty($b['title_hi'])): ?>
                            <div style="font-family: var(--font-hindi, sans-serif); font-size: 0.95rem; color: #64748B; font-weight: 600; margin-bottom: 12px;">
                                <?= htmlspecialchars($b['title_hi']) ?>
                            </div>
                        <?php else: ?>
                            <div style="margin-bottom: 12px;"></div>
                        <?php endif; ?>

                        <!-- Book Description Snippet -->
                        <p style="font-size: 0.85rem; color: #64748B; line-height: 1.55; margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= htmlspecialchars($b['content_body']) ?>
                        </p>

                        <!-- Key Book Specs -->
                        <div style="display: flex; gap: 14px; font-size: 0.78rem; color: #64748B; background: #F8FAFC; padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; border: 1px solid #F1F5F9;">
                            <div>
                                <span style="color: #94A3B8; display: block;">Chapters</span>
                                <strong style="color: #1E293B; font-size: 0.85rem;"><?= (int) $b['chapter_number'] ?> Chapters</strong>
                            </div>
                            <div style="border-left: 1px solid #E2E8F0; padding-left: 12px;">
                                <span style="color: #94A3B8; display: block;">Medium</span>
                                <strong style="color: #1E293B; font-size: 0.85rem; text-transform: capitalize;"><?= htmlspecialchars($b['language']) ?></strong>
                            </div>
                            <div style="border-left: 1px solid #E2E8F0; padding-left: 12px;">
                                <span style="color: #94A3B8; display: block;">Source</span>
                                <strong style="color: #16A34A; font-size: 0.85rem;">ncert.nic.in</strong>
                            </div>
                        </div>

                        <!-- Chapter-Wise Quick Drawer -->
                        <?php
                        $bId = (int)($b['id'] ?? rand(100, 99999));
                        $cardChapters = $chaptersByBook[$bId] ?? [];
                        if (empty($cardChapters) && !empty($b['chapters_json'])) {
                            $cardChapters = json_decode($b['chapters_json'], true) ?: [];
                        }
                        ?>
                        <div style="margin-bottom: 16px;">
                            <button type="button" onclick="toggleCardChapters('ch-card-<?= $bId ?>', this)" style="width: 100%; background: #F8FAFC; border: 1px dashed #CBD5E1; padding: 8px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: space-between; transition: all 0.2s ease;">
                                <span>📑 Chapter-Wise PDFs (<?= count($cardChapters) ?> Chapters)</span>
                                <span class="ch-arrow" style="font-size: 0.72rem; transition: transform 0.2s ease;">▼</span>
                            </button>
                            <div id="ch-card-<?= $bId ?>" class="card-chapters-drawer" style="display: none; max-height: 220px; overflow-y: auto; margin-top: 8px; border: 1px solid #E2E8F0; border-radius: 8px; background: #FAFAFA; padding: 6px 8px; font-size: 0.8rem;">
                                <?php if (!empty($cardChapters)): ?>
                                    <?php foreach ($cardChapters as $c): ?>
                                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 6px; border-bottom: 1px solid #F1F5F9; gap: 8px;">
                                            <span style="font-weight: 600; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 190px;" title="<?= htmlspecialchars($c['title']) ?>">
                                                <?= htmlspecialchars($c['title']) ?>
                                            </span>
                                            <div style="display: flex; gap: 4px; flex-shrink: 0;">
                                                <?php if (!empty($c['read'])): ?>
                                                    <a href="<?= htmlspecialchars($c['read']) ?>" target="_blank" rel="noopener noreferrer" style="font-size: 0.72rem; padding: 2px 6px; border-radius: 4px; background: #E2E8F0; color: #334155; text-decoration: none; font-weight: 600;">📖 Read</a>
                                                <?php endif; ?>
                                                <?php if (!empty($c['pdf'])): ?>
                                                    <a href="<?= htmlspecialchars($c['pdf']) ?>" target="_blank" rel="noopener noreferrer" style="font-size: 0.72rem; padding: 2px 8px; border-radius: 4px; background: var(--primary, #FF6B00); color: #FFFFFF; text-decoration: none; font-weight: 700;">⬇️ PDF</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="padding: 8px; color: #94A3B8; text-align: center;">Chapters loading...</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Access Action Buttons -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; border-top: 1px solid #F1F5F9; padding-top: 16px;">
                        <!-- Read Online Flipbook Link -->
                        <?php if (!empty($b['official_source_url'])): ?>
                            <a href="<?= htmlspecialchars($b['official_source_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="font-size: 0.82rem; padding: 9px 12px; justify-content: center; font-weight: 700; border-color: #CBD5E1; color: #1E293B; display: flex; align-items: center; gap: 6px;">
                                <span>📖</span> Read Online ↗
                            </a>
                        <?php else: ?>
                            <a href="book/<?= urlencode($b['slug']) ?>" class="btn btn-outline" style="font-size: 0.82rem; padding: 9px 12px; justify-content: center; font-weight: 700; border-color: #CBD5E1; color: #1E293B;">
                                📖 View Book
                            </a>
                        <?php endif; ?>

                        <!-- Download ZIP/PDF Link -->
                        <?php if (!empty($b['download_url'])): ?>
                            <a href="<?= htmlspecialchars($b['download_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 0.82rem; padding: 9px 12px; justify-content: center; font-weight: 700; display: flex; align-items: center; gap: 6px; background: var(--primary, #FF6B00);">
                                <span>⬇️</span> Download ZIP
                            </a>
                        <?php else: ?>
                            <a href="resource-detail.php?slug=<?= urlencode($b['slug']) ?>" class="btn btn-primary" style="font-size: 0.82rem; padding: 9px 12px; justify-content: center; font-weight: 700;">
                                Read PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Rationalized Syllabus & NEP 2020 Guide Section -->
    <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 32px; margin-bottom: 40px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
            <span style="font-size: 1.8rem;">💡</span>
            <h2 style="font-size: 1.45rem; font-weight: 800; color: #0F172A; margin: 0;">
                Understanding the Rationalized NCERT Syllabus &amp; NEP 2020 Reforms
            </h2>
        </div>
        <p style="color: #475569; font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
            In accordance with the National Education Policy (NEP 2020) and the National Curriculum Framework for School Education (NCF-SE), NCERT initiated content rationalization across Classes 1 through 12. The objective is to reduce excessive rote-learning content burden and emphasize analytical thinking, conceptual clarity, and experiential learning.
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px;">
                <div style="font-weight: 800; font-size: 1.05rem; color: #0F172A; margin-bottom: 8px;">
                    ✨ New Textbooks for Class 6
                </div>
                <p style="font-size: 0.88rem; color: #475569; line-height: 1.6; margin: 0;">
                    Complete curriculum overhaul for Middle Stage. New titles include <em>Ganita Prakash</em> (Mathematics), <em>Curiosity</em> (Science), <em>Exploring Society: India and Beyond</em> (Social Science), <em>Poorvi</em> (English), and <em>Malhar</em> (Hindi).
                </p>
            </div>

            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px;">
                <div style="font-weight: 800; font-size: 1.05rem; color: #0F172A; margin-bottom: 8px;">
                    🌱 New Foundational Books for Class 3
                </div>
                <p style="font-size: 0.88rem; color: #475569; line-height: 1.6; margin: 0;">
                    Preparatory Stage introduction featuring <em>Joyful Mathematics</em>, <em>Our Wondrous World</em> (EVS / The World Around Us), <em>Santoor</em> (English), and <em>Veena</em> (Hindi), designed with illustrative story-based pedagogies.
                </p>
            </div>

            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px;">
                <div style="font-weight: 800; font-size: 1.05rem; color: #0F172A; margin-bottom: 8px;">
                    🎯 Board Exams &amp; Entrance Relevance
                </div>
                <p style="font-size: 0.88rem; color: #475569; line-height: 1.6; margin: 0;">
                    CBSE Class 10 &amp; 12 Board examinations and national entrance tests (NEET-UG, JEE Main, CUET-UG) strictly adhere to these rationalized NCERT syllabi. Redundant chapters from previous editions are excluded from question papers.
                </p>
            </div>
        </div>
    </div>

    <!-- Frequently Asked Questions (FAQ) Section -->
    <div style="background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 36px 32px; margin-bottom: 40px;">
        <h2 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin-bottom: 8px; text-align: center;">
            Frequently Asked Questions (FAQ)
        </h2>
        <p style="text-align: center; color: #64748B; font-size: 0.92rem; margin-bottom: 32px;">
            Key answers regarding NCERT textbook downloads, PDF access, and syllabus guidelines.
        </p>

        <div style="display: flex; flex-direction: column; gap: 16px; max-width: 900px; margin: 0 auto;">
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 20px;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
                    How can I download NCERT books for Class 1 to 12 in PDF format?
                </h3>
                <p style="font-size: 0.9rem; color: #475569; line-height: 1.6; margin: 0;">
                    Simply select your Class or Subject using the filter buttons above. On each textbook card, click the orange <strong>"Download ZIP"</strong> button to fetch the official complete book archive, or click <strong>"Read Online"</strong> to view chapters directly in your web browser.
                </p>
            </div>

            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 20px;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
                    Are these NCERT books based on the latest 2024–2026 rationalized syllabus?
                </h3>
                <p style="font-size: 0.9rem; color: #475569; line-height: 1.6; margin: 0;">
                    Yes. All textbooks indexed on this portal correspond to the latest edition published by NCERT for the 2024, 2025, and 2026 academic sessions. This includes the new textbooks released under NCF-SE for Classes 3 and 6, as well as the rationalized senior secondary curriculum for Classes 9–12.
                </p>
            </div>

            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 20px;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
                    Are NCERT textbooks free for all students and teachers?
                </h3>
                <p style="font-size: 0.9rem; color: #475569; line-height: 1.6; margin: 0;">
                    Yes. Under the Ministry of Education, Government of India, all official electronic editions (e-books, PDFs, and flipbooks) of NCERT publications are completely free for public education and learning. No payments or user registrations are required.
                </p>
            </div>

            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 20px;">
                <h3 style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-bottom: 8px;">
                    Are NCERT textbooks sufficient to prepare for NEET, JEE Main, and CUET?
                </h3>
                <p style="font-size: 0.9rem; color: #475569; line-height: 1.6; margin: 0;">
                    NCERT textbooks are the fundamental curriculum source for national tests conducted by NTA (National Testing Agency). NEET-UG Biology and Chemistry questions follow NCERT text line-by-line, and JEE Main Physics &amp; Chemistry concepts are directly rooted in NCERT theory and exemplar problems.
                </p>
            </div>
        </div>
    </div>

    <!-- Related Academic Tools & Navigation Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
        <a href="syllabus.php" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 20px; text-decoration: none; color: inherit; display: block; transition: border-color 0.2s ease;">
            <div style="font-size: 1.5rem; margin-bottom: 6px;">📖</div>
            <div style="font-weight: 700; font-size: 1rem; color: #0F172A; margin-bottom: 4px;">Official CBSE Syllabus</div>
            <p style="font-size: 0.82rem; color: #64748B; margin: 0;">View unit-wise mark distribution, practicals, and question paper design for 2025–2026.</p>
        </a>

        <a href="school/" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 20px; text-decoration: none; color: inherit; display: block; transition: border-color 0.2s ease;">
            <div style="font-size: 1.5rem; margin-bottom: 6px;">🏫</div>
            <div style="font-weight: 700; font-size: 1rem; color: #0F172A; margin-bottom: 4px;">33,000+ CBSE Schools</div>
            <p style="font-size: 0.82rem; color: #64748B; margin: 0;">Browse accredited Kendriya Vidyalayas, Navodaya Vidyalayas, and private schools across India.</p>
        </a>

        <a href="exam.php" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 20px; text-decoration: none; color: inherit; display: block; transition: border-color 0.2s ease;">
            <div style="font-size: 1.5rem; margin-bottom: 6px;">🎯</div>
            <div style="font-weight: 700; font-size: 1rem; color: #0F172A; margin-bottom: 4px;">Entrance Cutoffs &amp; Ranks</div>
            <p style="font-size: 0.82rem; color: #64748B; margin: 0;">Check closing percentiles and ranks for JEE Main, NEET-UG, and CUET universities.</p>
        </a>

        <a href="tutor.php" style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 20px; text-decoration: none; color: inherit; display: block; transition: border-color 0.2s ease;">
            <div style="font-size: 1.5rem; margin-bottom: 6px;">👨‍🏫</div>
            <div style="font-weight: 700; font-size: 1rem; color: #0F172A; margin-bottom: 4px;">Find Subject Mentors</div>
            <p style="font-size: 0.82rem; color: #64748B; margin: 0;">Connect with verified 1-on-1 tutors for Class 9–12 Physics, Chemistry, Maths &amp; Biology.</p>
        </a>
    </div>

    <script>
    function toggleCardChapters(id, btn) {
        var drawer = document.getElementById(id);
        var arrow = btn.querySelector('.ch-arrow');
        if (drawer.style.display === 'none' || drawer.style.display === '') {
            drawer.style.display = 'block';
            if (arrow) arrow.style.transform = 'rotate(180deg)';
            btn.style.borderColor = 'var(--primary, #FF6B00)';
            btn.style.background = '#FFF7ED';
            btn.style.color = '#C2410C';
        } else {
            drawer.style.display = 'none';
            if (arrow) arrow.style.transform = 'rotate(0deg)';
            btn.style.borderColor = '#CBD5E1';
            btn.style.background = '#F8FAFC';
            btn.style.color = '#475569';
        }
    }
    </script>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
