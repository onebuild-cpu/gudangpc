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
    $pageTitle = 'GudangPC';
}

// Set a default meta description only if the controller did not provide one
if (!isset($metaDescription)) {
     $metaDescription = 'Perbandingan harga GudangPC';
}

// Summernote is only needed on dashboard forms that use rich-text editors.
if (!isset($loadSummernote)) {
    $loadSummernote = false;
}

$documentTitle = $pageTitle . ' - GudangPC';
$titleHasBrand = false;
if (stripos($pageTitle, 'Gudang PC') !== false) {
    $titleHasBrand = true;
}
if (stripos($pageTitle, 'GudangPC') !== false) {
    $titleHasBrand = true;
}
if ($titleHasBrand) {
    $documentTitle = $pageTitle;
}

// Optional SEO variables supplied by public controllers.
if (!isset($seo)) {
    $seo = null;
}
if (!is_array($seo)) {
    $seo = null;
}

// Load global SEO Defaults from the settings table
$seoDefaults = null;
if (isset($GLOBALS['seo_defaults']) && is_array($GLOBALS['seo_defaults'])) {
    $seoDefaults = $GLOBALS['seo_defaults'];
} else {
    $layoutPdo = null;
    if (isset($pdo) && $pdo instanceof \PDO) {
        $layoutPdo = $pdo;
    } elseif (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof \PDO) {
        $layoutPdo = $GLOBALS['pdo'];
    }

    if ($layoutPdo !== null) {
        try {
            $settingsStmt = $layoutPdo->prepare(
                'SELECT setting_key, setting_value FROM settings WHERE setting_key IN (?, ?, ?)'
            );
            $settingsStmt->execute(['default_custom_head', 'default_custom_body', 'default_custom_footer']);
            $settingsRows = $settingsStmt->fetchAll(\PDO::FETCH_ASSOC);

            $fetchedDefaults = [
                'custom_head_tags' => '',
                'custom_body' => '',
                'custom_footer' => '',
            ];
            foreach ($settingsRows as $settingsRow) {
                $settingValue = (string) $settingsRow['setting_value'];
                if ($settingsRow['setting_key'] === 'default_custom_head') {
                    $fetchedDefaults['custom_head_tags'] = $settingValue;
                } elseif ($settingsRow['setting_key'] === 'default_custom_body') {
                    $fetchedDefaults['custom_body'] = $settingValue;
                } elseif ($settingsRow['setting_key'] === 'default_custom_footer') {
                    $fetchedDefaults['custom_footer'] = $settingValue;
                }
            }

            $seoDefaults = $fetchedDefaults;
            $GLOBALS['seo_defaults'] = $fetchedDefaults;
        } catch (\Throwable $e) {
            error_log('SEO defaults load failed: ' . $e->getMessage());
            $seoDefaults = null;
        }
    }
}

if (!isset($canonicalUrl)) {
    $canonicalUrl = '';
}
if (!isset($ogImage)) {
    $ogImage = '';
}
if (!isset($ogType)) {
    $ogType = 'website';
}
if (!isset($robotsOverride)) {
    $robotsOverride = '';
}
if (!isset($jsonLd)) {
    $jsonLd = [];
}

$robotsValue = 'index, follow';
if ($seoDefaults !== null && isset($seoDefaults['robots_tag']) && $seoDefaults['robots_tag'] !== '') {
    $robotsValue = (string) $seoDefaults['robots_tag'];
}
if ($seo !== null) {
    if (isset($seo['robots_tag']) && $seo['robots_tag'] !== '') {
        $robotsValue = (string) $seo['robots_tag'];
    }
}
if ($robotsOverride !== '') {
    $robotsValue = $robotsOverride;
}

$ogTitleValue = (string) $pageTitle;
$seoOgDescriptionValue = (string) $metaDescription;
$twitterTitleValue = '';
$seoTwitterDescriptionValue = '';
$ogImageValue = '';

if ($seoDefaults !== null && isset($seoDefaults['og_image']) && $seoDefaults['og_image'] !== '') {
    $ogImageValue = (string) $seoDefaults['og_image'];
    if (preg_match('~^https?://~i', $ogImageValue) !== 1) {
        $ogImageValue = \App\Core\Seo::absoluteUrl($ogImageValue);
    }
}

if ($seo !== null) {
    if (isset($seo['seo_title']) && $seo['seo_title'] !== '') {
        $ogTitleValue = (string) $seo['seo_title'];
    }
    if (isset($seo['og_title']) && $seo['og_title'] !== '') {
        $ogTitleValue = (string) $seo['og_title'];
    }
    if (isset($seo['seo_description']) && $seo['seo_description'] !== '') {
        $seoOgDescriptionValue = (string) $seo['seo_description'];
    }
    if (isset($seo['og_description']) && $seo['og_description'] !== '') {
        $seoOgDescriptionValue = (string) $seo['og_description'];
    }
    if (isset($seo['twitter_title']) && $seo['twitter_title'] !== '') {
        $twitterTitleValue = (string) $seo['twitter_title'];
    }
    if (isset($seo['twitter_description']) && $seo['twitter_description'] !== '') {
        $seoTwitterDescriptionValue = (string) $seo['twitter_description'];
    }
    if (isset($seo['og_image']) && $seo['og_image'] !== '') {
        $ogImageValue = (string) $seo['og_image'];
        if (preg_match('~^https?://~i', $ogImageValue) !== 1) {
            $ogImageValue = \App\Core\Seo::absoluteUrl($ogImageValue);
        }
    }
}

if ($ogImageValue === '') {
    $ogImageValue = (string) $ogImage;
}

if ($twitterTitleValue === '') {
    $twitterTitleValue = $ogTitleValue;
}
if ($seoTwitterDescriptionValue === '') {
    $seoTwitterDescriptionValue = $seoOgDescriptionValue;
}

$twitterCardValue = 'summary';
if ($ogImageValue !== '') {
    $twitterCardValue = 'summary_large_image';
}

$seoSchemaMarkupValue = '';
if ($seo !== null) {
    if (isset($seo['schema_markup']) && $seo['schema_markup'] !== '') {
        $seoSchemaMarkupValue = \App\Core\Seo::cleanJsonLd((string) $seo['schema_markup']);
    }
}

// Combine global SEO Defaults custom tags with per-page SEO custom tags and attach CSP nonce
$injectNonceToScripts = function (string $html, string $cspNonce): string {
    if ($html === '' || $cspNonce === '') {
        return $html;
    }
    $escapedNonce = htmlspecialchars($cspNonce, ENT_QUOTES, 'UTF-8');
    $updated = preg_replace(
        '/<script(?![^>]*\bnonce=)([^>]*)>/i',
        '<script nonce="' . $escapedNonce . '"$1>',
        $html
    );
    if ($updated === null) {
        return $html;
    }
    return $updated;
};

$seoCustomHeadTagsValue = '';
if ($seoDefaults !== null && isset($seoDefaults['custom_head_tags']) && $seoDefaults['custom_head_tags'] !== '') {
    $seoCustomHeadTagsValue .= $injectNonceToScripts((string) $seoDefaults['custom_head_tags'], $nonce) . "\n";
}
if ($seo !== null && isset($seo['custom_head_tags']) && $seo['custom_head_tags'] !== '') {
    $seoCustomHeadTagsValue .= $injectNonceToScripts((string) $seo['custom_head_tags'], $nonce) . "\n";
}

$seoCustomBodyValue = '';
if ($seoDefaults !== null && isset($seoDefaults['custom_body']) && $seoDefaults['custom_body'] !== '') {
    $seoCustomBodyValue .= $injectNonceToScripts((string) $seoDefaults['custom_body'], $nonce) . "\n";
}
if ($seo !== null && isset($seo['custom_body']) && $seo['custom_body'] !== '') {
    $seoCustomBodyValue .= $injectNonceToScripts((string) $seo['custom_body'], $nonce) . "\n";
}

$seoCustomFooterValue = '';
if ($seoDefaults !== null && isset($seoDefaults['custom_footer']) && $seoDefaults['custom_footer'] !== '') {
    $seoCustomFooterValue .= $injectNonceToScripts((string) $seoDefaults['custom_footer'], $nonce) . "\n";
}
if ($seo !== null && isset($seo['custom_footer']) && $seo['custom_footer'] !== '') {
    $seoCustomFooterValue .= $injectNonceToScripts((string) $seo['custom_footer'], $nonce) . "\n";
}
$GLOBALS['seo_custom_footer_rendered'] = $seoCustomFooterValue;

$isDashboardLayout = false;
if (isset($GLOBALS['requestUri'])) {
    $layoutRequestUri = (string) $GLOBALS['requestUri'];
    if (strpos($layoutRequestUri, 'dashboard') === 0) {
        $isDashboardLayout = true;
    }
}

$isHomepage = false;
if (isset($GLOBALS['requestUri']) && $GLOBALS['requestUri'] === '') {
    $isHomepage = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($documentTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
    <meta name="robots" content="<?= htmlspecialchars($robotsValue) ?>">
    <?php if ($canonicalUrl !== ''): ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">
    <?php endif; ?>

    <meta property="og:title" content="<?= htmlspecialchars($ogTitleValue) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seoOgDescriptionValue) ?>">
    <meta property="og:type" content="<?= htmlspecialchars($ogType) ?>">
    <?php if ($canonicalUrl !== ''): ?>
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="GudangPC">
    <?php if ($ogImageValue !== ''): ?>
    <meta property="og:image" content="<?= htmlspecialchars($ogImageValue) ?>">
    <?php endif; ?>

    <meta name="twitter:card" content="<?= htmlspecialchars($twitterCardValue) ?>">
    <meta name="twitter:title" content="<?= htmlspecialchars($twitterTitleValue) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seoTwitterDescriptionValue) ?>">

    <?php
    $jsonLdToPrint = [];
    foreach ($jsonLd as $jsonLdString) {
        $skipProductSchema = false;
        if ($seoSchemaMarkupValue !== '') {
            if (strpos((string) $jsonLdString, '"@type":"Product"') !== false) {
                $skipProductSchema = true;
            }
        }
        if (!$skipProductSchema) {
            $jsonLdToPrint[] = $jsonLdString;
        }
    }
    ?>
    <?php foreach ($jsonLdToPrint as $jsonLdString): ?>
    <?php /* Ready-made JSON-LD is printed raw on purpose; it is JSON generated by the application. */ ?>
    <script type="application/ld+json" nonce="<?= $nonce ?>"><?= $jsonLdString ?></script>
    <?php endforeach; ?>
    <?php if ($seoSchemaMarkupValue !== ''): ?>
    <?php /* Admin-authored JSON-LD is validated by Seo::cleanJsonLd() and replaces the generated Product schema; printed raw on purpose. */ ?>
    <script type="application/ld+json" nonce="<?= $nonce ?>"><?= $seoSchemaMarkupValue ?></script>
    <?php endif; ?>
    <?php if ($seoCustomHeadTagsValue !== ''): ?>
    <?php /* Admin-authored head tags from seo_meta, printed raw on purpose. */ ?>
    <?= $seoCustomHeadTagsValue ?>
    <?php endif; ?>

    <link rel="icon" type="image/x-icon" href="<?= $base ?>/favicon.ico"> 

    <link rel="preload" href="<?= $base ?>/assets/fonts/Poppins-Black.woff2" as="font" type="font/woff2" crossorigin>
    <?php if ($isHomepage): ?>
    <link rel="preload" href="<?= $base ?>/uploads/images/hero-layer-bottom-portrait-opt.webp" as="image" type="image/webp" media="(max-width: 980px)" fetchpriority="high">
    <link rel="preload" href="<?= $base ?>/uploads/images/hero-layer-bottom-landscape-opt.webp" as="image" type="image/webp" media="(min-width: 981px)" fetchpriority="high">
    <?php endif; ?>

    <?php if ($isDashboardLayout): ?>
    <link rel="preload" href="<?= $base ?>/assets/css/bootstrap-icons.min.css?v=1.0.2" as="style" data-async-style>
    <noscript><link rel="stylesheet" href="<?= $base ?>/assets/css/bootstrap-icons.min.css?v=1.0.2"></noscript>
    <?php else: ?>
    <link rel="preload" href="<?= $base ?>/assets/css/bootstrap-icons.public.min.css?v=1.0.0" as="style" data-async-style>
    <noscript><link rel="stylesheet" href="<?= $base ?>/assets/css/bootstrap-icons.public.min.css?v=1.0.0"></noscript>
    <?php endif; ?>
    <?php if ($loadSummernote): ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/summernote-bs5.min.css?v=1.0.2" nonce="<?= $nonce ?>">
    <?php endif; ?>
    <?php if ($isDashboardLayout): ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/bootstrap.min.css?v=1.0.2">
    <?php else: ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/bootstrap.public.min.css?v=1.0.0">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/frontend.css?v=1.0.4">
    
    <!-- CSP Nonce for inline scripts/styles -->
    <meta name="csp-nonce" content="<?= $nonce ?>">
    <meta name="csrf-token" content="<?= \App\Core\CsrfProtection::getToken() ?>">

</head>
<?php
if (!isset($bodyClass)) {
    $bodyClass = '';
}
?>
<body class="<?= htmlspecialchars($bodyClass) ?>">
<?php if ($seoCustomBodyValue !== ''): ?>
<?php /* Admin-authored body snippet from seo_meta, printed raw on purpose. */ ?>
<?= $seoCustomBodyValue ?>
<?php endif; ?>