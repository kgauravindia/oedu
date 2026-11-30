<?php
// resource-detail.php — Online Education Learn Chapter & Textbook Reader (.php only)
require_once __DIR__ . '/includes/db.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) {
    header("Location: learn.php");
    exit;
}

$stmtBook = $pdo->prepare("
    SELECT b.*, s.name as subject_name
    FROM books b
    LEFT JOIN subject s ON b.subject_id = s.id
    WHERE b.slug = :slug
    LIMIT 1
");
$stmtBook->execute([':slug' => $slug]);
$bookRow = $stmtBook->fetch();

if ($bookRow) {
    $resource = [
        'id' => $bookRow['id'],
        'title' => $bookRow['title'],
        'title_hi' => $bookRow['title_hi'],
        'slug' => $bookRow['slug'],
        'book_code' => $bookRow['book_code'],
        'class_number' => $bookRow['class_number'],
        'class_numeric' => $bookRow['class_numeric'],
        'subject_name' => $bookRow['subject_name'] ?? 'General',
        'subject_id' => $bookRow['subject_id'],
        'board_code' => $bookRow['board_code'] ?? 'CBSE',
        'is_official' => 1,
        'official_source_url' => $bookRow['official_portal_url'],
        'download_url' => $bookRow['download_zip_url'],
        'content_body' => $bookRow['description'],
        'total_chapters' => $bookRow['total_chapters'],
        'chapters_json' => $bookRow['chapters_json'],
        'views_count' => $bookRow['views_count'],
        'language' => $bookRow['language'],
        'resource_type' => 'ncert_book'
    ];
    $pdo->prepare("UPDATE books SET views_count = views_count + 1 WHERE id = :id")->execute([':id' => $bookRow['id']]);
} else {
    $stmt = $pdo->prepare("
        SELECT lr.*, b.code as board_code, b.name as board_name, s.name as subject_name
        FROM learning_resource lr
        LEFT JOIN board b ON lr.board_id = b.id
        LEFT JOIN subject s ON lr.subject_id = s.id
        WHERE lr.slug = :slug
        LIMIT 1
    ");
    $stmt->execute([':slug' => $slug]);
    $resource = $stmt->fetch();
    if ($resource) {
        $pdo->prepare("UPDATE learning_resource SET views_count = views_count + 1 WHERE id = :id")->execute([':id' => $resource['id']]);
    }
}

if (!$resource) {
    die("Resource not found. <a href='learn.php'>Return to Library</a>");
}

// Parse Chapters from relational table first, fallback to JSON
$chapters = [];
if (!empty($resource['id']) && ($resource['resource_type'] ?? '') === 'ncert_book') {
    $stmtCh = $pdo->prepare("
        SELECT * FROM chapters 
        WHERE book_id = :bid AND is_active = 1 
        ORDER BY chapter_number ASC
    ");
    $stmtCh->execute([':bid' => $resource['id']]);
    $dbChapters = $stmtCh->fetchAll();
    if (!empty($dbChapters)) {
        foreach ($dbChapters as $ch) {
            $chapters[] = [
                'no' => (int)$ch['chapter_number'],
                'title' => $ch['title'],
                'title_hi' => $ch['title_hi'] ?? '',
                'pdf' => $ch['pdf_url'],
                'read' => $ch['read_online_url'] ?? ''
            ];
        }
    }
}

if (empty($chapters) && !empty($resource['chapters_json'])) {
    $chapters = json_decode($resource['chapters_json'], true) ?: [];
}

$bookCode = $resource['book_code'] ?? '';
if (empty($bookCode) && !empty($resource['official_source_url']) && preg_match('/([a-z0-9]+)=\d+/i', $resource['official_source_url'], $m)) {
    $bookCode = $m[1];
}

if (empty($chapters) && !empty($bookCode)) {
    $total = (int)($resource['total_chapters'] ?? $resource['chapter_number'] ?? 10);
    for ($i = 1; $i <= $total; $i++) {
        $pad = str_pad($i, 2, '0', STR_PAD_LEFT);
        $chapters[] = [
            'no' => $i,
            'title' => "Chapter {$i}: Complete Chapter & Solutions",
            'pdf' => "https://ncert.nic.in/textbook/pdf/{$bookCode}{$pad}.pdf",
            'read' => "https://ncert.nic.in/textbook.php?{$bookCode}={$i}-{$total}"
        ];
    }
}

// Related resources
$relStmt = $pdo->prepare("
    SELECT * FROM books 
    WHERE subject_id = :sid AND id != :id AND is_active = 1
    LIMIT 3
");
$relStmt->execute([':sid' => $resource['subject_id'] ?? 0, ':id' => $resource['id'] ?? 0]);
$relatedResources = $relStmt->fetchAll();

if (empty($relatedResources)) {
    $relStmt2 = $pdo->prepare("SELECT * FROM learning_resource WHERE subject_id = :sid AND id != :id LIMIT 3");
    $relStmt2->execute([':sid' => $resource['subject_id'] ?? 0, ':id' => $resource['id'] ?? 0]);
    $relatedResources = $relStmt2->fetchAll();
}

$pageTitle = $resource['title'] . ' (PDF Download & Chapters) — NCERT Books | Online Education';
$pageDescription = 'Download free chapter-wise NCERT PDFs and read online for ' . ($resource['title']) . '. Includes official prelims, solutions, and rationalized 2024-2026 syllabus.';
$canonicalUrl = 'https://oedu.in/book/' . urlencode($resource['slug']);

// Structured Data
$bookSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Book',
    'name' => $resource['title'],
    'alternateName' => $resource['title_hi'] ?? '',
    'url' => 'https://oedu.in/book/' . urlencode($resource['slug']),
    'inLanguage' => $resource['language'],
    'learningResourceType' => 'Textbook',
    'educationalLevel' => $resource['class_number'],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'NCERT (National Council of Educational Research and Training)',
        'url' => 'https://ncert.nic.in'
    ]
];
if (!empty($chapters)) {
    $parts = [];
    foreach ($chapters as $ch) {
        $parts[] = [
            '@type' => 'Chapter',
            'position' => $ch['no'],
            'name' => $ch['title'],
            'url' => $ch['pdf']
        ];
    }
    $bookSchema['hasPart'] = $parts;
}
$pageJsonLd = $bookSchema;

require_once __DIR__ . '/includes/header.php';
?>

<div style="margin-bottom: 20px; display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
    <?php if (($resource['resource_type'] ?? '') === 'ncert_book'): ?>
        <a href="ncert.php" style="font-size: 0.85rem; color: var(--primary); font-weight: 700; text-decoration: none;">
            ← Back to NCERT Books Library
        </a>
        <span style="color: #CBD5E1;">|</span>
    <?php endif; ?>
    <a href="learn.php" style="font-size: 0.85rem; color: var(--slate-muted); font-weight: 600; text-decoration: none;">
        All Learning Resources
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)) 340px; gap: 32px; align-items: start;">
    <!-- Main Content -->
    <article style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 32px; box-shadow: var(--shadow-sm);">
        <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 12px; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; font-weight: 700; background: var(--primary-light); color: var(--primary); padding: 3px 10px; border-radius: 4px;">
                <?= htmlspecialchars($resource['class_number']) ?> • <?= htmlspecialchars($resource['subject_name'] ?? 'Core') ?>
            </span>
            <span style="font-size: 0.78rem; background: #E2E8F0; color: #334155; padding: 3px 10px; border-radius: 4px; font-weight: 600;">
                <?= htmlspecialchars($resource['board_code'] ?? 'All Boards') ?>
            </span>
            <?php if ($resource['is_official']): ?>
                <span class="official-badge">🏛️ Official NCERT Portal Resource</span>
            <?php endif; ?>
        </div>

        <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--charcoal); line-height: 1.3; margin-bottom: 8px;">
            <?= htmlspecialchars($resource['title']) ?>
        </h1>

        <?php if (!empty($resource['title_hi'])): ?>
            <div style="font-family: var(--font-hindi); font-size: 1.15rem; color: var(--slate-muted); margin-bottom: 20px;">
                <?= htmlspecialchars($resource['title_hi']) ?>
            </div>
        <?php endif; ?>

        <!-- Source & Compliance Banner -->
        <?php if (!empty($resource['official_source_url']) || !empty($resource['download_url'])): ?>
            <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div>
                    <strong style="color: #166534; font-size: 0.9rem; display: block;">Authorized Educational Source Link</strong>
                    <span style="font-size: 0.82rem; color: #15803D;">Direct official textbook portal and downloads provided by NCERT / Ministry of Education.</span>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <?php if (!empty($resource['official_source_url'])): ?>
                        <a href="<?= htmlspecialchars($resource['official_source_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.85rem; border-color: #16A34A; color: #166534; font-weight: 700;">
                            📖 Read Online ↗
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($resource['download_url'])): ?>
                        <a href="<?= htmlspecialchars($resource['download_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding: 8px 18px; font-size: 0.85rem; background: var(--primary); font-weight: 700;">
                            ⬇️ Download Complete ZIP
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Chapter-Wise List with PDF Links -->
        <?php if (!empty($chapters)): ?>
            <div id="chapters" style="margin-bottom: 36px; background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: var(--radius-md, 12px); overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);">
                <div style="background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%); padding: 18px 24px; border-bottom: 1.5px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0 0 4px 0; display: flex; align-items: center; gap: 8px;">
                            <span>📑</span> Chapter-Wise PDF Downloads &amp; Reader
                        </h2>
                        <span style="font-size: 0.85rem; color: #64748B;">
                            Official NCERT PDF links for <?= htmlspecialchars($resource['class_number']) ?> (<?= count($chapters) ?> Chapters)
                        </span>
                    </div>

                    <!-- Fast Chapter Filter Input -->
                    <div style="min-width: 200px;">
                        <input 
                            type="text" 
                            id="chapterSearchInput" 
                            placeholder="🔍 Filter chapters..." 
                            onkeyup="filterChapterRows(this.value)"
                            style="width: 100%; padding: 8px 12px; font-size: 0.82rem; border: 1.5px solid #CBD5E1; border-radius: 6px; outline: none; background: #FFFFFF;"
                        >
                    </div>
                </div>

                <!-- Auxiliary Downloads: Prelims & Complete ZIP -->
                <div style="padding: 12px 20px; background: #FFFBEB; border-bottom: 1px solid #FEF3C7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center; font-size: 0.84rem;">
                    <span style="font-weight: 700; color: #92400E;">⚡ Quick Links:</span>
                    <?php if (!empty($bookCode)): ?>
                        <a href="https://ncert.nic.in/textbook/pdf/<?= htmlspecialchars($bookCode) ?>ps.pdf" target="_blank" rel="noopener noreferrer" style="color: #B45309; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                            📄 Prelims &amp; Table of Contents PDF ↗
                        </a>
                        <span style="color: #FDE68A;">|</span>
                    <?php endif; ?>
                    <?php if (!empty($resource['download_url'])): ?>
                        <a href="<?= htmlspecialchars($resource['download_url']) ?>" target="_blank" rel="noopener noreferrer" style="color: #EA580C; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                            📦 Download All Chapters (.ZIP) ↗
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Chapter Rows List -->
                <div id="chaptersListContainer" style="display: flex; flex-direction: column;">
                    <?php foreach ($chapters as $index => $ch): ?>
                        <div class="chapter-item-row" data-title="<?= strtolower(htmlspecialchars($ch['title'])) ?>" data-no="<?= (int)($ch['no'] ?? ($index + 1)) ?>" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; border-bottom: 1px solid #F1F5F9; gap: 16px; flex-wrap: wrap; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC';" onmouseout="this.style.background='transparent';">
                            <div style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 240px;">
                                <span style="background: #EFF6FF; color: #1D4ED8; font-weight: 800; font-size: 0.78rem; padding: 4px 10px; border-radius: 6px; border: 1px solid #DBEAFE; white-space: nowrap;">
                                    Ch <?= str_pad((int)($ch['no'] ?? ($index + 1)), 2, '0', STR_PAD_LEFT) ?>
                                </span>
                                <div>
                                    <div style="font-weight: 700; font-size: 0.94rem; color: #1E293B; line-height: 1.4;">
                                        <?= htmlspecialchars($ch['title']) ?>
                                    </div>
                                    <span style="font-size: 0.75rem; color: #94A3B8;">
                                        Official NCERT PDF • Free Educational Access
                                    </span>
                                </div>
                            </div>

                            <div style="display: flex; gap: 8px; align-items: center;">
                                <?php if (!empty($ch['read'])): ?>
                                    <a href="<?= htmlspecialchars($ch['read']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="padding: 7px 12px; font-size: 0.78rem; font-weight: 700; border-color: #CBD5E1; color: #334155; display: inline-flex; align-items: center; gap: 5px;" title="Read Flipbook Online">
                                        <span>📖</span> Flipbook ↗
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($ch['pdf'])): ?>
                                    <a href="<?= htmlspecialchars($ch['pdf']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding: 7px 14px; font-size: 0.78rem; font-weight: 700; background: var(--primary, #FF6B00); display: inline-flex; align-items: center; gap: 5px;" title="Direct Chapter PDF">
                                        <span>⬇️</span> Download PDF
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <script>
            function filterChapterRows(keyword) {
                var q = keyword.toLowerCase().trim();
                var rows = document.querySelectorAll('.chapter-item-row');
                rows.forEach(function(row) {
                    var title = row.getAttribute('data-title') || '';
                    var no = row.getAttribute('data-no') || '';
                    if (q === '' || title.indexOf(q) !== -1 || ('chapter ' + no).indexOf(q) !== -1 || ('ch ' + no).indexOf(q) !== -1) {
                        row.style.display = 'flex';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            </script>
        <?php endif; ?>

        <!-- Body / Chapter Explanation -->
        <div style="font-size: 0.95rem; line-height: 1.8; color: var(--slate-body); margin-bottom: 32px;">
            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--charcoal); margin-bottom: 12px; border-bottom: 2px solid var(--primary-light); padding-bottom: 6px;">
                Chapter Overview & Key Study Notes
            </h3>
            <p style="white-space: pre-line; margin-bottom: 20px;">
                <?= nl2br(htmlspecialchars($resource['content_body'])) ?>
            </p>

            <div style="background: #F8FAFC; border-left: 4px solid var(--secondary); padding: 16px; border-radius: 0 var(--radius-md) var(--radius-md) 0; margin-top: 24px;">
                <strong style="color: var(--charcoal); font-size: 0.9rem;">💡 Revision Tip for Board & Competitive Exams:</strong>
                <p style="font-size: 0.85rem; color: var(--slate-body); margin-top: 4px;">
                    Make sure to thoroughly solve in-text exercise problems and NCERT Exemplar questions after reading this chapter summary. Consistent conceptual practice guarantees 90%+ scores in CBSE and state board exams.
                </p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 16px; font-size: 0.85rem; color: var(--slate-muted);">
            <span>👁️ <?= number_format((int) $resource['views_count']) ?> Total Reads</span>
            <span>Language: <strong><?= strtoupper($resource['language']) ?></strong></span>
        </div>
    </article>

    <!-- Sidebar -->
    <aside style="display: flex; flex-direction: column; gap: 24px;">
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm);">
            <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--charcoal); margin-bottom: 6px;">Need Help with <?= htmlspecialchars($resource['subject_name'] ?? 'Studies') ?>?</h4>
            <p style="font-size: 0.82rem; color: var(--slate-muted); margin-bottom: 16px;">
                Connect with verified local home tutors or 1-on-1 online mentors specializing in <?= htmlspecialchars($resource['class_number']) ?>.
            </p>
            <a href="tutor.php" class="btn btn-primary" style="width: 100%; font-size: 0.85rem;">
                Find <?= htmlspecialchars($resource['subject_name'] ?? '') ?> Tutors →
            </a>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm);">
            <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--charcoal); margin-bottom: 12px;">Related Study Notes</h4>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach($relatedResources as $rel): ?>
                    <div style="border-bottom: 1px solid #F1F5F9; padding-bottom: 10px;">
                        <a href="resource-detail.php?slug=<?= urlencode($rel['slug']) ?>" style="font-size: 0.88rem; font-weight: 600; color: var(--charcoal); display: block; line-height: 1.4;">
                            <?= htmlspecialchars($rel['title']) ?>
                        </a>
                        <span style="font-size: 0.75rem; color: var(--slate-muted);"><?= htmlspecialchars($rel['class_number']) ?> • 👁️ <?= number_format((int) $rel['views_count']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
