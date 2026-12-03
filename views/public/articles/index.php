<?php
$base = '';
if (isset($GLOBALS['base'])) {
    $base = $GLOBALS['base'];
}
$nonce = '';
if (isset($GLOBALS['csp_nonce'])) {
    $nonce = $GLOBALS['csp_nonce'];
}
if (!isset($pageTitle)) {
    $pageTitle = 'Artikel';
}
?>
<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-3">Artikel</h2>
            <p class="text-muted small">Baca artikel-terbaru dari Gudang PC</p>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($articles as $article): ?>
            <?php
            $titleTruncated = substr($article['title'], 0, 60);
            if (strlen($article['title']) > 60) {
                $titleTruncated .= '...';
            }
            $excerptTruncated = substr($article['excerpt'], 0, 150);
            if (strlen($article['excerpt']) > 150) {
                $excerptTruncated .= '...';
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <!-- Thumbnail -->
                    <?php if ($article['thumbnail']): ?>
                    <img src="<?= $base . $article['thumbnail'] ?>" class="card-img-top article-card-thumb" alt="<?= htmlspecialchars($article['title']) ?>">
                    <?php else: ?>
                    <img src="<?= $base ?>/assets/img/no-image.webp" class="card-img-top article-card-thumb" alt="No image">
                    <?php endif; ?>

                    <div class="card-body">
                        <small class="text-muted"><?= date('d M Y', strtotime((string) $article['created_at'])) ?></small>
                        <h5 class="card-title"><?= htmlspecialchars($titleTruncated) ?></h5>
                        <p class="card-text small text-muted line-clamp-3">
                            <?= htmlspecialchars($excerptTruncated) ?>
                        </p>
                        <a href="<?= $base ?>/artikel/<?= htmlspecialchars($article['slug']) ?>" class="btn btn-sm btn-primary w-100">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>