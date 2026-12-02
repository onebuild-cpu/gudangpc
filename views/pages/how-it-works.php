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
<style>
.badge-step {
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    font-size: 1rem;
}
</style>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row g-5 align-items-start">

        <!-- Kolom Kiri: Judul, Langkah-langkah, dan Transparansi -->
        <div class="col-lg-7 flex-fill">

            <h1 class="fw-bold mb-3">Cara Kerja Gudang PC</h1>
            <p class="text-muted mb-4 lead">
                Gudang PC membantu Anda membandingkan harga komponen PC, laptop, dan gadget dari Tokopedia, Shopee, TikTok Shop, dan Lazada dalam satu layar—semudah mungkin tanpa ribet.
            </p>

            <!-- Daftar 4 Langkah Mudah Membeli dengan badge circular -->
            <ol class="list-group list-group-numbered mb-4">
                <li class="list-group-item d-flex align-items-start py-3">
                    <span class="badge rounded-pill bg-primary me-3 badge-step">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="M21 21l-4.3-4.3"/>
                        </svg>
                    </span>
                    <div class="flex-grow-1">
                        <h6 class="fw-normal mb-1">Cari & Cocokkan Spesifikasi</h6>
                        <p class="small text-muted mb-0">Temukan produk berdasarkan kategori, merek, dan kode model.</p>
                    </div>
                </li>
                <li class="list-group-item d-flex align-items-start py-3">
                    <span class="badge rounded-pill bg-primary me-3 badge-step">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18"/>
                            <path d="M12 3 v6 h6 M3 12 h6 v6 H3 M12 21 v-6 h-6 M21 12 h-6 v-6 H12"/>
                        </svg>
                    </span>
                    <div class="flex-grow-1">
                        <h6 class="fw-normal mb-1">Bandingkan Harga Lintas Marketplace</h6>
                        <p class="small text-muted mb-0">Cek selisih harga antar toko di Tokopedia, Shopee, TikTok Shop, dan Lazada.</p>
                    </div>
                </li>
                <li class="list-group-item d-flex align-items-start py-3">
                    <span class="badge rounded-pill bg-primary me-3 badge-step">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.1"/>
                            <path d="M22 4L12 14.01l-3-3"/>
                        </svg>
                    </span>
                    <div class="flex-grow-1">
                        <h6 class="fw-normal mb-1">Cek Stok & Reputasi Toko</h6>
                        <p class="small text-muted mb-0">Pilih penawaran dari Official Store atau mitra toko komputer terverifikasi.</p>
                    </div>
                </li>
                <li class="list-group-item d-flex align-items-start py-3">
                    <span class="badge rounded-pill bg-primary me-3 badge-step">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M3 3l M21 3L3 21L21 21Z"/>
                            <path d="M21 3L3 21L21 21Z"/>
                        </svg>
                    </span>
                    <div class="flex-grow-1">
                        <h6 class="fw-normal mb-1">Checkout Aman di Marketplace</h6>
                        <p class="small text-muted mb-0">Klik menuju toko. Anda akan diarahkan ke halaman produk resmi di marketplace tujuan.</p>
                    </div>
                </li>
            </ol>

            <!-- Blok Transparansi Afiliasi di bagian bawah kolom kiri -->
            <div class="border-top pt-4 mt-4">
                <h2 class="fw-bold mb-3">Mengapa Harga di Gudang PC Sama Persis dengan Harga Toko?</h2>
                <p class="text-muted small">
                    Gudang PC bukanlah toko online dan tidak memproses pembayaran secara langsung. Seluruh transaksi, pengiriman barang, serta perlindungan pembeli tetap ditangani sepenuhnya oleh sistem keamanan marketplace tujuan (Tokopedia, Shopee, TikTok Shop, atau Lazada).
                </p>
                <p class="text-muted small">
                    Layanan pembanding harga di Gudang PC <strong>100% gratis</strong> untuk digunakan. Saat Anda mengklik tautan toko di Gudang PC dan menyelesaikan pembelian di marketplace terkait, kami mungkin menerima komisi afiliasi kecil dari platform marketplace tersebut tanpa menambah biaya sepeser pun pada harga barang yang Anda bayar. Dukungan inilah yang menjaga tim kami tetap independen dalam memperbarui katalog dan data harga setiap hari.
                </p>
            </div>

        </div>

        <!-- Kolom Kanan: Gambar Infografis -->
        <div class="col-lg-5">

            <img src="<?= $base ?>/uploads/images/How It works.webp" class="img-fluid rounded-3 shadow-sm w-100" alt="Infografis Cara Kerja Gudang PC - Bandingkan Harga Marketplace" style="aspect-ratio 16/9 object-fit cover;">

        </div>

    </div>
</div>

<!-- Section FAQ Section -->
<div class="mt-5">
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>