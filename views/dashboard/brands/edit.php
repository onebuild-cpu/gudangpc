<?php
$base = '';
if (isset($GLOBALS['base'])) {
    $base = $GLOBALS['base'];
}
$nonce = '';
if (isset($GLOBALS['csp_nonce'])) {
    $nonce = $GLOBALS['csp_nonce'];
}
// Set a default page title only if the controller did not provide one
if (!isset($pageTitle)) {
    $pageTitle = 'Edit Brand';
}

// Set a default meta description only if the controller did not provide one
if (!isset($metaDescription)) {
    $metaDescription = 'Edit a product brand';
}

if (!isset($error)) {
    $error = '';
}

$nameValue = '';
if (isset($old['name'])) {
    $nameValue = $old['name'];
}

$slugValue = '';
if (isset($old['slug'])) {
    $slugValue = $old['slug'];
}

$websiteUrlValue = '';
if (isset($old['website_url'])) {
    $websiteUrlValue = $old['website_url'];
}

$descriptionValue = '';
if (isset($old['description'])) {
    $descriptionValue = $old['description'];
}

$statusValue = 'draft';
if (isset($old['status'])) {
    $statusValue = $old['status'];
}

if (!isset($seoMeta)) {
    $seoMeta = [];
}
if (!is_array($seoMeta)) {
    $seoMeta = [];
}

$seoTitleValue = '';
if (isset($old['seo_title'])) {
    $seoTitleValue = (string) $old['seo_title'];
} elseif (isset($seoMeta['seo_title'])) {
    $seoTitleValue = (string) $seoMeta['seo_title'];
}

$seoDescriptionValue = '';
if (isset($old['seo_description'])) {
    $seoDescriptionValue = (string) $old['seo_description'];
} elseif (isset($seoMeta['seo_description'])) {
    $seoDescriptionValue = (string) $seoMeta['seo_description'];
}

$canonicalUrlValue = '';
if (isset($old['canonical_url'])) {
    $canonicalUrlValue = (string) $old['canonical_url'];
} elseif (isset($seoMeta['canonical_url'])) {
    $canonicalUrlValue = (string) $seoMeta['canonical_url'];
}

$robotsTagValue = 'index, follow';
if (isset($old['robots_tag']) && $old['robots_tag'] !== '') {
    $robotsTagValue = (string) $old['robots_tag'];
} elseif (isset($seoMeta['robots_tag']) && $seoMeta['robots_tag'] !== '') {
    $robotsTagValue = (string) $seoMeta['robots_tag'];
}

$ogDescriptionValue = '';
if (isset($old['og_description'])) {
    $ogDescriptionValue = (string) $old['og_description'];
} elseif (isset($seoMeta['og_description'])) {
    $ogDescriptionValue = (string) $seoMeta['og_description'];
}

$twitterDescriptionValue = '';
if (isset($old['twitter_description'])) {
    $twitterDescriptionValue = (string) $old['twitter_description'];
} elseif (isset($seoMeta['twitter_description'])) {
    $twitterDescriptionValue = (string) $seoMeta['twitter_description'];
}

$schemaMarkupValue = '';
if (isset($old['schema_markup'])) {
    $schemaMarkupValue = (string) $old['schema_markup'];
} elseif (isset($seoMeta['schema_markup'])) {
    $schemaMarkupValue = (string) $seoMeta['schema_markup'];
}

$customHeadTagsValue = '';
if (isset($old['custom_head_tags'])) {
    $customHeadTagsValue = (string) $old['custom_head_tags'];
} elseif (isset($seoMeta['custom_head_tags'])) {
    $customHeadTagsValue = (string) $seoMeta['custom_head_tags'];
}

$customBodyValue = '';
if (isset($old['custom_body'])) {
    $customBodyValue = (string) $old['custom_body'];
} elseif (isset($seoMeta['custom_body'])) {
    $customBodyValue = (string) $seoMeta['custom_body'];
}

$customFooterValue = '';
if (isset($old['custom_footer'])) {
    $customFooterValue = (string) $old['custom_footer'];
} elseif (isset($seoMeta['custom_footer'])) {
    $customFooterValue = (string) $seoMeta['custom_footer'];
}

$logoValue = '';
if (isset($brand['logo'])) {
    $logoValue = (string) $brand['logo'];
}

$logoPreviewAlt = '';
if (isset($brand['name'])) {
    $logoPreviewAlt = (string) $brand['name'];
}

$statusDraftSelected = '';
$statusPublishedSelected = '';
if ($statusValue === 'published') {
    $statusPublishedSelected = 'selected';
} else {
    $statusDraftSelected = 'selected';
}

$robotsIndexFollowSelected = '';
$robotsNoindexFollowSelected = '';
$robotsIndexNofollowSelected = '';
$robotsNoindexNofollowSelected = '';
if ($robotsTagValue === 'noindex, follow') {
    $robotsNoindexFollowSelected = 'selected';
} elseif ($robotsTagValue === 'index, nofollow') {
    $robotsIndexNofollowSelected = 'selected';
} elseif ($robotsTagValue === 'noindex, nofollow') {
    $robotsNoindexNofollowSelected = 'selected';
} else {
    $robotsIndexFollowSelected = 'selected';
}
?>
<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>
<link rel="stylesheet" href="<?= $base ?>/assets/css/dashboard.css" nonce="<?= $nonce ?>">

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/../_sidebar.php'; ?>

        <!-- Main content -->
        <section class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Brand</h1>
                <a class="btn btn-outline-secondary" href="<?= $base ?>/dashboard/brands">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars((string) $error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="<?= $base ?>/dashboard/brands/<?= (int) $brand['id'] ?>/update" enctype="multipart/form-data" novalidate>
                        <?= \App\Core\CsrfProtection::getHiddenInput() ?>

                        <ul class="nav nav-tabs" id="brandTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">General</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab" aria-controls="seo" aria-selected="false">SEO &amp; Meta</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="brandTabsContent">
                            <div class="tab-pane fade show active pt-3" id="general" role="tabpanel" aria-labelledby="general-tab">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Brand Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars((string) $nameValue) ?>" maxlength="100" required>
                                    <div class="form-text">Required. Maximum 100 characters.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="<?= htmlspecialchars((string) $slugValue) ?>" maxlength="120">
                                    <div class="form-text">Lowercase letters, numbers and dashes.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="website_url" class="form-label">Website URL</label>
                                    <input type="url" class="form-control" id="website_url" name="website_url" value="<?= htmlspecialchars((string) $websiteUrlValue) ?>" maxlength="255" placeholder="https://example.com">
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control summernote" id="description" name="description" rows="5"><?= htmlspecialchars((string) $descriptionValue) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="logo" class="form-label">Logo Upload</label>
                                    <?php if ($logoValue !== ''): ?>
                                        <div class="mb-2">
                                            <img src="<?= $base . htmlspecialchars((string) $logoValue) ?>" alt="<?= htmlspecialchars((string) $logoPreviewAlt) ?>" class="img-thumbnail" width="100" height="100">
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" class="form-control" id="logo" name="logo" accept="image/jpeg,image/png,image/gif,image/webp">
                                    <div class="form-text">Leave empty to keep the current logo.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="draft" <?= $statusDraftSelected ?>>Draft</option>
                                        <option value="published" <?= $statusPublishedSelected ?>>Published</option>
                                    </select>
                                </div>
                            </div>

                            <div class="tab-pane fade pt-3" id="seo" role="tabpanel" aria-labelledby="seo-tab">
                                <div class="mb-3">
                                    <label for="seo_title" class="form-label">SEO Title (Browser Title)</label>
                                    <input type="text" class="form-control" id="seo_title" name="seo_title" value="<?= htmlspecialchars((string) $seoTitleValue) ?>" maxlength="255">
                                </div>

                                <div class="mb-3">
                                    <label for="seo_description" class="form-label">Meta Description (Shown in Google search)</label>
                                    <textarea class="form-control" id="seo_description" name="seo_description" rows="4"><?= htmlspecialchars((string) $seoDescriptionValue) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="canonical_url" class="form-label">Canonical URL</label>
                                    <input type="url" class="form-control" id="canonical_url" name="canonical_url" value="<?= htmlspecialchars((string) $canonicalUrlValue) ?>" maxlength="255" placeholder="Leave empty to use the page's own URL. Only enter a full URL (https://...) to override.">
                                </div>

                                <div class="mb-3">
                                    <label for="robots_tag" class="form-label">Robots Tag</label>
                                    <select class="form-select" id="robots_tag" name="robots_tag">
                                        <option value="index, follow" <?= $robotsIndexFollowSelected ?>>index, follow</option>
                                        <option value="noindex, follow" <?= $robotsNoindexFollowSelected ?>>noindex, follow</option>
                                        <option value="index, nofollow" <?= $robotsIndexNofollowSelected ?>>index, nofollow</option>
                                        <option value="noindex, nofollow" <?= $robotsNoindexNofollowSelected ?>>noindex, nofollow</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="og_description" class="form-label">OG Description</label>
                                    <textarea class="form-control" id="og_description" name="og_description" rows="3"><?= htmlspecialchars((string) $ogDescriptionValue) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="twitter_description" class="form-label">Twitter Description</label>
                                    <textarea class="form-control" id="twitter_description" name="twitter_description" rows="3"><?= htmlspecialchars((string) $twitterDescriptionValue) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="schema_markup" class="form-label">Schema Markup</label>
                                    <textarea class="form-control" id="schema_markup" name="schema_markup" rows="6" placeholder="Paste JSON-LD here"><?= htmlspecialchars((string) $schemaMarkupValue) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="custom_head_tags" class="form-label">Custom Head Tags (Advanced)</label>
                                    <textarea class="form-control" id="custom_head_tags" name="custom_head_tags" rows="4"><?= htmlspecialchars((string) $customHeadTagsValue) ?></textarea>
                                    <div class="form-text">Paste custom tracking codes (GTM, GA, hreflang) here. They will be injected into the &lt;head&gt; of this specific brand page.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="custom_body" class="form-label">Custom Body Tags (Advanced)</label>
                                    <textarea class="form-control" id="custom_body" name="custom_body" rows="4"><?= htmlspecialchars((string) $customBodyValue) ?></textarea>
                                    <div class="form-text">Paste custom tags (for example GTM noscript) here. They will be injected at the start of the &lt;body&gt; of this specific brand page.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="custom_footer" class="form-label">Custom Footer Tags (Advanced)</label>
                                    <textarea class="form-control" id="custom_footer" name="custom_footer" rows="4"><?= htmlspecialchars((string) $customFooterValue) ?></textarea>
                                    <div class="form-text">Paste custom tags here. They will be injected before the closing &lt;/body&gt; of this specific brand page.</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a class="btn btn-secondary" href="<?= $base ?>/dashboard/brands">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
<script nonce="<?= $nonce ?>">
window.addEventListener('load', function() {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.summernote !== 'undefined') {
        jQuery('#description').summernote({
            height: 250,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    }
});
</script>
