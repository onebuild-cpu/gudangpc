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

// Load global SEO Defaults from the settings table (including Schema Markup)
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
                'SELECT setting_key, setting_value FROM settings WHERE setting_key IN (?, ?, ?, ?, ?)'
            );
            $settingsStmt->execute([
                'default_schema_markup',
                'schema_markup',
                'default_custom_head',
                'default_custom_body',
                'default_custom_footer'
            ]);
            $settingsRows = $settingsStmt->fetchAll(\PDO::FETCH_ASSOC);

            $fetchedDefaults = [
                'schema_markup' => '',
                'custom_head_tags' => '',
                'custom_body' => '',
                'custom_footer' => '',
            ];
            foreach ($settingsRows as $settingsRow) {
                $settingKey = (string) $settingsRow['setting_key'];
                $settingValue = (string) $settingsRow['setting_value'];
                if ($settingKey === 'default_schema_markup' || $settingKey === 'schema_markup') {
                    if ($settingValue !== '') {
                        $fetchedDefaults['schema_markup'] = $settingValue;
                    }
                } elseif ($settingKey === 'default_custom_head') {
                    $fetchedDefaults['custom_head_tags'] = $settingValue;
                } elseif ($settingKey === 'default_custom_body') {
                    $fetchedDefaults['custom_body'] = $settingValue;
                } elseif ($settingKey === 'default_custom_footer') {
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

// Resolve Schema Markup: Global SEO Default + Per-Page SEO Override
$defaultSchemaMarkupValue = '';
if ($seoDefaults !== null && isset($seoDefaults['schema_markup']) && $seoDefaults['schema_markup'] !== '') {
    $defaultSchemaMarkupValue = \App\Core\Seo::cleanJsonLd((string) $seoDefaults['schema_markup']);
}

$pageSchemaMarkupValue = '';
if ($seo !== null && isset($seo['schema_markup']) && $seo['schema_markup'] !== '') {
    $pageSchemaMarkupValue = \App\Core\Seo::cleanJsonLd((string) $seo['schema_markup']);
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

// Defer a Google Tag Manager snippet injected through custom head tags so it
// does not compete with the largest contentful paint. The dataLayer is created
// immediately, GTM loads on first interaction or 2500 ms after window load.
$deferredGtmId = '';
if ($seoCustomHeadTagsValue !== '') {
    if (preg_match('/GTM-[A-Z0-9]+/', $seoCustomHeadTagsValue, $gtmIdMatches) === 1) {
        $deferredGtmId = $gtmIdMatches[0];
        $filteredHeadTags = preg_replace_callback(
            '~<script\b[^>]*>.*?</script>~is',
            function (array $scriptMatch) {
                $scriptHtml = $scriptMatch[0];
                $isGtmScript = false;
                if (strpos($scriptHtml, 'googletagmanager.com/gtm.js') !== false) {
                    $isGtmScript = true;
                }
                if (strpos($scriptHtml, 'gtm.start') !== false) {
                    $isGtmScript = true;
                }
                if ($isGtmScript) {
                    return '';
                }
                return $scriptHtml;
            },
            $seoCustomHeadTagsValue
        );
        if ($filteredHeadTags !== null) {
            $seoCustomHeadTagsValue = $filteredHeadTags;
        }
    }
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

    <?php if ($defaultSchemaMarkupValue !== ''): ?>
    <?php /* Global Organization/WebSite JSON-LD from SEO Defaults */ ?>
    <script type="application/ld+json" nonce="<?= $nonce ?>"><?= $defaultSchemaMarkupValue ?></script>
    <?php endif; ?>

    <?php if ($pageSchemaMarkupValue !== ''): ?>
    <?php /* Per-page JSON-LD from SEO settings overrides auto-generated entity schema */ ?>
    <script type="application/ld+json" nonce="<?= $nonce ?>"><?= $pageSchemaMarkupValue ?></script>
    <?php else: ?>
    <?php foreach ($jsonLd as $jsonLdString): ?>
    <?php /* Auto-generated JSON-LD from controller (used only when no per-page schema is set) */ ?>
    <script type="application/ld+json" nonce="<?= $nonce ?>"><?= $jsonLdString ?></script>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($seoCustomHeadTagsValue !== ''): ?>
    <?php /* Admin-authored head tags from seo_meta, printed raw on purpose. */ ?>
    <?= $seoCustomHeadTagsValue ?>
    <?php endif; ?>

    <?php if ($deferredGtmId !== ''): ?>
    <script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
        (function () {
            window.dataLayer = window.dataLayer || [];
            var gtmLoaded = false;
            function loadGtm() {
                if (gtmLoaded) {
                    return;
                }
                gtmLoaded = true;
                window.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
                var firstScript = document.getElementsByTagName('script')[0];
                var gtmScript = document.createElement('script');
                gtmScript.async = true;
                gtmScript.src = 'https://www.googletagmanager.com/gtm.js?id=<?= $deferredGtmId ?>';
                if (firstScript && firstScript.parentNode) {
                    firstScript.parentNode.insertBefore(gtmScript, firstScript);
                } else {
                    document.head.appendChild(gtmScript);
                }
            }

            var isGtmPreview = window.location.search.indexOf('gtm_debug=') !== -1 ||
                (typeof window.name === 'string' && window.name.indexOf('gtm_debug') !== -1) ||
                (document.referrer && document.referrer.indexOf('tagassistant.google.com') !== -1);

            if (isGtmPreview) {
                loadGtm();
                return;
            }

            var gtmEvents = ['scroll', 'touchstart', 'mousemove', 'keydown'];
            function triggerGtm() {
                loadGtm();
                for (var i = 0; i < gtmEvents.length; i++) {
                    window.removeEventListener(gtmEvents[i], triggerGtm);
                }
            }
            for (var i = 0; i < gtmEvents.length; i++) {
                window.addEventListener(gtmEvents[i], triggerGtm, {passive: true});
            }
            window.addEventListener('load', function () {
                window.setTimeout(loadGtm, 2500);
            });
        })();
    </script>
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

    <?php if (!$isDashboardLayout): ?>
    <style nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>">
@font-face{font-family:'Figtree';src:url('<?= $base ?>/assets/fonts/Figtree-Regular.woff2') format('woff2');font-weight:400;font-style:normal;font-display:swap}
@font-face{font-family:'Figtree';src:url('<?= $base ?>/assets/fonts/Figtree-Bold.woff2') format('woff2');font-weight:600 700;font-style:normal;font-display:swap}
@font-face{font-family:'Poppins';src:url('<?= $base ?>/assets/fonts/Poppins-Black.woff2') format('woff2');font-weight:700 900;font-style:normal;font-display:swap}
*,*::before,*::after{box-sizing:border-box}
html{-webkit-text-size-adjust:100%}
html,body{margin:0;padding:0;overflow-x:clip}
body{font-family:'Figtree',system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;font-size:1rem;font-weight:400;line-height:1.5;color:#212529;background-color:#fff}
h1,h2{margin-top:0;margin-bottom:.5rem;font-weight:500;line-height:1.2}
h1{font-size:2.5rem}
h2{font-size:2rem}
img{vertical-align:middle}
.container{width:100%;max-width:1280px;margin-right:auto;margin-left:auto;padding-right:.75rem;padding-left:.75rem}
.navbar{position:relative;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;padding:.5rem 0}
.navbar>.container{display:flex;flex-wrap:inherit;align-items:center;justify-content:space-between}
.navbar-brand{padding-top:.3125rem;padding-bottom:.3125rem;margin-right:1rem;font-size:1.25rem;text-decoration:none;white-space:nowrap}
.navbar-toggler{padding:.25rem .75rem;font-size:1.25rem;line-height:1;background-color:transparent;border:1px solid rgba(0,0,0,.15);border-radius:.375rem}
.navbar-toggler-icon{display:inline-block;width:1.5em;height:1.5em;vertical-align:middle;background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2833,37,41,0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:center;background-size:100%}
.collapse:not(.show){display:none}
.navbar-collapse{flex-grow:1;flex-basis:100%;align-items:center}
.navbar-nav{display:flex;flex-direction:column;padding-left:0;margin-bottom:0;list-style:none}
.nav-link{display:block;padding:.5rem 0;text-decoration:none;color:rgba(33,37,41,.65)}
.d-flex{display:flex!important}
.align-items-center{align-items:center!important}
.me-2{margin-right:.5rem!important}
.ms-auto{margin-left:auto!important}
.mx-auto{margin-right:auto!important;margin-left:auto!important}
.my-2{margin-top:.5rem!important;margin-bottom:.5rem!important}
.d-none{display:none!important}
@media (min-width:768px){.d-md-inline{display:inline!important}}
@media (min-width:992px){.navbar-expand-lg{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-lg .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-lg .navbar-toggler{display:none}.navbar-expand-lg .navbar-nav{flex-direction:row}.my-lg-0{margin-top:0!important;margin-bottom:0!important}}
.parallax-hero{position:relative;width:auto;height:auto;aspect-ratio:2576/1438;min-height:calc(100vh - 86px);overflow:hidden;background-color:#fff}
.parallax-layer{position:absolute;top:0;left:0;width:100%;max-width:100%;height:118%;display:flex;justify-content:center;align-items:center;will-change:transform;pointer-events:none;overflow:hidden;-webkit-mask-image:linear-gradient(to bottom,#000 68%,rgba(0,0,0,.6) 82%,transparent 96%);mask-image:linear-gradient(to bottom,#000 68%,rgba(0,0,0,.6) 82%,transparent 96%)}
.parallax-layer picture{display:block;width:100%;height:100%}
.parallax-layer img{width:100%;height:100%;object-fit:cover;object-position:center top}
.layer-1{z-index:1}
.brand-container{position:absolute;top:40%;left:50%;transform:translate(-50%,-20%);text-align:center;z-index:3;width:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;text-shadow:0 0 18px rgba(255,255,255,.9)}
.brand-display{display:inline-block;font-family:'Poppins',sans-serif;font-size:clamp(3rem,8vw,6rem);font-weight:900;color:#000;letter-spacing:-2px;line-height:1.3;margin:0;padding:0}
.brand-display .red{color:#e60012}
.hero-tagline{font-size:1.275rem;font-weight:500}
@media (max-width:980px){.brand-container{top:50%;transform:translate(-50%,-50%);padding:0 16px}.parallax-hero{aspect-ratio:1438/2576;min-height:calc(100vh - 75px);min-height:calc(100svh - 75px)}.parallax-layer{-webkit-mask-image:linear-gradient(to bottom,#000 62%,rgba(0,0,0,.55) 78%,transparent 93%);mask-image:linear-gradient(to bottom,#000 62%,rgba(0,0,0,.55) 78%,transparent 93%)}}
@media (max-width:640px){.brand-container h1{font-size:1.5rem;line-height:1.2}.brand-container h2{font-size:.95rem;line-height:1.3}}
    </style>
    <?php endif; ?>

    <?php if ($loadSummernote): ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/summernote-bs5.min.css?v=1.0.2" nonce="<?= $nonce ?>">
    <?php endif; ?>
    <?php if ($isDashboardLayout): ?>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/bootstrap.min.css?v=1.0.2">
    <link rel="stylesheet" href="<?= $base ?>/assets/css/frontend.css?v=1.0.6">
    <?php else: ?>
    <link rel="preload" href="<?= $base ?>/assets/css/bootstrap.public.min.css?v=1.0.0" as="style" data-async-style>
    <noscript><link rel="stylesheet" href="<?= $base ?>/assets/css/bootstrap.public.min.css?v=1.0.0"></noscript>
    <link rel="preload" href="<?= $base ?>/assets/css/frontend.css?v=1.0.6" as="style" data-async-style>
    <noscript><link rel="stylesheet" href="<?= $base ?>/assets/css/frontend.css?v=1.0.6"></noscript>
    <?php endif; ?>
    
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