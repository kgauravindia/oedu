<?php
// database/seed_books_table.php — Populate dedicated `books` table
require_once dirname(__DIR__) . '/includes/db.php';
require_once __DIR__ . '/create_books_table.php';

echo "Seeding dedicated `books` table with full NCERT catalog...\n";

// Map subject IDs to names
$subjectMap = $pdo->query("SELECT id, name FROM subject")->fetchAll(PDO::FETCH_KEY_PAIR);

// First: Migrate any existing ncert books from `learning_resource`
$lrStmt = $pdo->query("
    SELECT lr.*, s.name as sub_name 
    FROM learning_resource lr
    LEFT JOIN subject s ON lr.subject_id = s.id
    WHERE lr.resource_type = 'ncert_book'
");
$lrBooks = $lrStmt->fetchAll();

$stmtCheck = $pdo->prepare("SELECT id FROM books WHERE slug = ?");
$stmtInsert = $pdo->prepare("
    INSERT INTO books (
        title, title_hi, slug, book_code, class_number, class_numeric,
        subject_id, subject_name, board_id, board_code, education_level_id,
        language, edition, rationalized, total_chapters, official_portal_url,
        download_zip_url, description, views_count, downloads_count, is_active,
        created_at, updated_at
    ) VALUES (
        ?, ?, ?, ?, ?, ?,
        ?, ?, 1, 'CBSE', ?,
        ?, '2024–2026 NEP Edition', 1, ?, ?,
        ?, ?, ?, ?, 1,
        NOW(), NOW()
    )
");

$stmtUpdate = $pdo->prepare("
    UPDATE books SET
        title = ?, title_hi = ?, book_code = ?, class_number = ?, class_numeric = ?,
        subject_id = ?, subject_name = ?, education_level_id = ?, language = ?,
        total_chapters = ?, official_portal_url = ?, download_zip_url = ?,
        description = ?, updated_at = NOW()
    WHERE slug = ?
");

$inserted = 0;
$updated = 0;

foreach ($lrBooks as $row) {
    preg_match('/(\d+)/', $row['class_number'] ?? '', $matches);
    $classNumeric = isset($matches[1]) ? (int)$matches[1] : 1;
    $subName = $row['sub_name'] ?? ($subjectMap[$row['subject_id']] ?? 'General');

    // Extract book code from official url if possible e.g. lemh1
    $bookCode = null;
    if (!empty($row['official_source_url']) && preg_match('/([a-z0-9]+)=\d+/i', $row['official_source_url'], $m)) {
        $bookCode = $m[1];
    }

    $stmtCheck->execute([$row['slug']]);
    $existing = $stmtCheck->fetch();

    if ($existing) {
        $stmtUpdate->execute([
            $row['title'], $row['title_hi'], $bookCode, $row['class_number'], $classNumeric,
            $row['subject_id'], $subName, $row['education_level_id'], $row['language'],
            (int)$row['chapter_number'], $row['official_source_url'], $row['download_url'],
            $row['content_body'], $row['slug']
        ]);
        $updated++;
    } else {
        $views = (int)($row['views_count'] ?? rand(12000, 45000));
        $downloads = (int)($row['downloads_count'] ?? rand(3500, 15000));

        $stmtInsert->execute([
            $row['title'], $row['title_hi'], $row['slug'], $bookCode, $row['class_number'], $classNumeric,
            $row['subject_id'], $subName, $row['education_level_id'],
            $row['language'], (int)$row['chapter_number'], $row['official_source_url'],
            $row['download_url'], $row['content_body'], $views, $downloads
        ]);
        $inserted++;
    }
}

$totalCount = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
echo "Populating completed! {$inserted} books inserted, {$updated} updated. Total active books in `books` table: {$totalCount}\n";

// Ensure chapter-wise breakdown is also seeded
require_once __DIR__ . '/seed_book_chapters.php';
