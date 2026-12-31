<?php
// admin/extra-files.php — Detect & Remove Extra / Untracked Files on Server
require_once __DIR__ . '/auth_check.php';
requireAdmin();
require_once __DIR__ . '/git-helper.php';

$pageTitle = 'Extra & Untracked Files - Online Education Admin';
$repoDir = realpath(dirname(__DIR__));
$msg = '';
$msgType = 'success';

/**
 * Check whether a relative path is an expected local/upload file.
 */
function isExpectedLocalFile(string $relPath): bool {
    $norm = ltrim(str_replace('\\', '/', $relPath), '/');
    $exactAllowed = [
        'includes/db.php',
        'sms_log.txt',
        '.env',
        'auth.json',
        'sitemap.xml',
    ];
    if (in_array($norm, $exactAllowed, true)) {
        return true;
    }
    if (preg_match('/^sitemap-[a-z0-9\-]+\.xml$/i', $norm)) {
        return true;
    }
    if (preg_match('/^\.env\./i', $norm) || str_ends_with(strtolower($norm), '.log')) {
        return true;
    }
    // Non-PHP files inside uploads/ are expected user uploads
    if (str_starts_with($norm, 'uploads/') && !preg_match('/\.(php\d*|phtml|phar)$/i', $norm)) {
        return true;
    }
    return false;
}

/**
 * Get set of Git-tracked relative paths (forward slashes).
 */
function getTrackedFilesMap(string $repoDir): array {
    $res = runGitCommand('git ls-files', $repoDir);
    if ($res['code'] !== 0 || empty($res['output'])) {
        return [];
    }
    $map = [];
    foreach (explode("\n", $res['output']) as $line) {
        $p = trim(str_replace('\\', '/', $line));
        if ($p !== '') {
            $map[$p] = true;
        }
    }
    return $map;
}

$trackedMap = getTrackedFilesMap($repoDir);

// Handle Delete Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_file') {
    $rel = ltrim(str_replace('\\', '/', trim($_POST['file_path'] ?? '')), '/');
    $abs = realpath($repoDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel));

    if ($rel === '' || $abs === false || !str_starts_with($abs, $repoDir . DIRECTORY_SEPARATOR) || !is_file($abs)) {
        $msg = "Invalid file path or file does not exist.";
        $msgType = 'danger';
    } elseif (isset($trackedMap[$rel])) {
        $msg = "Blocked: \"{$rel}\" is a tracked repository file and cannot be deleted here.";
        $msgType = 'danger';
    } elseif (isExpectedLocalFile($rel) && !preg_match('/\.(php\d*|phtml|phar)$/i', $rel)) {
        $msg = "Blocked: \"{$rel}\" is a protected local config/upload file.";
        $msgType = 'danger';
    } else {
        if (@unlink($abs)) {
            $msg = "Deleted extra file: {$rel}";
            $msgType = 'success';
        } else {
            $msg = "Permission denied while trying to delete: {$rel}";
            $msgType = 'danger';
        }
    }
}

// Scan filesystem for extra/untracked files
$showExpected = !empty($_GET['show_expected']);
$extraFiles = [];
$expectedFiles = [];
$suspiciousCount = 0;

$ignoreDirs = ['.git', 'node_modules', 'vendor', '.agents', '.vscode', '.idea'];

$iterator = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($repoDir, FilesystemIterator::SKIP_DOTS),
        function ($current) use ($ignoreDirs) {
            if ($current->isDir() && in_array($current->getFilename(), $ignoreDirs, true)) {
                return false;
            }
            return true;
        }
    )
);

foreach ($iterator as $fileInfo) {
    if (!$fileInfo->isFile()) {
        continue;
    }
    $absPath = $fileInfo->getPathname();
    $relPath = ltrim(str_replace('\\', '/', substr($absPath, strlen($repoDir))), '/');

    if (isset($trackedMap[$relPath])) {
        continue;
    }

    $isPhpLike = (bool)preg_match('/\.(php\d*|phtml|phar|sh)$/i', $relPath);
    $inSensitiveAssetDir = (str_starts_with($relPath, 'assets/') || str_starts_with($relPath, 'uploads/'));
    $isExpected = isExpectedLocalFile($relPath);

    $entry = [
        'path' => $relPath,
        'size' => $fileInfo->getSize(),
        'mtime' => date('Y-m-d H:i:s', $fileInfo->getMTime()),
        'is_php' => $isPhpLike,
        'high_risk' => ($isPhpLike && ($inSensitiveAssetDir || !$isExpected)),
        'expected' => $isExpected
    ];

    if ($isExpected) {
        $expectedFiles[] = $entry;
        if ($showExpected) {
            $extraFiles[] = $entry;
        }
    } else {
        if ($entry['high_risk']) {
            $suspiciousCount++;
        }
        $extraFiles[] = $entry;
    }
}

usort($extraFiles, function ($a, $b) {
    if ($a['high_risk'] !== $b['high_risk']) {
        return $b['high_risk'] <=> $a['high_risk'];
    }
    return strcmp($a['path'], $b['path']);
});

// Preview modal content if requested
$previewFile = '';
$previewContent = '';
if (!empty($_GET['preview'])) {
    $rel = ltrim(str_replace('\\', '/', trim($_GET['preview'])), '/');
    $abs = realpath($repoDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel));
    if ($abs && str_starts_with($abs, $repoDir . DIRECTORY_SEPARATOR) && is_file($abs) && !isset($trackedMap[$rel])) {
        $previewFile = $rel;
        $previewContent = (string)@file_get_contents($abs, false, null, 0, 8192);
    }
}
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
                        <i class="fas fa-shield-alt text-danger me-2"></i> Extra &amp; Untracked Files Monitor
                    </h4>
                    <p class="text-muted small mb-0">
                        Lists files on the server that are not part of the Git repository (excluding expected local configs, sitemaps, and non-PHP uploads).
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <?php if ($showExpected): ?>
                        <a href="extra-files.php" class="btn btn-outline-dark btn-sm px-3">Hide Expected Local Files</a>
                    <?php else: ?>
                        <a href="extra-files.php?show_expected=1" class="btn btn-outline-secondary btn-sm px-3">Show Expected Files (<?= count($expectedFiles) ?>)</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="small text-muted fw-bold">Unexpected Extra Files</div>
                        <div class="fs-3 fw-bold text-dark"><?= count($extraFiles) - ($showExpected ? count($expectedFiles) : 0) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="small text-muted fw-bold">High-Risk PHP / Script Files</div>
                        <div class="fs-3 fw-bold <?= $suspiciousCount > 0 ? 'text-danger' : 'text-success' ?>"><?= $suspiciousCount ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="small text-muted fw-bold">Expected Local / Upload Files</div>
                        <div class="fs-3 fw-bold text-secondary"><?= count($expectedFiles) ?></div>
                    </div>
                </div>
            </div>

            <?php if ($previewFile !== ''): ?>
                <div class="card border-warning shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-warning-subtle d-flex justify-content-between align-items-center">
                        <strong><i class="fas fa-file-code me-2"></i>Preview: <?= htmlspecialchars($previewFile) ?></strong>
                        <a href="extra-files.php<?= $showExpected ? '?show_expected=1' : '' ?>" class="btn btn-sm btn-outline-dark">Close Preview</a>
                    </div>
                    <div class="card-body p-0">
                        <pre class="m-0 p-3 bg-dark text-light small" style="max-height: 320px; overflow: auto;"><?= htmlspecialchars($previewContent) ?></pre>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>File Path</th>
                                <th>Classification</th>
                                <th>Size</th>
                                <th>Last Modified</th>
                                <th class="text-end" style="width: 170px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($extraFiles)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-success fw-semibold">
                                        <i class="fas fa-check-circle me-2"></i>Clean! No unexpected extra files found on the server.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($extraFiles as $f): ?>
                                    <tr>
                                        <td>
                                            <code class="text-dark fw-semibold"><?= htmlspecialchars($f['path']) ?></code>
                                        </td>
                                        <td>
                                            <?php if ($f['high_risk']): ?>
                                                <span class="badge bg-danger">High Risk (Untracked Script)</span>
                                            <?php elseif ($f['expected']): ?>
                                                <span class="badge bg-secondary-subtle text-secondary">Expected Local File</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis">Untracked Extra File</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= number_format($f['size']) ?> B</td>
                                        <td><small class="text-muted"><?= htmlspecialchars($f['mtime']) ?></small></td>
                                        <td class="text-end">
                                            <a href="extra-files.php?preview=<?= urlencode($f['path']) ?><?= $showExpected ? '&show_expected=1' : '' ?>" class="btn btn-sm btn-outline-secondary" title="Preview">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if (!$f['expected']): ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Permanently delete <?= htmlspecialchars(addslashes($f['path'])) ?>?');">
                                                    <input type="hidden" name="action" value="delete_file">
                                                    <input type="hidden" name="file_path" value="<?= htmlspecialchars($f['path']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete File">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include __DIR__ . '/admin-footer.php'; ?>
