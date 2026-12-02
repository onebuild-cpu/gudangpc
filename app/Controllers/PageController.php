<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;

/**
 * Serves static informational and legal pages.
 */
class PageController extends Controller
{
    /**
     * Show the About page.
     */
    public function about(): void
    {
        $seo = [
            'schema_markup' => '{"@context":"https://schema.org","@type":"AboutPage","name":"Gudang PC","url":"https://gudangpc.com","description":"Platform direktori dan pembanding harga komponen PC, laptop, periferal, dan gadget di Indonesia. membantu perakit PC, pekerja kreatif, gamer, maupun pembeli harian menemukan penawaran terbaik secara cepat tanpa harus membuka puluhan tab marketplace satu per satu","author":"Gudang PC"}',
            '@type' => 'Organization',
            'url' => 'https://gudangpc.com',
            'name' => 'Gudang PC',
            'description' => 'Platform direktori dan pembanding harga komponen PC, laptop, periferal, dan gadget di Indonesia',
            'logo' => 'https://gudangpc.com/assets/img/logo.png'
        ];
        $this->view('pages/about', array_merge([
            'pageTitle' => 'Tentang Kami',
            'metaDescription' => 'Tentang GudangPC.',
        ], $seo));
    }

    /**
     * Show the How It Works page.
     */
    public function howItWorks(): void
    {
$schemaMarkup = '{"@context":"https://schema.org","@type":"HowTo","name":"Cara Kerja Gudang PC","description":"Cara mudah dan transparan membeli komponen PC, laptop, dan gadget melalui Gudang PC","totalSteps":4,"step":[{"@type":"HowToStep","name":"Cari & Cocokkan Spesifikasi","text":"Temukan produk berdasarkan kategori, merek, dan kode model"},{"@type":"HowToStep","name":"Bandingkan Harga Lintas Marketplace","text":"Cek selisih harga antar toko di Tokopedia, Shopee, TikTok Shop, dan Lazada"},{"@type":"HowToStep","name":"Cek Stok & Reputasi Toko","text":"Pilih penawaran dari Official Store atau mitra toko komputer terverifikasi"},{"@type":"HowToStep","name":"Checkout Aman di Marketplace","text":"Klik menuju toko tujuan dan bayar dengan promo/voucher marketplace pilihan Anda"}],"@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Apakah Gudang PC menjual barang secara langsung?","acceptedAnswer":{"@type":"Answer","text":"Tidak. Gudang PC berfungsi sebagai mesin pencari dan direktori perbandingan harga. Semua transaksi dilakukan langsung di akun toko resmi pada marketplace terkait."}},{"@type":"Question","name":"Apakah harga yang tertera selalu sama dengan saat checkout?","acceptedAnswer":{"@type":"Answer","text":"Kami memperbarui indeks harga secara berkala. Namun, harga di marketplace dapat berubah sewaktu-waktu mengikuti promo flash sale atau penyesuaian stok. Pastikan Anda mengecek kembali harga akhir pada halaman checkout marketplace."}},{"@type":"Question","name":"Bagaimana cara memastikan produk yang saya beli bergaransi resmi Indonesia?","acceptedAnswer":{"@type":"Answer":"Gudang PC mengelompokkan penawaran dari Official Store dan penjual komputer tepercaya. Selalu pastikan membaca keterangan garansi resmi distributor Indonesia pada deskripsi produk di toko tujuan sebelum membayar."}}]';
        $seo = [
            'schema_markup' => $schemaMarkup
        ];
        $this->view('pages/how-it-works', array_merge([
            'pageTitle' => 'Cara Kerja',
            'metaDescription' => 'Cara kerja GudangPC.',
        ], $seo));
    }

    /**
     * Show the Contact page.
     */
    public function contact(): void
    {
        $this->view('pages/contact', [
            'pageTitle' => 'Hubungi Kami',
            'metaDescription' => 'Hubungi GudangPC.',
        ]);
    }

    /**
     * Show the Privacy Policy page.
     */
    public function privacy(): void
    {
        $this->view('pages/privacy', [
            'pageTitle' => 'Kebijakan Privasi',
            'metaDescription' => 'Kebijakan privasi GudangPC.',
        ]);
    }

    /**
     * Show the Terms and Conditions page.
     */
    public function terms(): void
    {
        $this->view('pages/terms', [
            'pageTitle' => 'Syarat & Ketentuan',
            'metaDescription' => 'Syarat dan ketentuan GudangPC.',
        ]);
    }

    /**
     * Show the Affiliate Disclosure page.
     */
    public function disclosure(): void
    {
        $this->view('pages/disclosure', [
            'pageTitle' => 'Pengungkapan Afiliasi',
            'metaDescription' => 'Pengungkapan afiliasi GudangPC.',
        ]);
    }
}