<?php
// admin/ncert.php — Manage NCERT Textbooks (`books`) & Chapters (`chapters`)
require_once __DIR__ . '/auth_check.php';
requireAdmin();

$pageTitle = 'Manage NCERT Books & Chapters - Online Education Admin';
$msg = '';
$msgType = 'success';

// Ensure tables exist
try {
    $pdo->query("SELECT 1 FROM books LIMIT 1");
    $pdo->query("SELECT 1 FROM chapters LIMIT 1");
} catch (Throwable $e) {
    @require_once dirname(__DIR__) . '/database/create_books_table.php';
    @require_once dirname(__DIR__) . '/database/create_chapters_table.php';
}

/**
 * Sync `books.total_chapters` and `books.chapters_json` from relational `chapters` table.
 */
function syncBookChaptersCache(PDO $pdo, int $bookId): void {
    $stmt = $pdo->prepare("
        SELECT chapter_number, title, title_hi, pdf_url, read_online_url
        FROM chapters
        WHERE book_id = :bid AND is_active = 1
        ORDER BY chapter_number ASC
    ");
    $stmt->execute([':bid' => $bookId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $list = [];
    foreach ($rows as $r) {
        $list[] = [
            'no' => (int)$r['chapter_number'],
            'title' => $r['title'],
            'pdf' => $r['pdf_url'],
            'read' => $r['read_online_url'] ?? ''
        ];
    }

    $json = json_encode($list, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $upd = $pdo->prepare("UPDATE books SET total_chapters = :cnt, chapters_json = :json, updated_at = NOW() WHERE id = :id");
    $upd->execute([':cnt' => count($list), ':json' => $json, ':id' => $bookId]);
}

// Fetch subjects for dropdowns
$subjects = $pdo->query("SELECT id, name, slug FROM subject ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$subjectNameById = [];
foreach ($subjects as $s) {
    $subjectNameById[(int)$s['id']] = $s['name'];
}

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete_book') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM chapters WHERE book_id = :id")->execute([':id' => $id]);
            $pdo->prepare("DELETE FROM books WHERE id = :id")->execute([':id' => $id]);
            $msg = "Book #{$id} and its chapters were removed.";
        }
    } elseif ($action === 'save_book') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $titleHi = trim($_POST['title_hi'] ?? '');
        $bookCode = strtolower(trim($_POST['book_code'] ?? ''));
        $classNumeric = max(1, min(12, (int)($_POST['class_numeric'] ?? 12)));
        $classNumber = 'Class ' . $classNumeric;
        $subjectId = (int)($_POST['subject_id'] ?? 1);
        $subjectName = $subjectNameById[$subjectId] ?? 'General';
        $language = trim($_POST['language'] ?? 'bilingual');
        $edition = trim($_POST['edition'] ?? '2024–2026 NEP Edition');
        $portalUrl = trim($_POST['official_portal_url'] ?? '');
        $zipUrl = trim($_POST['download_zip_url'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $levelId = 5;
        if ($classNumeric <= 5) {
            $levelId = 1;
        } elseif ($classNumeric <= 8) {
            $levelId = 2;
        } elseif ($classNumeric <= 10) {
            $levelId = 3;
        }

        if ($title === '' || $bookCode === '') {
            $msg = "Book title and NCERT book code are required.";
            $msgType = 'danger';
        } else {
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE books SET
                        title = :title, title_hi = :title_hi, book_code = :code,
                        class_number = :cls, class_numeric = :cls_num,
                        subject_id = :sub_id, subject_name = :sub_name, education_level_id = :lvl,
                        language = :lang, edition = :edition,
                        official_portal_url = :portal, download_zip_url = :zip,
                        description = :desc, is_active = :active, updated_at = NOW()
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':title' => $title,
                    ':title_hi' => $titleHi,
                    ':code' => $bookCode,
                    ':cls' => $classNumber,
                    ':cls_num' => $classNumeric,
                    ':sub_id' => $subjectId,
                    ':sub_name' => $subjectName,
                    ':lvl' => $levelId,
                    ':lang' => $language,
                    ':edition' => $edition,
                    ':portal' => $portalUrl,
                    ':zip' => $zipUrl,
                    ':desc' => $description,
                    ':active' => $isActive,
                    ':id' => $id
                ]);
                $msg = "Book \"{$title}\" updated successfully.";
            } else {
                $baseSlug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
                $slug = $baseSlug;
                $chk = $pdo->prepare("SELECT id FROM books WHERE slug = ?");
                $chk->execute([$slug]);
                if ($chk->fetch()) {
                    $slug = $baseSlug . '-' . $bookCode;
                }

                $stmt = $pdo->prepare("
                    INSERT INTO books (
                        title, title_hi, slug, book_code, class_number, class_numeric,
                        subject_id, subject_name, board_id, board_code, education_level_id,
                        language, edition, rationalized, total_chapters, official_portal_url,
                        download_zip_url, description, is_active, created_at, updated_at
                    ) VALUES (
                        :title, :title_hi, :slug, :code, :cls, :cls_num,
                        :sub_id, :sub_name, 1, 'CBSE', :lvl,
                        :lang, :edition, 1, 0, :portal,
                        :zip, :desc, :active, NOW(), NOW()
                    )
                ");
                $stmt->execute([
                    ':title' => $title,
                    ':title_hi' => $titleHi,
                    ':slug' => $slug,
                    ':code' => $bookCode,
                    ':cls' => $classNumber,
                    ':cls_num' => $classNumeric,
                    ':sub_id' => $subjectId,
                    ':sub_name' => $subjectName,
                    ':lvl' => $levelId,
                    ':lang' => $language,
                    ':edition' => $edition,
                    ':portal' => $portalUrl,
                    ':zip' => $zipUrl,
                    ':desc' => $description,
                    ':active' => $isActive
                ]);
                $msg = "New book \"{$title}\" added successfully.";
            }
        }
    } elseif ($action === 'save_chapter') {
        $chId = (int)($_POST['chapter_id'] ?? 0);
        $bookId = (int)($_POST['book_id'] ?? 0);
        $chNum = max(1, (int)($_POST['chapter_number'] ?? 1));
        $chTitle = trim($_POST['chapter_title'] ?? '');
        $chTitleHi = trim($_POST['chapter_title_hi'] ?? '');
        $chPdf = trim($_POST['pdf_url'] ?? '');
        $chRead = trim($_POST['read_online_url'] ?? '');
        $chActive = isset($_POST['chapter_active']) ? 1 : 0;

        if ($bookId <= 0 || $chTitle === '' || $chPdf === '') {
            $msg = "Chapter title and PDF URL are required.";
            $msgType = 'danger';
        } else {
            $bookSlug = (string)$pdo->query("SELECT slug FROM books WHERE id = " . $bookId)->fetchColumn();
            $chSlug = ($bookSlug ?: 'book-' . $bookId) . '-chapter-' . $chNum;

            if ($chId > 0) {
                $stmt = $pdo->prepare("
                    UPDATE chapters SET
                        chapter_number = :no, title = :title, title_hi = :title_hi,
                        slug = :slug, pdf_url = :pdf, read_online_url = :read,
                        is_active = :active, updated_at = NOW()
                    WHERE id = :id AND book_id = :bid
                ");
                $stmt->execute([
                    ':no' => $chNum,
                    ':title' => $chTitle,
                    ':title_hi' => $chTitleHi ?: null,
                    ':slug' => $chSlug,
                    ':pdf' => $chPdf,
                    ':read' => $chRead ?: null,
                    ':active' => $chActive,
                    ':id' => $chId,
                    ':bid' => $bookId
                ]);
                $msg = "Chapter {$chNum} updated.";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO chapters (book_id, chapter_number, title, title_hi, slug, pdf_url, read_online_url, is_active, created_at, updated_at)
                    VALUES (:bid, :no, :title, :title_hi, :slug, :pdf, :read, :active, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE
                        title = VALUES(title), title_hi = VALUES(title_hi),
                        pdf_url = VALUES(pdf_url), read_online_url = VALUES(read_online_url),
                        is_active = VALUES(is_active), updated_at = NOW()
                ");
                $stmt->execute([
                    ':bid' => $bookId,
                    ':no' => $chNum,
                    ':title' => $chTitle,
                    ':title_hi' => $chTitleHi ?: null,
                    ':slug' => $chSlug,
                    ':pdf' => $chPdf,
                    ':read' => $chRead ?: null,
                    ':active' => $chActive
                ]);
                $msg = "Chapter {$chNum} saved.";
            }
            syncBookChaptersCache($pdo, $bookId);
        }
    } elseif ($action === 'delete_chapter') {
        $chId = (int)($_POST['chapter_id'] ?? 0);
        $bookId = (int)($_POST['book_id'] ?? 0);
        if ($chId > 0 && $bookId > 0) {
            $pdo->prepare("DELETE FROM chapters WHERE id = :id AND book_id = :bid")->execute([':id' => $chId, ':bid' => $bookId]);
            syncBookChaptersCache($pdo, $bookId);
            $msg = "Chapter removed.";
        }
    }
}

// Check if managing chapters for a specific book
$manageBookId = (int)($_GET['book_id'] ?? 0);
$managedBook = null;
$managedChapters = [];

if ($manageBookId > 0) {
    $bStmt = $pdo->prepare("SELECT * FROM books WHERE id = :id LIMIT 1");
    $bStmt->execute([':id' => $manageBookId]);
    $managedBook = $bStmt->fetch(PDO::FETCH_ASSOC);
    if ($managedBook) {
        $cStmt = $pdo->prepare("SELECT * FROM chapters WHERE book_id = :bid ORDER BY chapter_number ASC");
        $cStmt->execute([':bid' => $manageBookId]);
        $managedChapters = $cStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Filters & Pagination for Books list
$search = trim($_GET['q'] ?? '');
$filterClass = trim($_GET['class'] ?? '');
$filterSubject = (int)($_GET['subject_id'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$offset = ($page - 1) * $perPage;

$where = ["1=1"];
$params = [];

if ($search !== '') {
    $where[] = "(b.title LIKE :q1 OR b.book_code LIKE :q2 OR b.subject_name LIKE :q3)";
    $params[':q1'] = "%{$search}%";
    $params[':q2'] = "%{$search}%";
    $params[':q3'] = "%{$search}%";
}
if ($filterClass !== '') {
    $where[] = "b.class_number = :cls";
    $params[':cls'] = $filterClass;
}
if ($filterSubject > 0) {
    $where[] = "b.subject_id = :sid";
    $params[':sid'] = $filterSubject;
}

$whereClause = implode(' AND ', $where);
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM books b WHERE {$whereClause}");
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));

$dataStmt = $pdo->prepare("
    SELECT b.*, (SELECT COUNT(*) FROM chapters c WHERE c.book_id = b.id AND c.is_active = 1) AS rel_chapters
    FROM books b
    WHERE {$whereClause}
    ORDER BY b.class_numeric DESC, b.title ASC
    LIMIT {$perPage} OFFSET {$offset}
");
$dataStmt->execute($params);
$books = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

$totalAllBooks = (int)$pdo->query("SELECT COUNT(*) FROM books WHERE is_active = 1")->fetchColumn();
$totalAllChapters = (int)$pdo->query("SELECT COUNT(*) FROM chapters WHERE is_active = 1")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="admin.css" rel="stylesheet">
</head>
<body>

<div class="admin-layout">
    <?php include __DIR__ . '/admin-menu.php'; ?>

    <div style="display: flex; flex-direction: column; min-width: 0; width: 100%;">
        <?php include __DIR__ . '/admin-header.php'; ?>

        <main class="admin-main">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #0F172A;">
                        <i class="fas fa-book text-primary me-2"></i> NCERT Books &amp; Chapters
                    </h4>
                    <p class="text-muted small mb-0">
                        Active Books: <strong><?= number_format($totalAllBooks) ?></strong> &bull;
                        Relational Chapters: <strong><?= number_format($totalAllChapters) ?></strong>
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="../ncert" target="_blank" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="fas fa-external-link-alt me-1"></i> View Public Portal
                    </a>
                    <?php if ($managedBook): ?>
                        <a href="ncert.php" class="btn btn-outline-dark btn-sm px-3">
                            <i class="fas fa-arrow-left me-1"></i> All Books
                        </a>
                        <button class="btn btn-primary-custom btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#chapterModal" onclick="openAddChapterModal()">
                            <i class="fas fa-plus me-1"></i> Add Chapter
                        </button>
                    <?php else: ?>
                        <button class="btn btn-primary-custom btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#bookModal" onclick="openAddBookModal()">
                            <i class="fas fa-plus me-1"></i> Add NCERT Book
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show alert-auto-dismiss" role="alert">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($managedBook): ?>
                <!-- CHAPTER MANAGEMENT VIEW FOR SELECTED BOOK -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="badge bg-primary me-2"><?= htmlspecialchars($managedBook['class_number']) ?></span>
                            <span class="badge bg-dark me-2">Code: <?= htmlspecialchars($managedBook['book_code']) ?></span>
                            <strong style="font-size: 1.05rem;"><?= htmlspecialchars($managedBook['title']) ?></strong>
                        </div>
                        <a href="../book/<?= urlencode($managedBook['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                            Open Book Page <i class="fas fa-arrow-up-right-from-square ms-1"></i>
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">Ch #</th>
                                    <th>Chapter Title</th>
                                    <th>PDF Link</th>
                                    <th>Reader Link</th>
                                    <th>Status</th>
                                    <th class="text-end" style="width: 140px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($managedChapters)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No chapters added yet for this book.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($managedChapters as $ch): ?>
                                        <tr>
                                            <td><span class="badge bg-light text-dark border">Ch <?= (int)$ch['chapter_number'] ?></span></td>
                                            <td>
                                                <div class="fw-semibold"><?= htmlspecialchars($ch['title']) ?></div>
                                                <?php if (!empty($ch['title_hi'])): ?>
                                                    <small class="text-muted"><?= htmlspecialchars($ch['title_hi']) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= htmlspecialchars($ch['pdf_url']) ?>" target="_blank" class="small text-decoration-none">
                                                    <i class="fas fa-file-pdf text-danger me-1"></i><?= htmlspecialchars(basename($ch['pdf_url'])) ?>
                                                </a>
                                            </td>
                                            <td>
                                                <?php if (!empty($ch['read_online_url'])): ?>
                                                    <a href="<?= htmlspecialchars($ch['read_online_url']) ?>" target="_blank" class="small text-decoration-none">
                                                        Read Online ↗
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= $ch['is_active'] ? '<span class="badge bg-success-subtle text-success">Active</span>' : '<span class="badge bg-secondary-subtle text-secondary">Hidden</span>' ?>
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    onclick='openEditChapterModal(<?= json_encode($ch, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                    data-bs-toggle="modal" data-bs-target="#chapterModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete Chapter <?= (int)$ch['chapter_number'] ?>?');">
                                                    <input type="hidden" name="action" value="delete_chapter">
                                                    <input type="hidden" name="book_id" value="<?= (int)$managedBook['id'] ?>">
                                                    <input type="hidden" name="chapter_id" value="<?= (int)$ch['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <!-- FILTERS -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Search Book / Code</label>
                                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" class="form-control form-control-sm" placeholder="Title, code (e.g. aemr1), subject...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Class</label>
                                <select name="class" class="form-select form-select-sm">
                                    <option value="">All Classes (1–12)</option>
                                    <?php for ($c = 12; $c >= 1; $c--): $cLabel = "Class {$c}"; ?>
                                        <option value="<?= $cLabel ?>" <?= $filterClass === $cLabel ? 'selected' : '' ?>><?= $cLabel ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Subject</label>
                                <select name="subject_id" class="form-select form-select-sm">
                                    <option value="0">All Subjects</option>
                                    <?php foreach ($subjects as $sub): ?>
                                        <option value="<?= (int)$sub['id'] ?>" <?= $filterSubject === (int)$sub['id'] ? 'selected' : '' ?>><?= htmlspecialchars($sub['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex gap-1">
                                <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
                                <?php if ($search !== '' || $filterClass !== '' || $filterSubject > 0): ?>
                                    <a href="ncert.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- BOOKS TABLE -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Class</th>
                                    <th>Title &amp; Slug</th>
                                    <th>Subject</th>
                                    <th>Code</th>
                                    <th>Chapters</th>
                                    <th>Status</th>
                                    <th class="text-end" style="width: 190px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($books)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No NCERT books matched your filter.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($books as $b): ?>
                                        <tr>
                                            <td><span class="badge bg-primary-subtle text-primary fw-bold"><?= htmlspecialchars($b['class_number']) ?></span></td>
                                            <td>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($b['title']) ?></div>
                                                <small class="text-muted">/book/<?= htmlspecialchars($b['slug']) ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($b['subject_name']) ?></td>
                                            <td><code><?= htmlspecialchars($b['book_code']) ?></code></td>
                                            <td>
                                                <a href="ncert.php?book_id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-dark">
                                                    <i class="fas fa-list-ol me-1"></i> <?= (int)$b['rel_chapters'] ?> Chapters
                                                </a>
                                            </td>
                                            <td>
                                                <?= $b['is_active'] ? '<span class="badge bg-success-subtle text-success">Active</span>' : '<span class="badge bg-secondary-subtle text-secondary">Inactive</span>' ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="../book/<?= urlencode($b['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Public Page">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    onclick='openEditBookModal(<?= json_encode($b, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                    data-bs-toggle="modal" data-bs-target="#bookModal" title="Edit Book">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this book and all its chapters?');">
                                                    <input type="hidden" name="action" value="delete_book">
                                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Book"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                            <small class="text-muted">Page <?= $page ?> of <?= $totalPages ?> (<?= $totalRows ?> books)</small>
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $p ?>&q=<?= urlencode($search) ?>&class=<?= urlencode($filterClass) ?>&subject_id=<?= $filterSubject ?>"><?= $p ?></a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Add / Edit Book Modal -->
<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="save_book">
            <input type="hidden" name="id" id="book_id" value="0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="bookModalTitle">Add NCERT Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Book Title *</label>
                    <input type="text" name="title" id="book_title" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">NCERT Book Code *</label>
                    <input type="text" name="book_code" id="book_code" class="form-control" placeholder="e.g. aemr1" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Hindi Title</label>
                    <input type="text" name="title_hi" id="book_title_hi" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Class (1–12) *</label>
                    <select name="class_numeric" id="book_class_numeric" class="form-select">
                        <?php for ($c = 12; $c >= 1; $c--): ?>
                            <option value="<?= $c ?>">Class <?= $c ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Subject *</label>
                    <select name="subject_id" id="book_subject_id" class="form-select">
                        <?php foreach ($subjects as $sub): ?>
                            <option value="<?= (int)$sub['id'] ?>"><?= htmlspecialchars($sub['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Language</label>
                    <select name="language" id="book_language" class="form-select">
                        <option value="bilingual">Bilingual</option>
                        <option value="english">English</option>
                        <option value="hindi">Hindi</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Edition</label>
                    <input type="text" name="edition" id="book_edition" class="form-control" value="2024–2026 NEP Edition">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="book_is_active" checked>
                        <label class="form-check-label fw-semibold" for="book_is_active">Active on Portal</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Official NCERT Portal URL</label>
                    <input type="url" name="official_portal_url" id="book_portal_url" class="form-control" placeholder="https://ncert.nic.in/textbook.php?aemr1=0-9">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Complete ZIP Download URL</label>
                    <input type="url" name="download_zip_url" id="book_zip_url" class="form-control" placeholder="https://ncert.nic.in/textbook/pdf/aemr1dd.zip">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" id="book_description" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom">Save Book</button>
            </div>
        </form>
    </div>
</div>

<!-- Add / Edit Chapter Modal -->
<?php if ($managedBook): ?>
<div class="modal fade" id="chapterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="save_chapter">
            <input type="hidden" name="book_id" value="<?= (int)$managedBook['id'] ?>">
            <input type="hidden" name="chapter_id" id="chapter_id" value="0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="chapterModalTitle">Add Chapter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Chapter # *</label>
                    <input type="number" name="chapter_number" id="chapter_number" min="1" class="form-control" value="<?= count($managedChapters) + 1 ?>" required>
                </div>
                <div class="col-md-8 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="chapter_active" id="chapter_active" checked>
                        <label class="form-check-label fw-semibold" for="chapter_active">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Chapter Title *</label>
                    <input type="text" name="chapter_title" id="chapter_title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Hindi Title (Optional)</label>
                    <input type="text" name="chapter_title_hi" id="chapter_title_hi" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Direct PDF URL *</label>
                    <input type="url" name="pdf_url" id="chapter_pdf_url" class="form-control" placeholder="https://ncert.nic.in/textbook/pdf/<?= htmlspecialchars($managedBook['book_code']) ?>01.pdf" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Read Online URL</label>
                    <input type="url" name="read_online_url" id="chapter_read_url" class="form-control" placeholder="https://ncert.nic.in/textbook.php?<?= htmlspecialchars($managedBook['book_code']) ?>=1-10">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom">Save Chapter</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openAddBookModal() {
    document.getElementById('bookModalTitle').textContent = 'Add NCERT Book';
    document.getElementById('book_id').value = 0;
    document.getElementById('book_title').value = '';
    document.getElementById('book_code').value = '';
    document.getElementById('book_title_hi').value = '';
    document.getElementById('book_class_numeric').value = 12;
    document.getElementById('book_language').value = 'bilingual';
    document.getElementById('book_edition').value = '2024–2026 NEP Edition';
    document.getElementById('book_portal_url').value = '';
    document.getElementById('book_zip_url').value = '';
    document.getElementById('book_description').value = '';
    document.getElementById('book_is_active').checked = true;
}

function openEditBookModal(b) {
    document.getElementById('bookModalTitle').textContent = 'Edit NCERT Book';
    document.getElementById('book_id').value = b.id || 0;
    document.getElementById('book_title').value = b.title || '';
    document.getElementById('book_code').value = b.book_code || '';
    document.getElementById('book_title_hi').value = b.title_hi || '';
    document.getElementById('book_class_numeric').value = b.class_numeric || 12;
    document.getElementById('book_subject_id').value = b.subject_id || 1;
    document.getElementById('book_language').value = b.language || 'bilingual';
    document.getElementById('book_edition').value = b.edition || '2024–2026 NEP Edition';
    document.getElementById('book_portal_url').value = b.official_portal_url || '';
    document.getElementById('book_zip_url').value = b.download_zip_url || '';
    document.getElementById('book_description').value = b.description || '';
    document.getElementById('book_is_active').checked = (parseInt(b.is_active || 0, 10) === 1);
}

function openAddChapterModal() {
    document.getElementById('chapterModalTitle').textContent = 'Add Chapter';
    document.getElementById('chapter_id').value = 0;
    document.getElementById('chapter_title').value = '';
    document.getElementById('chapter_title_hi').value = '';
    document.getElementById('chapter_pdf_url').value = '';
    document.getElementById('chapter_read_url').value = '';
    document.getElementById('chapter_active').checked = true;
}

function openEditChapterModal(ch) {
    document.getElementById('chapterModalTitle').textContent = 'Edit Chapter #' + ch.chapter_number;
    document.getElementById('chapter_id').value = ch.id || 0;
    document.getElementById('chapter_number').value = ch.chapter_number || 1;
    document.getElementById('chapter_title').value = ch.title || '';
    document.getElementById('chapter_title_hi').value = ch.title_hi || '';
    document.getElementById('chapter_pdf_url').value = ch.pdf_url || '';
    document.getElementById('chapter_read_url').value = ch.read_online_url || '';
    document.getElementById('chapter_active').checked = (parseInt(ch.is_active || 0, 10) === 1);
}
</script>

<?php include __DIR__ . '/admin-footer.php'; ?>
