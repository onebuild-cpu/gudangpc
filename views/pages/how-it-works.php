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
    $pageTitle = 'Cara Kerja';
}
if (!isset($metaDescription)) {
    $metaDescription = '';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
/* Infographic Custom Styles */
.infographic-wrapper {
    position: relative;
    padding: 2rem 0;
    border-top: 4px solid #dc3545;
    border-bottom: 4px solid #dc3545;
}

.step-box {
    position: relative;
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 1rem;
    flex: 1;
}

.step-circle {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    border: 4px solid #dc3545;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    background: white;
    margin-bottom: 1rem;
}

.step-circle .step-number {
    font-weight: bold;
    color: #dc3545;
    font-size: 1.2rem;
}

.step-icon svg {
    width: 28px;
    height: 28px;
}

.step-title {
    text-align: center;
    font-weight: 600;
    margin-top: 1rem;
}

.step-desc {
    text-align: center;
    font-size: 0.8rem;
    color: #666;
    margin-top: 0.5rem;
}

.arrow-right {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    left: 50%;
    width: 24px;
    height: 24px;
    margin-left: -12px;
    color: #dc3545;
}

.mobile-connectors {
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem 0;
}

.mobile-connectors .connector-line {
    width: 40%;
    height: 4px;
    background-color: #dc3545;
    margin: 0 0.5rem;
    border-radius: 2px;
}

@media (max-width: 991.98px) {
    .infographic-wrapper .step-box {
        flex: 0 0 100%;
        margin: 0 0 1rem 0;
    }
    
    .infographic-wrapper .step-box .step-circle {
        position: relative;
        top: 0;
        transform: none;
        margin: 0 0 0.5rem 0;
    }
    
    .arrow-right {
        display: none;
    }
    
    .mobile-connectors {
        display: flex;
    }
    
    .step-box {
        min-height: auto;
    }
}

@media (max-width: 575.98px) {
    .step-circle {
        width: 40px;
        height: 40px;
        border-width: 3px;
    }
    
    .step-circle .step-number {
        font-size: 1rem;
    }
    
    .step-icon svg {
        width: 24px;
        height: 24px;
    }
}
</style>

<div class="container py-5">
    <div class="row">
        <!-- Teks di depan di mobile, samping di desktop -->
        <div class="col-12 col-lg-7 order-1 order-lg-1">
            <h1 class="fw-bold mb-3">Cara Kerja Gudang PC</h1>
            <p class="text-muted mb-5 lead">
                Gudang PC membantu Anda membandingkan harga komponen PC, laptop, dan gadget dari Tokopedia, Shopee, TikTok Shop, dan Lazada dalam satu layar—semudah mungkin tanpa ribet.
            </p>
        </div>
        <!-- Gambar infografis di mobile di bawah teks, di desktop samping kanan -->
        <div class="col-12 col-lg-5 mb-3 mb-lg-0 order-2 order-lg-2">
            <img src="<?= $base ?>/uploads/images/How It works.webp" class="img-fluid w-100" alt="Infografis Cara Kerja Gudang PC - Bandingkan Harga Marketplace" style="max-width: 500px; display: block; margin: 0 auto;">
        </div>
    </div>

    <!-- Infografis 4 Langkah Visual -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="fw-bold mb-4">4 Langkah Mudah Membeli</h2>
            <p class="text-muted text-center mb-4">
                Alur kerja singkat dan transparan untuk menemukan produk terbaik di marketplace Indonesia.
            </p>

            <!-- Infographic container -->
            <div class="infographic-wrapper">
                <!-- Step 01 -->
                <div class="step-box step-1 order-1 order-md-1">
                    <div class="step-circle">
                        <span class="step-number">01</span>
                    </div>
                    <div class="step-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="M21 21l-4.3-4.3"/>
                        </svg>
                    </div>
                    <h3 class="step-title mb-2">Cari & Cocokkan Spesifikasi</h3>
                    <p class="step-desc small text-muted">Temukan produk berdasarkan kategori, merek, dan kode model.</p>
                </div>

                <!-- Arrow step 01 -> 02 (desktop only) -->
                <div class="arrow-right d-none d-md-block">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>

                <!-- Step 02 -->
                <div class="step-box step-2 order-2 order-md-2">
                    <div class="step-circle">
                        <span class="step-number">02</span>
                    </div>
                    <div class="step-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18"/>
                            <path d="M12 3 v6 h6 M3 12 h6 v6 H3 M12 21 v-6 h-6 M21 12 h-6 v-6 H12"/>
                        </svg>
                    </div>
                    <h3 class="step-title mb-2">Bandingkan Harga Lintas Marketplace</h3>
                    <p class="step-desc small text-muted">Cek selisih harga antar toko di Tokopedia, Shopee, TikTok Shop, dan Lazada.</p>
                </div>

                <!-- Arrow step 02 -> 03 (desktop only) -->
                <div class="arrow-right d-none d-md-block">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>

                <!-- Step 03 -->
                <div class="step-box step-3 order-3 order-md-3">
                    <div class="step-circle">
                        <span class="step-number">03</span>
                    </div>
                    <div class="step-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.1"/>
                            <path d="M22 4L12 14.01l-3-3"/>
                        </svg>
                    </div>
                    <h3 class="step-title mb-2">Cek Stok & Reputasi Toko</h3>
                    <p class="step-desc small text-muted">Pilih penawaran dari Official Store atau mitra toko komputer terverifikasi.</p>
                </div>

                <!-- Arrow step 03 -> 04 (desktop only) -->
                <div class="arrow-right d-none d-md-block">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </div>

                <!-- Step 04 -->
                <div class="step-box step-4 order-4 order-md-4">
                    <div class="step-circle">
                        <span class="step-number">04</span>
                    </div>
                    <div class="step-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M3 3l M21 3L3 21L21 21Z"/>
                            <path d="M21 3L3 21L21 21Z"/>
                        </svg>
                    </div>
                    <h3 class="step-title mb-2">Checkout Aman di Marketplace</h3>
                    <p class="step-desc small text-muted">Klik menuju toko. Anda akan diarahkan ke halaman produk resmi di marketplace tujuan.</p>
                </div>
            </div>

            <!-- Mobile connector lines -->
            <div class="mobile-connectors d-none d-md-none">
                <div class="connector-line"></div>
                <div class="connector-line"></div>
                <div class="connector-line"></div>
            </div>
        </div>
    </div>

    <!-- Transparansi & Pengungkapan Afiliasi -->
    <div class="row mt-5">
        <div class="col-12 col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title fw-bold mb-3">Mengapa Harga di Gudang PC Sama Persis dengan Harga Toko?</h2>
                    <p class="mb-3 small text-muted">
                        Gudang PC bukanlah toko online dan tidak memproses pembayaran secara langsung. Seluruh transaksi, pengiriman barang, serta perlindungan pembeli tetap ditangani sepenuhnya oleh sistem keamanan marketplace tujuan (Tokopedia, Shopee, TikTok Shop, atau Lazada).
                    </p>
                    <p class="mb-3 small text-muted">
                        Layanan pembanding harga di Gudang PC <strong>100% gratis</strong> untuk digunakan. Saat Anda mengklik tautan toko di Gudang PC dan menyelesaikan pembelian di marketplace terkait, kami mungkin menerima komisi afiliasi kecil dari platform marketplace tersebut tanpa menambah biaya sepeser pun pada harga barang yang Anda bayar. Dukungan inilah yang menjaga tim kami tetap independen dalam memperbarui katalog dan data harga setiap hari.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="fw-bold mb-4">Pertanyaan Umum (FAQ)</h2>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswerOne" aria-expanded="false" aria-controls="faqAnswerOne">
                            Apakah Gudang PC menjual barang secara langsung?
                        </button>
                    </h2>
                    <div id="faqAnswerOne" class="accordion-collapse collapse" aria-labelledby="faqOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body small">
                            Tidak. Gudang PC berfungsi sebagai mesin pencari dan direktori perbandingan harga. Semua transaksi dilakukan langsung di akun toko resmi pada marketplace terkait.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswerTwo" aria-expanded="false" aria-controls="faqAnswerTwo">
                            Apakah harga yang tertera selalu sama dengan saat checkout?
                        </button>
                    </h2>
                    <div id="faqAnswerTwo" class="accordion-collapse collapse" aria-labelledby="faqTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body small">
                            Kami memperbarui indeks harga secara berkala. Namun, harga di marketplace dapat berubah sewaktu-waktu mengikuti promo flash sale atau penyesuaian stok dari masing-masing penjual. Pastikan Anda mengecek kembali harga akhir pada halaman checkout marketplace.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswerThree" aria-expanded="false" aria-controls="faqAnswerThree">
                            Bagaimana cara memastikan produk yang saya beli bergaransi resmi Indonesia?
                        </button>
                    </h2>
                    <div id="faqAnswerThree" class="accordion-collapse collapse" aria-labelledby="faqThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body small">
                            Gudang PC mengelompokkan penawaran dari Official Store dan penjual komputer tepercaya. Meski demikian, selalu pastikan Anda membaca keterangan garansi resmi distributor Indonesia pada deskripsi produk di toko tujuan sebelum membayar.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>