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
            <h2 class="fw-bold mb-3"><?= htmlspecialchars($pageTitle) ?></h2>
            <p class="text-muted small">
                <a href="<?= $base ?>/dashboard/articles/create" class="text-primary fw-semibold">Buat Artikel Baru</a>
            </p>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <strong><?= htmlspecialchars($_SESSION['success']) ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <strong><?= htmlspecialchars($_SESSION['error']) ?></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Thumbnail</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $idx => $article): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td>
                        <?php if ($article['thumbnail']): ?>
                        <img src="<?= $base . $article['thumbnail'] ?>" alt="Thumbnail" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
<td>
                        <a href="<?= $base ?>/artikel/<?= htmlspecialchars($article['slug']) ?>" class="text-decoration-none text-primary">
                            <?= htmlspecialchars($article['title']) ?>
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-success">
                            Published
                        </span>
                    </td>
                    <td>
                    <?php 
                    $createdAt = date('d M Y', strtotime((string) $article['created_at'])); 
                    if ($createdAt) {
                        echo $createdAt;
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                    <td>
                        <a href="<?= $base ?>/dashboard/articles/edit/<?= $article['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="<?= $base ?>/dashboard/articles/delete/<?= $article['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin menghapus artikel ini?')">Hapus</a>
                        <?php 
$statusClass = 'success';
if ($article['status'] === 'published') {
    $statusClass = 'warning';
}
?>
                        <a href="<?= $base ?>/dashboard/articles/toggle/<?= $article['id'] ?>" class="btn btn-sm btn-outline-<?= $statusClass ?>">
                            <?= ucfirst($article['status']) ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>