</main>

    <?php
    $base = '';
    if (isset($GLOBALS['base'])) {
        $base = $GLOBALS['base'];
    }
    $nonce = '';
    if (isset($GLOBALS['csp_nonce'])) {
        $nonce = $GLOBALS['csp_nonce'];
    }
    $customFooterOutput = '';
    if (isset($GLOBALS['seo_custom_footer_rendered'])) {
        $customFooterOutput = (string) $GLOBALS['seo_custom_footer_rendered'];
    }
    ?>

    <footer class="site-footer bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <p class="h5 fw-bold mb-3"><span class="text-white">Gudang</span><span class="text-danger">PC</span></p>
                    <p class="small">GudangPC adalah situs perbandingan harga PC dan gadget terlengkap di Indonesia. Temukan harga terbaik dari Tokopedia, Shopee, TikTok Shop, dan Lazada.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="text-light" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <p class="h6 fw-bold mb-3">Kategori Populer</p>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/laptops-tablets">Laptops & Tablets</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/pc-components">PC Components</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/desktop-and-complete-systems">Desktop & AIO</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/mobile-phones">Mobile Phones</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/monitors-and-displays">Monitor</a></li>
                    </ul>
                </div>

                <div class="col-md-3 mb-4">
                    <p class="h6 fw-bold mb-3">Informasi</p>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/about">Tentang Kami</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/how-it-works">Cara Kerja</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/contact">Hubungi Kami</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/artikel">Artikel</a></li>
                    </ul>
                </div>

                <div class="col-md-3 mb-4">
                    <p class="h6 fw-bold mb-3">Legal &amp; Pengungkapan</p>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/privacy">Kebijakan Privasi</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/terms">Syarat &amp; Ketentuan</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/disclosure">Pengungkapan Afiliasi</a></li>
                    </ul>
                    <p class="h6 fw-bold mb-3">Sitemap</p>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/sitemap.xml" target="_blank">Sitemap</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/sitemap-articles.xml" target="_blank">Articles Sitemap</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/sitemap-search.xml" target="_blank">Search Sitemap</a></li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary">

            <div class="text-center small">
                <p class="mb-1">&copy; <?= date('Y') ?> GudangPC. Hak cipta dilindungi.</p>
                <p class="text-white-50 mb-0">GudangPC mungkin menerima komisi dari pembelian yang dilakukan melalui link di situs ini. Harga dan ketersediaan produk dapat berubah sewaktu-waktu.</p>
            </div>
        </div>
    </footer>

    <?php if (!isset($loadSummernote)) { $loadSummernote = false; } ?>
    <script src="<?= $base ?>/assets/js/frontend.js?v=1.0.2" defer></script>
    <?php if ($loadSummernote): ?>
    <script src="<?= $base ?>/assets/js/jquery.min.js?v=1.0.2" defer nonce="<?= $nonce ?>"></script>
    <?php endif; ?>
    <script src="<?= $base ?>/assets/js/bootstrap.bundle.min.js?v=1.0.2" defer nonce="<?= $nonce ?>"></script>
    <?php if ($loadSummernote): ?>
    <script src="<?= $base ?>/assets/js/summernote-bs5.min.js?v=1.0.2" defer nonce="<?= $nonce ?>"></script>
    <?php endif; ?>
    <?php if ($customFooterOutput !== ''): ?>
    <?php /* Admin-authored footer snippet from seo_meta, printed raw on purpose. */ ?>
    <?= $customFooterOutput ?>
    <?php endif; ?>
</body>
</html>