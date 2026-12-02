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
    $pageTitle = 'Tentang Kami';
}
if (!isset($metaDescription)) {
    $metaDescription = '';
}
?>
<style>
.about-card {
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    transition: transform 0.2s, box-shadow 0.2s;
}
.about-card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
}
</style>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <!-- Hero & Pengantar Utama -->
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="fw-bold mb-3">Tentang Gudang PC</h1>
            <p class="text-muted lead">
                Gudang PC adalah platform direktori dan pembanding harga komponen PC, laptop, periferal, dan gadget di Indonesia. Kami hadir untuk membantu perakit PC, pekerja kreatif, gamer, maupun pembeli harian menemukan penawaran terbaik secara cepat tanpa harus membuka puluhan tab marketplace satu per satu.
            </p>
        </div>
    </div>

    <!-- Section 'Misi & Cakupan Platform' (2 Kolom / Grid Card) -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="fw-bold mb-3">Misi & Cakupan Platform</h2>
        </div>
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="about-card p-4 h-100">
                <h4 class="fw-bold mb-3">Cakupan 4 Marketplace Utama</h4>
                <p class="text-muted small mb-0">
                    Gudang PC mengumpulkan dan menyelaraskan data harga dari Tokopedia, Shopee, TikTok Shop, dan Lazada dalam satu tampilan yang bersih dan mudah dibandingkan. Kami mencakup seluruh marketplace utama di Indonesia untuk memberikan pilihan terluas kepada pengguna.
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="about-card p-4 h-100">
                <h4 class="fw-bold mb-3">Katalog Terstruktur & Akurat</h4>
                <p class="text-muted small mb-0">
                    Kami mengelompokkan produk berdasarkan kategori spesifik, merek resmi, serta kode model (part number) untuk meminimalkan risiko salah beli komponen yang tidak kompatibel. Setiap produk dilengkapi detail spesifikasi yang akurat.
                </p>
            </div>
        </div>
    </div>

    <!-- Section 'Bagaimana Kami Menjaga Independensi' (Blok Highlight / Callout) -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="p-4 rounded-3" style="background-color: #f8f9fa;">
                <h4 class="fw-bold mb-2">Bagaimana Kami Menjaga Independensi</h4>
                <p class="text-muted small">
                    Gudang PC bukanlah toko online dan tidak menjual barang atau memproses pembayaran secara langsung. Seluruh transaksi tetap dilakukan langsung di marketplace pilihan pengguna dengan perlindungan pembeli penuh dari platform terkait.
                </p>
                <p class="text-muted small">
                    Gudang PC 100% gratis digunakan oleh pengunjung. Operasional platform didukung melalui program afiliasi resmi dari marketplace tanpa menambah biaya sedikit pun pada harga produk yang dibeli pengguna.
                </p>
            </div>
        </div>
    </div>

    <!-- Call to Action (CTA) & Navigasi Internal -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex gap-2 flex-wrap justify-content-center">
                <a href="<?= $base ?>/categories" class="btn btn-outline-primary btn-sm">Jelajahi Kategori</a>
                <a href="<?= $base ?>/brands" class="btn btn-outline-primary btn-sm">Lihat Semua Merek</a>
                <a href="<?= $base ?>/how-it-works" class="btn btn-primary btn-sm">Pelajari Cara Kerja</a>
            </div>
        </div>
    </div>
</div>

<!-- SEO & GEO Schema Markup -->
<div class="mt-5">
    <h2 class="fw-bold mb-3">Data Terstruktur (Schema Markup)</h2>
    <p class="text-muted small">
        Berikut adalah Schema Markup yang terintegrasi di halaman ini untuk optimalisasi SEO & GEO pada mesin pencari dan AI.
    </p>
    <div class="bg-light p-4 rounded-3 mb-3">
        <code class="small" style="font-size: 0.8rem;">{
  "@context": "https://schema.org",
  "@type": "AboutPage",
  "name": "Gudang PC",
  "url": "https://gudangpc.com",
  "description": "Platform direktori dan pembanding harga komponen PC, laptop, periferal, dan gadget di Indonesia. membantu perakit PC, pekerja kreatif, gamer, maupun pembeli harian menemukan penawaran terbaik secara cepat tanpa harus membuka puluhan tab marketplace satu per satu",
  "author": "Gudang PC"
}</code>
    </div>
    <div class="bg-light p-4 rounded-3">
        <code class="small" style="font-size: 0.8rem;">{
  "@context": "https://schema.org",
  "@type": "Organization",
  "url": "https://gudangpc.com",
  "name": "Gudang PC",
  "description": "Platform direktori dan pembanding harga komponen PC, laptop, periferal, dan gadget di Indonesia",
  "logo": "https://gudangpc.com/assets/img/logo.png"
}</code>
    </div>
</div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>