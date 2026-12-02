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
    $pageTitle = 'Edit Artikel';
}
?>
<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-4">
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-3" id="articleTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" aria-controls="general" aria-selected="true">General</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="seo-tab" data-bs-toggle="tab" aria-controls="seo" aria-selected="false">SEO & Meta</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="articleTabContent">
        <!-- General Tab -->
        <div class="tab-pane fade show active" id="general" role="tabpanel">
            <h2 class="fw-bold mb-3">General</h2>

            <div class="row mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold">Judul *</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($article['title']) ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold">Slug *</label>
                    <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($article['slug']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Ringkasan (Excerpt) *</label>
                <textarea name="excerpt" class="form-control" rows="3" required><?= htmlspecialchars($article['excerpt']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Isi Artikel *</label>
                <textarea name="content" class="summernote" rows="10" required><?= htmlspecialchars($article['content']) ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Thumbnail *</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    <small class="text-muted">Ukuran ideal: 800x400px. Kosongkan jika tidak mengubah. Thumbnail saat ini: <em><?= htmlspecialchars($article['thumbnail'] ? basename($article['thumbnail']) : 'tidak ada') ?></em></small>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Status *</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="status_draft" value="draft" <?= $article['status'] === 'draft' ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="status_draft">Draft</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="status_published" value="published" <?= $article['status'] === 'published' ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="status_published">Published</label>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label small fw-bold">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($article['meta_title'] ?? '') ?>">
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold">Meta Description</label>
                    <input type="text" name="meta_description" class="form-control" value="<?= htmlspecialchars($article['meta_description'] ?? '') ?>">
                </div>
            </div>
        </div>

        <!-- SEO & Meta Tab -->
        <div class="tab-pane fade" id="seo" role="tabpanel">
            <h2 class="fw-bold mb-3">SEO & Meta</h2>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control" value="<?= htmlspecialchars($article['seo_title'] ?? '') ?>" placeholder="Contoh: 10 Komponen PC Terbaik di Gudang PC">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Meta Description</label>
                    <input type="text" name="seo_description" class="form-control" value="<?= htmlspecialchars($article['seo_description'] ?? '') ?>" placeholder="Deskripsi singkat untuk hasil search engine">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Canonical URL</label>
                    <input type="text" name="canonical_url" class="form-control" value="<?= htmlspecialchars($article['canonical_url'] ?? '') ?>" placeholder="https://gudangpc.com/artikel/slug-artikel">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Robots Tag</label>
                    <select name="robots_tag" class="form-select">
                        <option value="index" <?= $article['robots_tag'] ?? 'index' === 'index' ? 'selected' : '' ?>>Index</option>
                        <option value="noindex" <?= $article['robots_tag'] ?? 'index' === 'noindex' ? 'selected' : '' ?>>Noindex</option>
                        <option value="follow" <?= $article['robots_tag'] ?? 'index' === 'follow' ? 'selected' : '' ?>>Follow</option>
                        <option value="no-follow" <?= $article['robots_tag'] ?? 'index' === 'no-follow' ? 'selected' : '' ?>>No-follow</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">OG Description</label>
                    <input type="text" name="og_description" class="form-control" value="<?= htmlspecialchars($article['og_description'] ?? '') ?>" placeholder="Deskripsi untuk Facebook/Social Media">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Twitter Description</label>
                    <input type="text" name="twitter_description" class="form-control" value="<?= htmlspecialchars($article['twitter_description'] ?? '') ?>" placeholder="Deskripsi untuk Twitter/X">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label small fw-bold">Schema Markup (JSON-LD)</label>
                    <textarea name="schema_markup" class="form-control" rows="5" placeholder='{"@context": "https://schema.org", "@type": "Article", ...}'><?= htmlspecialchars($article['schema_markup'] ?? '') ?></textarea>
                    <small class="text-muted mt-2">Paste JSON-LD schema kustom atau biarkan kosong untuk fallback otomatis.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary me-2">Perbarui Artikel</button>
    <a href="<?= $base ?>/dashboard/articles" class="btn btn-outline-secondary">Batal</a>
</div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>