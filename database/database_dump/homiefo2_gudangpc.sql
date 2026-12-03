-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 01:06 PM
-- Server version: 8.0.46-cll-lve
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `homiefo2_gudangpc`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `website_url`, `description`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ASUS', 'asus', '/uploads/brands/brand_1796119547_e51f99ec.webp', 'https://www.asus.com/id/store/', '<p>ASUS (ASUSTeK Computer Inc.) adalah perusahaan teknologi multinasional asal Distrik Beitou, Taipei, Taiwan yang berdiri sejak tahun 1989. Dikenal luas di pasar global maupun Indonesia sebagai produsen papan induk (motherboard) nomor satu di dunia, ASUS juga menghadirkan ekosistem perangkat keras lengkap mulai dari laptop konsumer Zenbook dan Vivobook, lini gaming Republic of Gamers (ROG) dan TUF Gaming, kartu grafis (VGA), monitor profesional ProArt, perangkat jaringan router, hingga smartphone Zenfone dan ROG Phone.</p><p><br></p><p>Daftar Isi (Table of Contents)</p><p>1. Profil dan Sejarah Perjalanan ASUS</p><p>2. Filosofi Nama, Inovasi Teknologi, dan Reputasi Global</p><p>3. Kategori dan Lini Produk Utama yang Ditawarkan ASUS</p><p>4. Kehadiran Ekosistem dan Layanan Purna Jual ASUS di Indonesia</p><p>5. Panduan Membandingkan Harga Produk ASUS di Gudang PC</p><p>6. Pertanyaan yang Sering Diajukan (FAQ) Seputar Produk ASUS</p><p><br></p><p>1. Profil dan Sejarah Perjalanan ASUS</p><p>Perjalanan ASUS dimulai pada 2 April 1989 di Taipei, Taiwan, ketika empat insinyur perangkat keras mantan karyawan Acer—yakni T.H. Tung, Ted Hsu, Wayne Hsieh, dan M.T. Liao—memutuskan untuk mendirikan perusahaan desain dan manufaktur papan induk komputer secara mandiri. Pada masa awal berdirinya, industri komputer pribadi global masih didominasi oleh raksasa teknologi asal Amerika Serikat dan Jepang, sementara produsen asal Taiwan umumnya hanya berperan sebagai subkontraktor perakitan komponen standar.</p><p>Titik balik pertama yang melambungkan nama ASUS di panggung teknologi internasional terjadi pada akhir tahun 1989 melalui pengembangan papan induk berbasis prosesor Intel 486. Kala itu, Intel merilis prosesor 486 terbaru mereka dan lebih dulu mengirimkan sampel rekayasa kepada perusahaan-perusahaan komputer besar seperti IBM sebelum memberikannya kepada produsen di Taiwan. Keempat pendiri ASUS tidak menunggu sampel resmi tersebut tiba; mereka menganalisis dokumen teknis prosesor 486 secara mendalam dan merancang prototipe motherboard mereka sendiri dari nol.</p><p>Ketika para insinyur ASUS membawa prototipe motherboard tersebut ke kantor pusat Intel di Taiwan untuk diuji, papan induk milik IBM justru mengalami kendala teknis saat pengujian berlangsung. Sebaliknya, motherboard buatan ASUS berjalan stabil tanpa hambatan. Peristiwa bersejarah ini membangun kepercayaan strategis yang sangat erat antara Intel dan ASUS, sehingga pada generasi prosesor berikutnya ASUS selalu mendapatkan akses lebih awal terhadap arsitektur chip terbaru Intel.</p><p>Memasuki dekade 1990-an dan 2000-an, ASUS tumbuh pesat dari sekadar produsen motherboard OEM menjadi merek perangkat keras global yang diperhitungkan. Pada tahun 1997, ASUS meluncurkan seri notebook pertamanya (ASUS P6300) yang bahkan terpilih untuk menemani misi luar angkasa di stasiun ruang angkasa Mir selama lebih dari 600 hari tanpa mengalami kegagalan sistem. Keberhasilan tersebut membuktikan standar ketahanan rekayasa perangkat keras ASUS di lingkungan ekstrem. Pada tahun 2006, ASUS kembali mencetak terobosan besar dengan memperkenalkan sub-merek Republic of Gamers (ROG) yang didedikasikan khusus bagi kalangan antusias performa tinggi dan komunitas esports.</p><p>Seiring berkembangnya skala bisnis, pada tahun 2008 ASUS melakukan restrukturisasi perusahaan secara menyeluruh menjadi tiga entitas terpisah guna menjaga fokus inovasi: ASUSTeK Computer Inc. yang berfokus pada pengembangan produk bermerek sendiri, Pegatron untuk layanan manufaktur OEM PC dan periferal, serta Unihan Corporation untuk manufaktur non-PC. Langkah strategis ini membuat ASUS mampu memperluas portofolio produknya ke segmen ultrabook tipis, monitor kelas studio, perangkat jaringan Wi-Fi berkecepatan tinggi, hingga solusi komputasi bisnis dan server.</p><p><br></p><p>2. Filosofi Nama, Inovasi Teknologi, dan Reputasi Global</p><p>Nama ASUS diambil dari empat huruf terakhir kata Pegasus, kuda bersayap dalam mitologi Yunani yang melambangkan kebijaksanaan, kemurnian, dan pengetahuan. Para pendiri sengaja menghilangkan tiga huruf pertama agar nama perusahaan berada di urutan teratas dalam direktori alfabetis bisnis global, sekaligus mencerminkan tekad untuk mencapai standar tertinggi dalam setiap produk yang dirilis.</p><p>Dalam operasional sehari-hari, ASUS mengusung slogan \"In Search of Incredible\" (Mencari Hal yang Luar Biasa). Filosofi ini diterjemahkan melalui pendekatan Design Thinking yang menempatkan kebutuhan pengguna nyata sebagai pusat pengembangan rekayasa. Beberapa tonggak inovasi teknologi yang dipelopori ASUS meliputi:</p><p>- Revolusi Netbook dan Ultrabook: Pada tahun 2007, peluncuran ASUS Eee PC memicu tren komputer portabel ringkas dan terjangkau di seluruh dunia. Tradisi portabilitas ini kemudian berevolusi menjadi seri ASUS Zenbook yang memelopori penggunaan layar OLED berakurasi warna tinggi pada laptop tipis.</p><p>- Inovasi Dual-Screen dan Modularitas: ASUS secara konsisten memperkenalkan faktor bentuk baru seperti Zenbook Duo dengan dua layar sentuh penuh, ROG Zephyrus Duo dengan ScreenPad Plus, serta ROG Flow yang memadukan fleksibilitas tablet gaming dengan kartu grafis eksternal XG Mobile.</p><p>- Standar Ketahanan Militer (MIL-STD-810H): Hampir seluruh lini laptop modern ASUS—mulai dari seri TUF Gaming, Vivobook, hingga ExpertBook—melewati serangkaian pengujian ketahanan fisik terhadap guncangan, getaran, suhu ekstrem, dan kelembapan tinggi.</p><p>- Pendinginan Cerdas dan Komponen Kelas Atas: Di ranah komponen desktop, ASUS menghadirkan teknologi pendinginan cairan logam (liquid metal) pada laptop gaming, desain kipas Axial-tech pada kartu grafis, serta arsitektur VRM digital untuk stabilitas overclocking motherboard.</p><p>Berkat konsistensi pada riset dan pengembangan (R&amp;D), ASUS secara rutin meraih ribuan penghargaan desain dan rekayasa internasional setiap tahunnya, termasuk Red Dot Design Award, iF Design Award, Good Design Award, serta masuk dalam daftar perusahaan paling dikagumi di dunia versi majalah Fortune.</p><p><br></p><p>3. Kategori dan Lini Produk Utama yang Ditawarkan ASUS</p><p>Bagi pengguna di Indonesia, ASUS menawarkan jajaran perangkat yang sangat luas dan terbagi jelas berdasarkan segmen kebutuhan, mulai dari perakit PC mandiri, pekerja profesional, kreator konten, hingga atlet esports. Berikut adalah pemetaan kategori utama produk ASUS yang terindeks di Gudang PC:</p><p>A. Komponen PC (PC Components)</p><p>Sebagai fondasi utama bisnisnya, divisi komponen PC ASUS memiliki lini yang paling lengkap di pasaran:</p><p>- Motherboard: Terbagi dalam empat keluarga besar sesuai kebutuhan pengguna. Seri ROG (Maximus &amp; Crosshair) ditujukan untuk antusias ekstrem; ROG Strix menyasar gamer dengan estetika modern dan fitur lengkap; TUF Gaming mengutamakan durabilitas komponen kelas militer untuk penggunaan jangka panjang; sedangkan seri Prime dan ProArt dirancang untuk rakitan produktivitas harian serta workstation kreator konten.</p><p>- Kartu Grafis (VGA): ASUS memproduksi kartu grafis berbasis chipset NVIDIA GeForce dan AMD Radeon dalam varian ROG Matrix, ROG Strix, TUF Gaming, ProArt, dan ASUS Dual yang ringkas untuk casing berukuran kecil.</p><p>- Power Supply Unit (PSU), AIO Liquid Cooler, dan Casing: ASUS melengkapi ekosistem rakitan melalui PSU bersertifikasi 80 Plus Gold hingga Titanium (ROG Thor, ROG Loki, TUF Gaming), pendingin prosesor cair ROG Ryujin dan Ryuo, serta casing aliran udara tinggi seperti ASUS Prime AP201 dan seri ROG Hyperion.</p><p>B. Laptop dan Perangkat Komputasi Portabel</p><p>Di segmen laptop, ASUS membagi portofolionya secara spesifik agar mudah disesuaikan dengan anggaran dan beban kerja:</p><p>- ASUS Vivobook: Lini laptop serbaguna untuk pelajar, mahasiswa, dan pekerja kantoran modern dengan desain tipis, layar ASUS Lumina OLED, serta harga yang kompetitif.</p><p>- ASUS Zenbook: Seri laptop premium ultraportabel yang mengedepankan bobot ringan, material logam presisi, daya tahan baterai panjang, dan performa tinggi untuk mobilitas eksekutif.</p><p>- ASUS ProArt Studiobook &amp; ProArt P16/PX13: Workstation portabel yang dikalibrasi khusus untuk editor video, animator 3D, dan fotografer profesional dengan akurasi warna Pantone Validated.</p><p>- ROG &amp; TUF Gaming Laptop: Mencakup seri legendaris seperti ROG Zephyrus yang tipis dan bertenaga, ROG Strix SCAR untuk performa esports maksimal, serta ASUS TUF Gaming A15/F15 yang menjadi favorit gamer di Indonesia karena rasio performa terhadap harga yang sangat solid.</p><p>- ASUS Chromebook &amp; ExpertBook: Solusi komputasi berbasis cloud untuk sektor pendidikan serta laptop bisnis kelas enterprise dengan fitur keamanan tingkat lanjut.</p><p>C. Monitor dan Layar Profesional (Monitors and Displays)</p><p>ASUS merupakan salah satu pemimpin global di pasar monitor gaming dan profesional melalui tiga lini utama: ROG Swift &amp; ROG Strix yang menawarkan refresh rate ultra-tinggi (hingga 540Hz) serta panel OLED respons cepat; TUF Gaming Monitor untuk bermain game kompetitif dengan anggaran terjangkau; serta ASUS ProArt Display yang dikalibrasi dari pabrik (Delta E &lt; 2) untuk kebutuhan koreksi warna studio film dan desain grafis.</p><p>D. Desktop, Mini PC, dan All-in-One (AIO)</p><p>Untuk kebutuhan meja kerja ringkas maupun ruang keluarga, ASUS menghadirkan seri ASUS NUC (Next Unit of Computing) yang ringkas seukuran telapak tangan, PC desktop bisnis ExpertCenter, PC All-in-One seri Zen AiO dan M3402, hingga desktop gaming rakitan pabrik ROG G22CH.</p><p>E. Periferal Gaming dan Perangkat Jaringan (Peripherals &amp; Networking)</p><p>Ekosistem ASUS diperkuat oleh periferal seperti mouse nirkabel ultra-ringan ROG Harpe Ace, keyboard mekanikal kustom ROG Azoth, headset gaming Delta dan Cetra, serta konsol genggam PC ROG Ally. Di sektor jaringan, ASUS menyediakan router Wi-Fi 6 dan Wi-Fi 7 berkinerja tinggi seperti seri ZenWiFi Mesh, RT-AX, hingga router gaming ROG Rapture.</p><p>F. Smartphone (ROG Phone &amp; Zenfone)</p><p>Di ranah perangkat seluler, ASUS memfokuskan inovasinya pada dua identitas kuat: ROG Phone sebagai standar smartphone gaming dengan sistem pendingin aktif AeroActive Cooler dan tombol ultrasonik AirTrigger, serta Zenfone yang dikenal lewat performa flagship dalam bodi ringkas maupun kemampuan stabilisasi kamera gimbal.</p><p><br></p><p>4. Kehadiran Ekosistem dan Layanan Purna Jual ASUS di Indonesia</p><p>Di Indonesia, ASUS memiliki basis pengguna yang sangat besar dan salah satu jaringan distribusi serta layanan purna jual terluas di industri teknologi tanah air. Melalui kantor perwakilan resmi ASUS Indonesia dan jaringan distributor resmi seperti Astrindo, Datascript, Metrodata, maupun Synnex Metrodata Indonesia (SMI), produk-produk ASUS mudah ditemukan baik di pusat perbelanjaan komputer fisik maupun toko resmi di berbagai marketplace.</p><p>Salah satu keunggulan utama membeli produk ASUS bergaransi resmi di Indonesia adalah kejelasan perlindungan purna jualnya:</p><p>- Jaringan ASUS Service Center Luas: Pusat perbaikan resmi tersebar di puluhan kota besar dan kabupaten di seluruh Indonesia, memudahkan proses klaim garansi tanpa harus mengirim unit ke luar kota.</p><p>- ASUS VIP Perfect Warranty: Untuk berbagai lini laptop resmi, ASUS menyertakan perlindungan ekstra pada tahun pertama yang menanggung hingga 80% biaya suku cadang akibat kerusakan tidak disengaja oleh pengguna (seperti ketumpahan cairan atau terjatuh).</p><p>- Garansi Komponen Resmi 3 Tahun: Mayoritas motherboard, kartu grafis, dan monitor ASUS yang didistribusikan secara resmi di Indonesia dilindungi masa garansi hingga 3 tahun penuh dengan dukungan pengecekan nomor seri (serial number) secara daring.</p><p><br></p><p>5. Panduan Membandingkan Harga Produk ASUS di Gudang PC</p><p>Karena tingginya popularitas merek ASUS di Indonesia, satu tipe produk yang sama sering kali dijual oleh puluhan hingga ratusan toko di berbagai platform e-commerce seperti Tokopedia, Shopee, TikTok Shop, dan Lazada dengan selisih harga yang cukup signifikan. Perbedaan harga tersebut umumnya dipengaruhi oleh promo potongan platform, status keanggotaan toko, hingga perbedaan varian memori atau paket bundling.</p><p>Gudang PC hadir sebagai direktori pembanding harga independen untuk membantu Anda menemukan penawaran terbaik sebelum bertransaksi. Berikut tips memaksimalkan pencarian produk ASUS melalui Gudang PC:</p><p>1. Cocokkan Kode Model (Part Number): Pada laptop atau motherboard ASUS, satu huruf berbeda pada kode seri (misalnya antara seri B550M-A dan B550M-K, atau kode prosesor pada Vivobook) menandakan perbedaan spesifikasi slot maupun generasi komponen. Pastikan Anda mengecek nomor model lengkap yang tertera di halaman spesifikasi produk Gudang PC.</p><p>2. Bandingkan Harga Lintas Marketplace: Gunakan tabel perbandingan toko di setiap halaman produk Gudang PC untuk melihat perbandingan harga terkini antar penjual resmi dan rekanan tepercaya di Tokopedia, Shopee, dan TikTok Shop dalam satu layar.</p><p>3. Pastikan Status Garansi Resmi Indonesia: Selalu utamakan toko dengan reputasi terverifikasi (Official Store atau Power Merchant/Mall) untuk memastikan unit yang Anda beli dilindungi garansi resmi distributor Indonesia, bukan barang rekondisi atau garansi tidak resmi.</p><p><br></p><p>6. Pertanyaan yang Sering Diajukan (FAQ) Seputar Produk ASUS</p><p>Apakah semua produk ASUS di Gudang PC bergaransi resmi Indonesia?</p><p>Gudang PC mengindeks penawaran produk ASUS dari berbagai toko resmi (Official Store) dan penjual tepercaya di marketplace Indonesia. Sebelum melakukan checkout di marketplace tujuan, pastikan Anda membaca keterangan garansi resmi pada deskripsi toko masing-masing.</p><p>Apa perbedaan utama antara seri ASUS TUF Gaming dan ASUS ROG?</p><p>ASUS TUF Gaming dirancang untuk menawarkan durabilitas tangguh dengan standar ketahanan militer dan rasio harga-performa yang ekonomis bagi gamer arus utama. Sementara itu, ASUS ROG (Republic of Gamers) merupakan lini flagship yang membawa material premium, sistem pendingin paling canggih, fitur overclocking mendalam, serta spesifikasi tertinggi tanpa kompromi.</p><p>Bagaimana cara memeriksa keaslian garansi laptop atau komponen ASUS?</p><p>Anda dapat mengecek status dan masa berlaku garansi resmi ASUS secara mandiri dengan memasukkan Serial Number (nomor seri yang tertera pada stiker bodi perangkat atau kotak kemasan) melalui situs resmi pemeriksaan status garansi ASUS Indonesia.</p><p>Di marketplace mana saja harga produk ASUS dibandingkan oleh Gudang PC?</p><p>Gudang PC mengumpulkan dan memperbarui data harga produk ASUS dari berbagai marketplace utama di Indonesia, meliputi Tokopedia, Shopee, TikTok Shop, Lazada, serta toko komputer rekanan resmi.</p>', 'published', 1, 1, '2026-12-01 03:05:48', '2026-12-02 22:31:38'),
(2, 'Acer', 'acer', '/uploads/brands/brand_1796119572_b402d831.webp', '', '', 'published', 1, NULL, '2026-12-01 03:06:12', '2026-12-01 03:06:12'),
(3, 'Lenovo', 'lenovo', '/uploads/brands/brand_1796119607_70f045ea.webp', '', '', 'published', 1, NULL, '2026-12-01 03:06:48', '2026-12-01 03:06:48'),
(4, 'HP', 'hp-hewlett-packard', '/uploads/brands/brand_1796119728_c923a370.webp', '', '', 'published', 1, 1, '2026-12-01 03:08:49', '2026-12-01 03:37:13'),
(5, 'Dell', 'dell', '/uploads/brands/brand_1796119756_8bb593e4.webp', '', '', 'published', 1, NULL, '2026-12-01 03:09:16', '2026-12-01 03:09:16'),
(6, 'GIGABYTE', 'gigabyte', '/uploads/brands/brand_1796119874_01220e5e.webp', '', '', 'published', 1, 1, '2026-12-01 03:11:14', '2026-12-01 03:37:00'),
(7, 'Xiaomi', 'xiaomi', '/uploads/brands/brand_1796119908_b06ac8ab.webp', '', '', 'published', 1, NULL, '2026-12-01 03:11:48', '2026-12-01 03:11:48'),
(8, 'Vivo', 'vivo', '/uploads/brands/brand_1796119941_0d8552b8.webp', '', '', 'published', 1, NULL, '2026-12-01 03:12:22', '2026-12-01 03:12:22'),
(9, 'Sony', 'sony', '/uploads/brands/brand_1796119969_d365fd77.webp', '', '', 'published', 1, NULL, '2026-12-01 03:12:49', '2026-12-01 03:12:49'),
(10, 'Microsoft', 'microsoft', '/uploads/brands/brand_1796120751_1771108d.webp', '', '', 'published', 1, 1, '2026-12-01 03:13:10', '2026-12-01 03:25:51'),
(11, 'LG', 'lg', '/uploads/brands/brand_1796120011_66989a05.webp', '', '', 'published', 1, NULL, '2026-12-01 03:13:31', '2026-12-01 03:13:31'),
(12, 'Samsung', 'samsung', '/uploads/brands/brand_1796120090_791a7167.webp', '', '', 'published', 1, NULL, '2026-12-01 03:14:50', '2026-12-01 03:14:50'),
(13, 'Apple', 'apple', '/uploads/brands/brand_1796120103_682d3efe.webp', '', '', 'published', 1, NULL, '2026-12-01 03:15:04', '2026-12-01 03:15:04'),
(14, 'Anker', 'anker', '/uploads/brands/brand_1796120149_0ee2d10b.webp', '', '', 'published', 1, NULL, '2026-12-01 03:15:50', '2026-12-01 03:15:50'),
(15, 'Logitech', 'logitech', '/uploads/brands/brand_1796120171_fbcce62b.webp', '', '', 'published', 1, NULL, '2026-12-01 03:16:11', '2026-12-01 03:16:11'),
(16, 'Adata', 'adata', '/uploads/brands/brand_1796120199_4e5e8121.webp', '', '', 'published', 1, NULL, '2026-12-01 03:16:39', '2026-12-01 03:16:39'),
(17, 'Kingston', 'kingston', '/uploads/brands/brand_1796120251_1767e876.webp', '', '', 'published', 1, NULL, '2026-12-01 03:17:31', '2026-12-01 03:17:31'),
(18, 'TP Link', 'tp-link', '/uploads/brands/brand_1796120275_29d9b133.webp', '', '', 'published', 1, NULL, '2026-12-01 03:17:55', '2026-12-01 03:17:55'),
(19, 'Epson', 'epson', '/uploads/brands/brand_1796120302_d187392c.webp', '', '', 'published', 1, NULL, '2026-12-01 03:18:22', '2026-12-01 03:18:22'),
(20, 'Bardi', 'bardi', '/uploads/brands/brand_1796120399_04ab72cf.webp', '', '', 'published', 1, NULL, '2026-12-01 03:19:59', '2026-12-01 03:19:59'),
(21, 'Intel', 'intel', '/uploads/brands/brand_1796120645_905f5981.webp', '', '', 'published', 1, NULL, '2026-12-01 03:24:05', '2026-12-01 03:24:05'),
(22, 'AMD', 'amd', '/uploads/brands/brand_1796120662_e955b057.webp', '', '', 'published', 1, NULL, '2026-12-01 03:24:25', '2026-12-01 03:24:25'),
(23, 'MSI', 'msi', '/uploads/brands/brand_1796120678_d631d71f.webp', '', '', 'published', 1, NULL, '2026-12-01 03:24:39', '2026-12-01 03:24:39'),
(24, 'NVIDIA', 'nvidia', '/uploads/brands/brand_1796120693_af2738b7.webp', '', '', 'published', 1, 1, '2026-12-01 03:24:53', '2026-12-01 03:37:44');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `parent_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `sort_order`, `status`, `created_at`, `updated_at`, `image`, `image_alt`) VALUES
(1, NULL, 'Laptops And Tablets', 'laptops-tablets', '', 0, 'published', '2026-12-01 01:54:57', '2026-12-01 02:28:49', '/uploads/categories/category_1796117329_cb3a6c0f.webp', 'Laptops And Tablets Gudang PC'),
(2, NULL, 'PC Components', 'pc-components', '', 0, 'published', '2026-12-01 01:57:58', '2026-12-01 02:36:13', '/uploads/categories/category_1796117773_eded35ad.webp', 'PC Components Gudang PC'),
(3, NULL, 'Desktop And Complete Systems', 'desktop-and-complete-systems', '', 0, 'published', '2026-12-01 01:58:14', '2026-12-01 02:27:04', '/uploads/categories/category_1796117224_d4526685.webp', 'Desktop And Complete Systems'),
(4, NULL, 'Mobile Phones', 'mobile-phones', '', 0, 'published', '2026-12-01 01:59:28', '2026-12-01 02:29:35', '/uploads/categories/category_1796117375_bf0035f6.webp', 'Mobile Phones Gudang PC'),
(5, NULL, 'Wearables', 'wearables', '', 0, 'published', '2026-12-01 01:59:44', '2026-12-01 02:38:36', '/uploads/categories/category_1796117916_da7f6ac5.webp', 'Wearables Gudang PC'),
(6, NULL, 'Audio', 'audio', '', 0, 'published', '2026-12-01 01:59:58', '2026-12-01 02:26:04', '/uploads/categories/category_1796117164_3b4b9088.webp', 'Audio Gudang PC'),
(7, NULL, 'Peripherals', 'peripherals', '', 0, 'published', '2026-12-01 02:00:21', '2026-12-01 02:36:55', '/uploads/categories/category_1796117815_0f9c8986.webp', 'Peripherals Gudang PC'),
(8, NULL, 'Monitors And Displays', 'monitors-and-displays', '', 0, 'published', '2026-12-01 02:00:37', '2026-12-01 02:29:55', '/uploads/categories/category_1796117395_f7551eda.webp', 'Monitors And Displays Gudang PC'),
(9, NULL, 'Gaming', 'gaming', '', 0, 'published', '2026-12-01 02:00:52', '2026-12-01 02:27:22', '/uploads/categories/category_1796117242_b7ad2b9e.webp', 'Gaming Gudang PC'),
(10, NULL, 'Storage And Memory Cards', 'storage-and-memory-cards', '', 0, 'published', '2026-12-01 02:01:07', '2026-12-01 02:36:35', '/uploads/categories/category_1796117795_c79a267f.webp', 'Storage And Memory Cards Gudang PC'),
(11, NULL, 'Networking', 'networking', '', 0, 'published', '2026-12-01 02:01:19', '2026-12-01 02:35:44', '/uploads/categories/category_1796117744_2189a28d.webp', 'Networking Gudang PC'),
(12, NULL, 'Printers And Office', 'printers-and-office', '', 0, 'published', '2026-12-01 02:01:41', '2026-12-01 02:38:10', '/uploads/categories/category_1796117890_1f3745c1.webp', 'Printers And Office Gudang PC'),
(13, NULL, 'Power And Accessories', 'power-and-accessories', '', 0, 'published', '2026-12-01 02:01:56', '2026-12-01 02:37:50', '/uploads/categories/category_1796117870_36c738f9.webp', 'Power And Accessories Gudang PC'),
(14, NULL, 'Cameras And Smart Devices', 'cameras-and-smart-devices', '', 0, 'published', '2026-12-01 02:02:12', '2026-12-01 02:26:48', '/uploads/categories/category_1796117208_eeb76a62.webp', 'Cameras And Smart Devices Gudang PC');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `verification_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `store_id` int NOT NULL,
  `price_idr` bigint UNSIGNED NOT NULL,
  `affiliate_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_url` text COLLATE utf8mb4_unicode_ci,
  `seller_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `in_stock` tinyint(1) DEFAULT '1',
  `last_checked_at` datetime DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `seller_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seller_rating` decimal(3,2) DEFAULT NULL,
  `vendor_id` int DEFAULT NULL,
  `product_rating` decimal(3,2) DEFAULT NULL,
  `sold_count` int DEFAULT NULL,
  `external_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offer_clicks`
--

CREATE TABLE `offer_clicks` (
  `id` int NOT NULL,
  `offer_id` int NOT NULL,
  `clicked_at` datetime NOT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `price_history`
--

CREATE TABLE `price_history` (
  `id` int NOT NULL,
  `offer_id` int NOT NULL,
  `price_idr` bigint UNSIGNED NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `brand_id` int DEFAULT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `search_tags` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rate_limits`
--

CREATE TABLE `rate_limits` (
  `id` int UNSIGNED NOT NULL,
  `bucket` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempt_count` int UNSIGNED NOT NULL DEFAULT '1',
  `window_start` int UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `search_cache`
--

CREATE TABLE `search_cache` (
  `id` int NOT NULL,
  `query_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `query_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ai_response_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `result_count` int DEFAULT '0',
  `is_indexed` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Table structure for table `search_landing_pages`
--

CREATE TABLE `search_landing_pages` (
  `id` int NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `query_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_promoted` tinyint(1) NOT NULL DEFAULT '0',
  `promoted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seo_meta`
--

CREATE TABLE `seo_meta` (
  `id` int NOT NULL,
  `meta_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_id` int NOT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots_tag` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'index, follow',
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text COLLATE utf8mb4_unicode_ci,
  `schema_markup` text COLLATE utf8mb4_unicode_ci,
  `custom_head_tags` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `custom_body` text COLLATE utf8mb4_unicode_ci,
  `custom_footer` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seo_meta`
--

INSERT INTO `seo_meta` (`id`, `meta_type`, `meta_id`, `seo_title`, `seo_description`, `canonical_url`, `robots_tag`, `og_title`, `og_description`, `og_image`, `twitter_title`, `twitter_description`, `schema_markup`, `custom_head_tags`, `created_at`, `updated_at`, `custom_body`, `custom_footer`) VALUES
(22, 'category', 6, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:26:04', '2026-12-01 02:26:04', '', ''),
(23, 'category', 14, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:26:48', '2026-12-01 02:26:48', '', ''),
(24, 'category', 3, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:27:04', '2026-12-01 02:27:04', '', ''),
(25, 'category', 9, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:27:22', '2026-12-01 02:27:22', '', ''),
(26, 'category', 1, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:28:49', '2026-12-01 02:28:49', '', ''),
(27, 'category', 4, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:29:35', '2026-12-01 02:29:35', '', ''),
(28, 'category', 8, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:29:55', '2026-12-01 02:29:55', '', ''),
(29, 'category', 11, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:35:44', '2026-12-01 02:35:44', '', ''),
(30, 'category', 2, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:36:13', '2026-12-01 02:36:13', '', ''),
(31, 'category', 10, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:36:35', '2026-12-01 02:36:35', '', ''),
(32, 'category', 7, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:36:55', '2026-12-01 02:36:55', '', ''),
(33, 'category', 13, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:37:50', '2026-12-01 02:37:50', '', ''),
(34, 'category', 12, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:38:10', '2026-12-01 02:38:10', '', ''),
(35, 'category', 5, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:38:36', '2026-12-01 02:38:36', '', ''),
(36, 'brand', 1, 'Harga Produk ASUS Terbaru & Resmi - Gudang PC', 'Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.', '', 'index, follow', NULL, 'Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.', NULL, NULL, 'Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Brand\",\"@id\":\"https://gudangpc.com/brand/asus#brand\",\"name\":\"ASUS\",\"alternateName\":[\"ASUSTeK Computer Inc.\",\"ASUS Indonesia\",\"Republic of Gamers\",\"ROG\"],\"url\":\"https://gudangpc.com/brand/asus\",\"sameAs\":[\"https://www.asus.com/id/\",\"https://www.asus.com/id/store/\",\"https://en.wikipedia.org/wiki/Asus\"],\"description\":\"ASUS (ASUSTeK Computer Inc.) adalah perusahaan teknologi multinasional asal Taiwan yang memproduksi motherboard, laptop, kartu grafis, monitor, desktop, router jaringan, periferal gaming, dan smartphone.\"},{\"@type\":\"CollectionPage\",\"@id\":\"https://gudangpc.com/brand/asus#webpage\",\"url\":\"https://gudangpc.com/brand/asus\",\"name\":\"Harga Produk ASUS Terbaru \\u0026 Resmi - Gudang PC\",\"description\":\"Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.\",\"inLanguage\":\"id-ID\",\"about\":{\"@id\":\"https://gudangpc.com/brand/asus#brand\"},\"isPartOf\":{\"@type\":\"WebSite\",\"@id\":\"https://gudangpc.com/#website\",\"name\":\"Gudang PC\",\"url\":\"https://gudangpc.com/\"},\"breadcrumb\":{\"@id\":\"https://gudangpc.com/brand/asus#breadcrumb\"}},{\"@type\":\"BreadcrumbList\",\"@id\":\"https://gudangpc.com/brand/asus#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Beranda\",\"item\":\"https://gudangpc.com/\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Merek\",\"item\":\"https://gudangpc.com/brands\"},{\"@type\":\"ListItem\",\"position\":3,\"name\":\"ASUS\",\"item\":\"https://gudangpc.com/brand/asus\"}]}]}', '', '2026-12-01 03:05:48', '2026-12-02 22:31:38', '', ''),
(37, 'brand', 2, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:06:12', '2026-12-01 03:06:12', '', ''),
(38, 'brand', 3, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:06:48', '2026-12-01 03:06:48', '', ''),
(39, 'brand', 4, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:08:49', '2026-12-01 03:37:13', '', ''),
(40, 'brand', 5, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:09:16', '2026-12-01 03:09:16', '', ''),
(41, 'brand', 6, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:11:14', '2026-12-01 03:37:00', '', ''),
(42, 'brand', 7, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:11:48', '2026-12-01 03:11:48', '', ''),
(43, 'brand', 8, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:12:22', '2026-12-01 03:12:22', '', ''),
(44, 'brand', 9, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:12:49', '2026-12-01 03:12:49', '', ''),
(45, 'brand', 10, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:13:10', '2026-12-01 03:25:51', '', ''),
(46, 'brand', 11, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:13:31', '2026-12-01 03:13:31', '', ''),
(47, 'brand', 12, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:14:50', '2026-12-01 03:14:50', '', ''),
(48, 'brand', 13, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:15:04', '2026-12-01 03:15:04', '', ''),
(49, 'brand', 14, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:15:50', '2026-12-01 03:15:50', '', ''),
(50, 'brand', 15, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:16:11', '2026-12-01 03:16:11', '', ''),
(51, 'brand', 16, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:16:39', '2026-12-01 03:16:39', '', ''),
(52, 'brand', 17, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:17:31', '2026-12-01 03:17:31', '', ''),
(53, 'brand', 18, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:17:55', '2026-12-01 03:17:55', '', ''),
(54, 'brand', 19, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:18:22', '2026-12-01 03:18:22', '', ''),
(55, 'brand', 20, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:19:59', '2026-12-01 03:19:59', '', ''),
(56, 'brand', 21, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:24:05', '2026-12-01 03:24:05', '', ''),
(57, 'brand', 22, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:24:25', '2026-12-01 03:24:25', '', ''),
(58, 'brand', 23, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:24:39', '2026-12-01 03:24:39', '', ''),
(59, 'brand', 24, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:24:53', '2026-12-01 03:37:44', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `affiliate_url_template` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `last_login_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `username`, `password`, `role`, `avatar`, `created_at`, `updated_at`, `is_verified`, `last_login_at`) VALUES
(1, '+6281211532856', 'root', '$argon2id$v=19$m=65536,t=4,p=1$VkFoT3VuWjFlTmtGY2xWbA$AIRblvhZNMYXAZbJjh8uqHnV2m3+1cIQ1v9kxByOGUA', 'root', '/uploads/avatars/avatar_2_1794305045.jpg', '2026-11-09 18:14:28', '2026-12-02 21:02:07', 1, '2026-12-03 04:02:07');

-- --------------------------------------------------------

--
-- Table structure for table `user_social_accounts`
--

CREATE TABLE `user_social_accounts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int NOT NULL,
  `store_id` int NOT NULL,
  `location_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` decimal(3,2) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `store_rating` decimal(3,2) DEFAULT NULL,
  `priority_rank` int NOT NULL DEFAULT '0',
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int NOT NULL,
  `member_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_vendor` (`product_id`,`vendor_id`),
  ADD UNIQUE KEY `offers_store_external` (`store_id`,`external_id`),
  ADD KEY `store_id` (`store_id`),
  ADD KEY `offers_ibfk_3` (`vendor_id`);

--
-- Indexes for table `offer_clicks`
--
ALTER TABLE `offer_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offer_id` (`offer_id`);

--
-- Indexes for table `price_history`
--
ALTER TABLE `price_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_price_history_offer_recorded` (`offer_id`,`recorded_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `rate_limits`
--
ALTER TABLE `rate_limits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_bucket_action` (`bucket`,`action`),
  ADD KEY `idx_window` (`window_start`);

--
-- Indexes for table `search_cache`
--
ALTER TABLE `search_cache`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `query_text` (`query_text`),
  ADD UNIQUE KEY `query_slug` (`query_slug`);

--
-- Indexes for table `search_landing_pages`
--
ALTER TABLE `search_landing_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slug` (`slug`),
  ADD KEY `idx_query_text` (`query_text`),
  ADD KEY `idx_promoted` (`is_promoted`);

--
-- Indexes for table `seo_meta`
--
ALTER TABLE `seo_meta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meta_link` (`meta_type`,`meta_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_social_accounts`
--
ALTER TABLE `user_social_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_provider_provider_id` (`provider`,`provider_id`),
  ADD KEY `idx_social_user` (`user_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `store_id` (`store_id`),
  ADD KEY `vendors_location_id` (`location_id`),
  ADD KEY `priority_rank` (`priority_rank`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_member_product` (`member_id`,`product_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offer_clicks`
--
ALTER TABLE `offer_clicks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `price_history`
--
ALTER TABLE `price_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rate_limits`
--
ALTER TABLE `rate_limits`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `search_cache`
--
ALTER TABLE `search_cache`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `search_landing_pages`
--
ALTER TABLE `search_landing_pages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seo_meta`
--
ALTER TABLE `seo_meta`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_social_accounts`
--
ALTER TABLE `user_social_accounts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offers_ibfk_2` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  ADD CONSTRAINT `offers_ibfk_3` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `offer_clicks`
--
ALTER TABLE `offer_clicks`
  ADD CONSTRAINT `offer_clicks_ibfk_1` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `price_history`
--
ALTER TABLE `price_history`
  ADD CONSTRAINT `price_history_ibfk_1` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_social_accounts`
--
ALTER TABLE `user_social_accounts`
  ADD CONSTRAINT `fk_social_user` FOREIGN KEY (`user_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `vendors_ibfk_1` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  ADD CONSTRAINT `vendors_location_fk` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
