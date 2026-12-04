<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
.brand-grid .brand-grid-item {
    flex: 0 0 33.333333%;
    width: 33.333333%;
}
@media (min-width: 992px) {
    .brand-grid .brand-grid-item { flex: 0 0 12.5%; width: 12.5%; }
}
.brand-grid-item {
    padding: 0 var(--bs-gutter-x);
}
.brand-item {
    border: none;
    border-radius: 0;
    background: transparent;
    margin-bottom: 0;
}
.brand-logo-wrapper {
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
}
.brand-logo-wrapper img {
    max-height: 36px;
    max-width: 75px;
    width: auto;
    height: auto;
    object-fit: contain;
}
.brand-name {
    font-size: 0.85rem;
    color: #333;
    text-align: center;
}
</style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://gudangpc.com/#organization",
      "name": "GudangPC",
      "alternateName": "Gudang PC",
      "url": "https://gudangpc.com/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://gudangpc.com/favicon.ico"
      },
      "description": "GudangPC adalah situs perbandingan harga komponen PC, laptop, smartphone, dan gadget terlengkap di Indonesia dari Tokopedia, Shopee, TikTok Shop, dan Lazada.",
      "areaServed": {
        "@type": "Country",
        "name": "Indonesia"
      }
    },
    {
      "@type": "WebSite",
      "@id": "https://gudangpc.com/#website",
      "url": "https://gudangpc.com/",
      "name": "GudangPC",
      "description": "Bandingkan Harga PC, Laptop, HP & Gadget di berbagai marketplace Indonesia.",
      "publisher": {
        "@id": "https://gudangpc.com/#organization"
      },
      "inLanguage": "id-ID",
      "potentialAction": {
        "@type": "SearchAction",
        "target": {
          "@type": "EntryPoint",
          "urlTemplate": "https://gudangpc.com/search?q={search_term_string}"
        },
        "query-input": "required name=search_term_string"
      }
    }
  ]
}
</script>

<div>
    <section class="parallax-hero">
        <!-- Layer 1: Background (bottom layer) -->
        <div class="parallax-layer layer-1" data-speed="0.2">
            <picture>
                <source media="(min-width: 981px)" srcset="<?= $base ?>/uploads/images/hero-layer-bottom-landscape-opt.webp" type="image/webp">
                <img src="<?= $base ?>/uploads/images/hero-layer-bottom-portrait-opt.webp" alt="" class="parallax-img" width="800" height="1433" loading="eager" decoding="async" fetchpriority="high">
            </picture>
            <div class="parallax-fallback">LAYER 1 (Large Items)</div>
        </div>

        <!-- Layer 2: Middle -->
        <!-- <div class="parallax-layer layer-2" data-speed="0.5">
            <img src="<?= $base ?>/uploads/images/layer2-middle.webp" alt="Layer 2: Middle" class="parallax-img">
            <div class="parallax-fallback">LAYER 2 (Medium Items)</div>
        </div> -->

        <!-- Layer 3: Foreground -->
        <!-- <div class="parallax-layer layer-3" data-speed="0.8">
            <img src="<?= $base ?>/uploads/images/layer3-foreground.webp" alt="Layer 3: Foreground" class="parallax-img">
            <div class="parallax-fallback">LAYER 3 (Small Items)</div>
        </div> -->

        <!-- Brand Text -->
        <div class="brand-container">
            <span class="brand-display">Gudang<span class="red">PC</span></span>
            <h1><strong>Banyak Toko, Satu Gudang!</strong></h1>
            <h2 class="hero-tagline">Cari Harga Lebih Murah, Nggak Pakai Ribet.</h2>
        </div>
    </section>

    <section class="py-3">
    <!--<section>-->
        <div class="container">
            <?php if (!empty($newestProducts)): ?>
            <div class="mb-5">
                <h2 class="section-title fw-bold mb-4">Produk Terbaru</h2>
                <div class="row g-2 row-cols-2">
                    <?php foreach ($newestProducts as $product): ?>
                    <?php include __DIR__ . '/../public/_product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Popular Categories -->
            <div class="mb-5">
                <h2 class="section-title fw-bold mb-4">Kategori Populer</h2>
                <div class="row g-2 row-cols-2">
                    <?php foreach ($categories as $category): ?>
                    <?php
                    $categoryImagePath = '';
                    if (isset($category['image'])) {
                        $categoryImagePath = (string) $category['image'];
                    }
                    ?>
                    <div class="col-md-3">
                        <a href="<?= $base ?>/<?= htmlspecialchars((string) $category['slug']) ?>" class="category-card h-100 text-decoration-none text-dark">
                            <div class="category-card-img">
                                <?php if ($categoryImagePath === ''): ?>
                                    <i class="bi bi-tag category-card-icon"></i>
                                <?php else: ?>
                                    <img src="<?= $base . htmlspecialchars($categoryImagePath) ?>" alt="<?= htmlspecialchars((string) $category['name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="category-card-name">
                                <?= htmlspecialchars((string) $category['name']) ?>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Popular Brands -->
            <div class="mb-5">
                <h2 class="section-title fw-bold mb-4">Merek Populer</h2>
                <div class="row g-2 gy-4 brand-grid">
                    <?php foreach ($brands as $brand): ?>
                    <?php
                    $brandLogoPath = '';
                    if (isset($brand['logo'])) {
                        $brandLogoPath = (string) $brand['logo'];
                    }
                    $statusBadge = 'bg-secondary';
                    if (isset($brand['status']) && $brand['status'] === 'published') {
                        $statusBadge = 'bg-success';
                    }
                    ?>
                    <div class="col brand-grid-item">
                        <a href="<?= $base ?>/brand/<?= htmlspecialchars((string) $brand['slug']) ?>" style="text-decoration: none; color: inherit; display: block;">
                            <div class="brand-item h-100">
                                <div class="brand-logo-wrapper">
                                    <?php if ($brandLogoPath !== ''): ?>
                                        <img src="<?= $base . htmlspecialchars($brandLogoPath) ?>" alt="<?= htmlspecialchars((string) $brand['name']) ?>" style="max-height: 36px; max-width: 75px; width: auto; height: auto; object-fit: contain;">
                                    <?php else: ?>
                                        <div class="brand-logo-placeholder">
                                            <span class="text-muted small">Brand</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="brand-name text-center small pt-2">
                                    <?= htmlspecialchars((string) $brand['name']) ?>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ($categorySections as $section): ?>
            <?php
            $sectionCategory = $section['category'];
            $sectionProducts = $section['products'];
            ?>
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title fw-bold mb-0">Terbaru di <?= htmlspecialchars((string) $sectionCategory['name']) ?></h2>
                    <a href="<?= $base ?>/<?= htmlspecialchars((string) $sectionCategory['slug']) ?>">Lihat semua</a>
                </div>
                <div class="row g-2 row-cols-2">
                    <?php foreach ($sectionProducts as $product): ?>
                    <?php include __DIR__ . '/../public/_product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <?php foreach ($locationSections as $locationSection): ?>
            <div class="mb-5">
                <h2 class="section-title fw-bold mb-4">Toko di <?= htmlspecialchars((string) $locationSection['location_name']) ?></h2>
                <div class="row g-2 row-cols-2">
                    <?php foreach ($locationSection['sellers'] as $seller): ?>
                    <?php include __DIR__ . '/../public/_seller_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </section>
</div>

<script nonce="<?= $nonce ?>">
    window.addEventListener('load', () => {
        const layers = document.querySelectorAll('.parallax-layer');
        const brandContainer = document.querySelector('.brand-container');
        const heroSection = document.querySelector('.parallax-hero');
        let ticking = false;

        if (layers.length === 0) {
            return;
        }

        // Handle image fallbacks - hide failed images and show placeholders
        const parallaxImgs = document.querySelectorAll('.parallax-img');
        parallaxImgs.forEach(img => {
            img.onerror = function() {
                this.style.display = 'none';
                const placeholder = (this.closest('picture') || this).nextElementSibling;
                if (placeholder && placeholder.classList.contains('parallax-fallback')) {
                    placeholder.style.display = 'flex';
                }
            };
        });

        const updateLayers = () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const scrolled = document.documentElement.scrollTop || document.body.scrollTop || window.pageYOffset;
                    const heroHeight = heroSection.offsetHeight;

                    if (scrolled <= heroHeight) {
                        layers.forEach(layer => {
                            const speed = parseFloat(layer.getAttribute('data-speed'));
                            const yPos = -(scrolled * speed);
                            layer.style.transform = `translateY(${yPos}px)`;
                        });

                        if (brandContainer) {
                            // Text stays fixed at bottom center - no movement on scroll
                            brandContainer.style.opacity = 1;
                        }
                    }
                    ticking = false;
                });
                ticking = true;
            }
        };

        window.addEventListener('scroll', updateLayers);
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>