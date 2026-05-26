<?php
session_start();
require_once 'config/database.php';

// Ambil kota dari DB untuk form pencarian
$kota_list = [];
$kota_by_provinsi = [];
try {
    $kota_list = dbRows("SELECT * FROM kota WHERE aktif = 1 ORDER BY provinsi, nama");
    foreach ($kota_list as $k) {
        $kota_by_provinsi[$k['provinsi']][] = $k;
    }
} catch (Exception $e) {
    // fallback jika DB belum ada
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaShuttle - Travel & Shuttle Pulau Jawa</title>
    <link rel="icon" type="image/png" href="foto/logo-black.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="has-public-sidebar has-hero">

<!-- SIDEBAR OVERLAY -->
<div class="pub-sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- PUBLIC SIDEBAR -->
<aside class="pub-sidebar" id="pubSidebar">
    <div class="pub-sidebar-header">
        <div class="pub-sidebar-logo">
            <img src="foto/logo-white.png" alt="NusaShuttle">
            <span>NusaShuttle</span>
        </div>
        <button class="pub-sidebar-close" onclick="closeSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <?php
    // Deteksi siapa yang login: user biasa atau admin
    $_logged_name = null;
    $_logged_role = null;
    $_logged_dash = 'dashboard.php';
    if (isset($_SESSION['user'])) {
        $_logged_name = $_SESSION['user']['name'];
        $_logged_role = ucfirst($_SESSION['user']['role']);
        $_logged_dash = 'dashboard.php';
    } elseif (isset($_SESSION['admin'])) {
        $_logged_name = $_SESSION['admin']['name'];
        $_logged_role = ucfirst($_SESSION['admin']['level']);
        $_logged_dash = 'admin/dashboard.php';
    }
    ?>
    <?php if ($_logged_name): ?>
    <div class="pub-sidebar-user">
        <div class="pub-user-avatar"><?= strtoupper(substr($_logged_name, 0, 1)) ?></div>
        <div>
            <strong><?= htmlspecialchars($_logged_name) ?></strong>
            <span><?= htmlspecialchars($_logged_role) ?></span>
        </div>
    </div>
    <?php endif; ?>

    <nav class="pub-sidebar-nav">
        <div class="pub-nav-group">
            <span class="pub-nav-label">Menu Utama</span>
            <a href="index.php" class="pub-nav-link active" onclick="closeSidebar()">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="jadwal.php" class="pub-nav-link" onclick="closeSidebar()">
                <i class="fas fa-map-marked-alt"></i> Destinasi
            </a>
            <a href="#services" class="pub-nav-link" onclick="closeSidebar()">
                <i class="fas fa-concierge-bell"></i> Layanan
            </a>
            <a href="#about" class="pub-nav-link" onclick="closeSidebar()">
                <i class="fas fa-info-circle"></i> Tentang Kami
            </a>
            <a href="#blog" class="pub-nav-link" onclick="closeSidebar()">
                <i class="fas fa-newspaper"></i> Berita Travel
            </a>
            <a href="#contact" class="pub-nav-link" onclick="closeSidebar()">
                <i class="fas fa-envelope"></i> Kontak
            </a>
        </div>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Pemesanan</span>
            <a href="jadwal.php" class="pub-nav-link">
                <i class="fas fa-calendar-alt"></i> Jadwal Shuttle
            </a>
        </div>
        <?php if ($_logged_name): ?>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Akun</span>
            <a href="<?= $_logged_dash ?>" class="pub-nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="logout.php" class="pub-nav-link pub-nav-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        <?php else: ?>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Akun</span>
            <a href='login-user.php' class="pub-nav-link">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </a>
            <a href="register.php" class="pub-nav-link">
                <i class="fas fa-user-plus"></i> Daftar
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="pub-sidebar-footer">
        <div class="pub-sidebar-contact">
            <i class="fab fa-whatsapp"></i>
            <span>+62 812-3456-7890</span>
        </div>
        <div class="pub-social">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
</aside>

<!-- TOP BAR (trigger button) -->
<header class="pub-topbar" id="pubTopbar">
    <button class="pub-menu-btn" onclick="openSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    <a href="index.php" class="pub-topbar-logo">
        <img src="foto/logo-white.png" alt="NusaShuttle" class="pub-topbar-logo-img pub-logo-white">
        <img src="foto/logo-black.png" alt="NusaShuttle" class="pub-topbar-logo-img pub-logo-dark">
        <span>NusaShuttle</span>
    </a>
    <div class="pub-topbar-actions">
        <a href="jadwal.php" class="btn btn-primary btn-sm">
            <i class="fas fa-search"></i> Cari Jadwal
        </a>
        <?php if ($_logged_name): ?>
        <a href="<?= $_logged_dash ?>" class="pub-topbar-user">
            <div class="pub-topbar-avatar"><?= strtoupper(substr($_logged_name, 0, 1)) ?></div>
        </a>
        <?php else: ?>
        <a href='login-user.php' class="btn btn-outline btn-sm">Masuk</a>
        <?php endif; ?>
    </div>
</header>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="foto/video-indonesia.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge"><i class="fas fa-map"></i> #1 Travel Shuttle Pulau Jawa</div>
        <h1 class="hero-title">Perjalanan Nyaman<br>di Seluruh <span class="text-gradient">Pulau Jawa</span></h1>
        <p class="hero-subtitle">Shuttle terpercaya menghubungkan kota-kota di Jawa Timur, Jawa Tengah, Jawa Barat, Yogyakarta, dan Jakarta  cepat, aman, dan terjangkau.</p>
        <div class="hero-buttons">
            <a href="jadwal.php" class="btn btn-primary btn-lg"><i class="fas fa-search"></i> Cari Jadwal</a>
            <a href="#about" class="btn btn-glass btn-lg"><i class="fas fa-play-circle"></i> Pelajari Lebih</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-number">50K+</span>
                <span class="stat-label">Penumpang</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">26</span>
                <span class="stat-label">Kota Jawa</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">150+</span>
                <span class="stat-label">Rute</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">98%</span>
                <span class="stat-label">Kepuasan</span>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <a href="#search"><i class="fas fa-chevron-down"></i></a>
    </div>
</section>

<!-- SEARCH SECTION -->
<section class="search-section" id="search">
    <div class="container">
        <div class="search-card">
            <div class="search-tabs">
                <button class="search-tab active" data-tab="oneway"><i class="fas fa-arrow-right"></i> Sekali Jalan</button>
                <button class="search-tab" data-tab="roundtrip"><i class="fas fa-exchange-alt"></i> Pulang Pergi</button>
            </div>
            <form action="jadwal.php" method="GET" class="search-form">
                <div class="search-fields">
                    <div class="search-field">
                        <label><i class="fas fa-map-marker-alt"></i> Dari</label>
                        <select name="from" required>
                            <option value="">Pilih Kota Asal</option>
                            <?php if($kota_by_provinsi): ?>
                            <?php foreach($kota_by_provinsi as $prov => $kota_arr): ?>
                            <optgroup label="<?= htmlspecialchars($prov) ?>">
                                <?php foreach($kota_arr as $k): ?>
                                <option value="<?= $k['kode'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <option value="SBY">Surabaya</option>
                            <option value="MLG">Malang</option>
                            <option value="JKT">Jakarta</option>
                            <option value="BDG">Bandung</option>
                            <option value="SMG">Semarang</option>
                            <option value="YGY">Yogyakarta</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="swap-btn" onclick="swapLocations()">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div class="search-field">
                        <label><i class="fas fa-map-pin"></i> Ke</label>
                        <select name="to" required>
                            <option value="">Pilih Kota Tujuan</option>
                            <?php if($kota_by_provinsi): ?>
                            <?php foreach($kota_by_provinsi as $prov => $kota_arr): ?>
                            <optgroup label="<?= htmlspecialchars($prov) ?>">
                                <?php foreach($kota_arr as $k): ?>
                                <option value="<?= $k['kode'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <option value="SBY">Surabaya</option>
                            <option value="MLG">Malang</option>
                            <option value="JKT">Jakarta</option>
                            <option value="BDG">Bandung</option>
                            <option value="SMG">Semarang</option>
                            <option value="YGY">Yogyakarta</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="search-field">
                        <label><i class="fas fa-calendar-alt"></i> Tanggal</label>
                        <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="search-field">
                        <label><i class="fas fa-users"></i> Penumpang</label>
                        <select name="passengers">
                            <option value="1">1 Penumpang</option>
                            <option value="2">2 Penumpang</option>
                            <option value="3">3 Penumpang</option>
                            <option value="4">4 Penumpang</option>
                            <option value="5">5 Penumpang</option>
                            <option value="6">6 Penumpang</option>
                            <option value="7">7 Penumpang</option>
                            <option value="8">8 Penumpang</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-search">
                        <i class="fas fa-search"></i> Cari Shuttle
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="services" id="services">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Layanan Kami</span>
            <h2 class="section-title">Mengapa Pilih <span class="text-primary">NusaShuttle?</span></h2>
            <p class="section-subtitle">Shuttle terbaik untuk perjalanan antar kota di Pulau Jawa</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Aman & Terpercaya</h3>
                <p>Armada kami dilengkapi GPS tracking dan pengemudi berpengalaman bersertifikat.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-wifi"></i></div>
                <h3>WiFi Gratis</h3>
                <p>Nikmati koneksi internet cepat selama perjalanan tanpa biaya tambahan.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-snowflake"></i></div>
                <h3>AC Sejuk</h3>
                <p>Sistem pendingin udara modern untuk kenyamanan perjalanan Anda.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-clock"></i></div>
                <h3>Tepat Waktu</h3>
                <p>Komitmen kami adalah ketepatan waktu keberangkatan dan kedatangan.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-headset"></i></div>
                <h3>Support 24/7</h3>
                <p>Tim customer service kami siap membantu Anda kapan saja dan di mana saja.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-tag"></i></div>
                <h3>Harga Terjangkau</h3>
                <p>Tarif kompetitif dengan kualitas layanan premium untuk semua kalangan.</p>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-images">
                <div class="about-img-main">
                    <img src="foto/foto5.jpg" alt="About NusaShuttle">
                </div>
                <div class="about-img-secondary">
                    <img src="foto/foto6.jpg" alt="Shuttle Interior">
                </div>
                <div class="about-badge-float">
                    <i class="fas fa-award"></i>
                    <span>10+ Tahun Pengalaman</span>
                </div>
            </div>
            <div class="about-content">
                <span class="section-badge">Tentang Kami</span>
                <h2 class="section-title">Shuttle Antar Kota <span class="text-primary">Pulau Jawa</span></h2>
                <p>NusaShuttle hadir sejak 2014 sebagai solusi transportasi shuttle terpercaya di Pulau Jawa. Melayani rute dari Jakarta hingga Banyuwangi, kami telah mengantarkan lebih dari 50.000 penumpang setiap tahunnya.</p>
                <p>Dengan armada modern dan pengemudi profesional bersertifikat, kami menghubungkan 26 kota di Jawa Barat, Jawa Tengah, DI Yogyakarta, Jawa Timur, dan DKI Jakarta.</p>
                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Armada modern & terawat</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Pengemudi bersertifikat</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Asuransi perjalanan</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Booking online 24 jam</span>
                    </div>
                </div>
                <a href="jadwal.php" class="btn btn-primary btn-lg">Pesan Sekarang <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- BERITA TRAVEL -->
<section class="blog" id="blog">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Berita & Info Travel</span>
            <h2 class="section-title">Berita Seputar <span class="text-primary">Perjalanan & Wisata</span></h2>
            <p class="section-subtitle">Update terkini seputar destinasi wisata, tips perjalanan, dan info transportasi Pulau Jawa</p>
        </div>
        <div class="blog-grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr))">
            <div class="blog-card" onclick="openBerita(0)" style="cursor:pointer">
                <div class="blog-img">
                    <img src="foto/blog1.jpg" alt="Berita Travel 1">
                    <span class="blog-category">Info Transportasi</span>
                </div>
                <div class="blog-content">
                    <span class="blog-date"><i class="fas fa-calendar"></i> 15 Mei 2026</span>
                    <h3>Tarif Shuttle Antar Kota Jawa Stabil di Musim Liburan 2026</h3>
                    <p>Memasuki musim liburan sekolah, operator shuttle di Pulau Jawa memastikan tarif tetap terjangkau. NusaShuttle menjamin tidak ada kenaikan harga selama periode Juni–Juli 2026.</p>
                    <span class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <div class="blog-card" onclick="openBerita(1)" style="cursor:pointer">
                <div class="blog-img">
                    <img src="foto/blog2.jpg" alt="Berita Travel 2">
                    <span class="blog-category">Destinasi Wisata</span>
                </div>
                <div class="blog-content">
                    <span class="blog-date"><i class="fas fa-calendar"></i> 10 Mei 2026</span>
                    <h3>5 Destinasi Wisata Baru di Jawa Timur yang Wajib Dikunjungi 2026</h3>
                    <p>Jawa Timur terus mengembangkan destinasi wisata baru. Dari ekowisata di Banyuwangi hingga wisata budaya di Malang, berikut rekomendasi terbaru untuk liburan Anda.</p>
                    <span class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <div class="blog-card" onclick="openBerita(2)" style="cursor:pointer">
                <div class="blog-img">
                    <img src="foto/foto3.jpg" alt="Berita Travel 3">
                    <span class="blog-category">Tips Perjalanan</span>
                </div>
                <div class="blog-content">
                    <span class="blog-date"><i class="fas fa-calendar"></i> 5 Mei 2026</span>
                    <h3>Panduan Lengkap Perjalanan Jakarta–Yogyakarta Naik Shuttle 2026</h3>
                    <p>Perjalanan Jakarta ke Yogyakarta kini semakin mudah dengan layanan shuttle langsung. Simak panduan lengkap mulai dari pemesanan tiket, titik penjemputan, hingga estimasi waktu tempuh.</p>
                    <span class="blog-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
        </div>
        <div style="text-align:center;margin-top:32px">
            <a href="jadwal.php" class="btn btn-primary btn-lg"><i class="fas fa-calendar-alt"></i> Lihat Semua Jadwal</a>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="contact" id="contact">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <span class="section-badge">Hubungi Kami</span>
                <h2 class="section-title">Ada Pertanyaan? <span class="text-primary">Kami Siap Membantu</span></h2>
                <div class="contact-items">
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Kantor Pusat</strong>
                            <p>Jl. Raya Darmo No. 123, Surabaya, Jawa Timur 60264</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Kantor Cabang</strong>
                            <p>Jl. Sudirman No. 45, Jakarta Pusat, DKI Jakarta</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <strong>Telepon</strong>
                            <p>+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <strong>Email</strong>
                            <p>info@nusashuttle.id</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <strong>WhatsApp</strong>
                            <p>+62 812-3456-7890</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-form-wrap">
                <form class="contact-form" action="https://formspree.io/f/xjgllkbnaku" method="POST" onsubmit="handleContact(event)">
                    <div class="form-group">
                        <input type="text" placeholder="Nama Lengkap" name="nama" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="Email" name="email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" placeholder="Subjek" name="subjek">
                    </div>
                    <div class="form-group">
                        <textarea name="pesan" placeholder="Pesan Anda..." rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="foto/logo-white.png" alt="NusaShuttle" class="footer-logo">
                <p>Shuttle antar kota terpercaya untuk perjalanan nyaman Anda di seluruh Pulau Jawa  dari Jakarta hingga Banyuwangi.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="jadwal.php">Jadwal Shuttle</a></li>
                    <li><a href="#">Sewa Armada</a></li>
                    <li><a href="#">Paket Wisata</a></li>
                    <li><a href="#">Transfer Bandara</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Perusahaan</h4>
                <ul>
                    <li><a href="#about">Tentang Kami</a></li>
                    <li><a href="#blog">Berita Travel</a></li>
                    <li><a href="#">Karir</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Rute Populer</h4>
                <ul>
                    <li><a href="jadwal.php?from=SBY&to=MLG">Surabaya  Malang</a></li>
                    <li><a href="jadwal.php?from=JKT&to=BDG">Jakarta  Bandung</a></li>
                    <li><a href="jadwal.php?from=SMG&to=YGY">Semarang  Yogyakarta</a></li>
                    <li><a href="jadwal.php?from=SLO&to=YGY">Solo  Yogyakarta</a></li>
                    <li><a href="jadwal.php?from=SBY&to=BWI">Surabaya  Banyuwangi</a></li>
                    <li><a href="jadwal.php?from=YGY&to=BDG">Yogyakarta  Bandung</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 NusaShuttle  Travel Shuttle Pulau Jawa. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

<!-- MODAL DETAIL BERITA -->
<div id="beritaModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);overflow-y:auto;padding:20px" onclick="closeBerita(event)">
    <div id="beritaBox" style="background:#fff;border-radius:16px;max-width:720px;margin:40px auto;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3)">
        <div id="beritaImgWrap" style="position:relative;height:280px;overflow:hidden">
            <img id="beritaImg" src="" alt="" style="width:100%;height:100%;object-fit:cover">
            <span id="beritaCat" style="position:absolute;top:16px;left:16px;background:#FF6B35;color:#fff;padding:5px 14px;border-radius:50px;font-size:.78rem;font-weight:700"></span>
            <button onclick="closeBeritaBtn()" style="position:absolute;top:14px;right:14px;background:rgba(0,0,0,.5);border:none;color:#fff;width:36px;height:36px;border-radius:50%;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding:28px 32px 32px">
            <span id="beritaTgl" style="font-size:.8rem;color:#888;display:block;margin-bottom:10px"></span>
            <h2 id="beritaJudul" style="font-size:1.4rem;font-weight:800;color:#1a1a2e;margin-bottom:16px;line-height:1.4"></h2>
            <div id="beritaIsi" style="font-size:.95rem;color:#444;line-height:1.8"></div>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
function openSidebar() {
    document.getElementById('pubSidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('pubSidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('active');
    document.body.style.overflow = '';
}
// Topbar scroll effect
window.addEventListener('scroll', () => {
    const tb = document.getElementById('pubTopbar');
    if(window.scrollY > 60) tb.classList.add('scrolled');
    else tb.classList.remove('scrolled');
});
// Active nav on scroll
window.addEventListener('scroll', () => {
    let current = '';
    document.querySelectorAll('section[id]').forEach(s => {
        if(window.scrollY >= s.offsetTop - 120) current = s.id;
    });
    document.querySelectorAll('.pub-nav-link').forEach(l => {
        l.classList.remove('active');
        if(l.getAttribute('href') === '#' + current) l.classList.add('active');
    });
});

// Contact form handler
function handleContact(e) {
    const btn = e.target.querySelector('button[type="submit"]');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    btn.disabled = true;
}

// Swap kota di form pencarian
function swapLocations() {
    const f = document.querySelector('.search-form select[name="from"]');
    const t = document.querySelector('.search-form select[name="to"]');
    if (f && t) { const tmp = f.value; f.value = t.value; t.value = tmp; }
}

// Data berita
const beritaData = [
    {
        img: 'foto/blog1.jpg',
        kategori: 'Info Transportasi',
        tanggal: '15 Mei 2026',
        judul: 'Tarif Shuttle Antar Kota Jawa Stabil di Musim Liburan 2026',
        isi: `<p>Memasuki musim liburan sekolah tahun 2026, seluruh operator shuttle di Pulau Jawa sepakat untuk menjaga stabilitas tarif demi kenyamanan masyarakat. NusaShuttle secara resmi mengumumkan tidak ada kenaikan harga tiket selama periode Juni hingga Juli 2026.</p>
        <p>Keputusan ini diambil setelah koordinasi intensif antara asosiasi transportasi darat dan pemerintah daerah. Langkah ini diharapkan mendorong lebih banyak masyarakat untuk bepergian menggunakan transportasi umum yang aman dan nyaman.</p>
        <p><strong>Poin penting yang perlu diketahui:</strong></p>
        <ul style="margin:12px 0 12px 20px;line-height:2">
            <li>Tarif berlaku sama untuk semua rute antar kota di Jawa</li>
            <li>Tidak ada biaya tambahan di hari libur nasional</li>
            <li>Promo early bird tetap tersedia untuk pemesanan 7 hari sebelumnya</li>
            <li>Armada tambahan disiapkan untuk rute-rute padat</li>
        </ul>
        <p>NusaShuttle juga menambah frekuensi keberangkatan pada rute-rute populer seperti Surabaya–Malang, Jakarta–Bandung, dan Yogyakarta–Semarang selama masa liburan berlangsung.</p>`
    },
    {
        img: 'foto/blog2.jpg',
        kategori: 'Destinasi Wisata',
        tanggal: '10 Mei 2026',
        judul: '5 Destinasi Wisata Baru di Jawa Timur yang Wajib Dikunjungi 2026',
        isi: `<p>Jawa Timur kembali membuktikan diri sebagai salah satu provinsi dengan perkembangan pariwisata paling pesat di Indonesia. Tahun 2026 ini, setidaknya ada 5 destinasi wisata baru yang resmi dibuka dan langsung menarik perhatian wisatawan lokal maupun mancanegara.</p>
        <p><strong>1. Ekowisata Mangrove Banyuwangi</strong><br>Kawasan mangrove seluas 120 hektar kini dilengkapi jembatan kayu sepanjang 2 km, spot foto instagramable, dan pusat edukasi lingkungan hidup.</p>
        <p><strong>2. Kampung Budaya Tengger, Probolinggo</strong><br>Desa wisata yang menampilkan kehidupan asli suku Tengger lengkap dengan pertunjukan seni tradisional dan kuliner khas setiap akhir pekan.</p>
        <p><strong>3. Taman Langit Bromo, Pasuruan</strong><br>Destinasi baru di ketinggian 2.400 mdpl dengan fasilitas glamping, observatorium mini, dan jalur trekking yang telah disertifikasi.</p>
        <p><strong>4. Pantai Watu Ulo Baru, Jember</strong><br>Pengembangan kawasan pantai dengan resort tepi laut, wahana air, dan pasar kuliner seafood yang beroperasi 24 jam.</p>
        <p><strong>5. Museum Batik Tulis Sidoarjo</strong><br>Museum interaktif yang memungkinkan pengunjung belajar langsung membuat batik tulis dari pengrajin berpengalaman.</p>
        <p>Semua destinasi di atas dapat dijangkau dengan mudah menggunakan layanan shuttle NusaShuttle dari berbagai kota di Jawa.</p>`
    },
    {
        img: 'foto/foto3.jpg',
        kategori: 'Tips Perjalanan',
        tanggal: '5 Mei 2026',
        judul: 'Panduan Lengkap Perjalanan Jakarta–Yogyakarta Naik Shuttle 2026',
        isi: `<p>Perjalanan dari Jakarta ke Yogyakarta menggunakan shuttle kini semakin diminati karena menawarkan kenyamanan door-to-door dengan harga yang jauh lebih terjangkau dibanding moda transportasi lainnya. Berikut panduan lengkap yang perlu Anda ketahui.</p>
        <p><strong>Estimasi Waktu & Jarak</strong><br>Jarak Jakarta–Yogyakarta sekitar 560 km dengan estimasi waktu tempuh 7–9 jam tergantung kondisi lalu lintas. Keberangkatan pagi hari sangat disarankan untuk menghindari kemacetan.</p>
        <p><strong>Titik Penjemputan di Jakarta</strong></p>
        <ul style="margin:8px 0 12px 20px;line-height:2">
            <li>Gambir (dekat Stasiun Gambir)</li>
            <li>Blok M, Jakarta Selatan</li>
            <li>Bekasi Timur (untuk wilayah Bekasi)</li>
            <li>Depok (untuk wilayah Depok & Bogor)</li>
        </ul>
        <p><strong>Titik Penurunan di Yogyakarta</strong></p>
        <ul style="margin:8px 0 12px 20px;line-height:2">
            <li>Malioboro (pusat kota)</li>
            <li>Bandara YIA (Kulon Progo)</li>
            <li>Prambanan (untuk wisata candi)</li>
            <li>UGM / Sleman (untuk area kampus)</li>
        </ul>
        <p><strong>Tips Perjalanan:</strong></p>
        <ul style="margin:8px 0 12px 20px;line-height:2">
            <li>Pesan tiket minimal 2 hari sebelum keberangkatan</li>
            <li>Bawa bekal ringan dan air minum secukupnya</li>
            <li>Gunakan pakaian yang nyaman untuk perjalanan panjang</li>
            <li>Konfirmasi titik jemput H-1 via WhatsApp ke nomor yang tertera di tiket</li>
        </ul>
        <p>Dengan NusaShuttle, perjalanan Jakarta–Yogyakarta menjadi pengalaman yang menyenangkan dan bebas ribet.</p>`
    }
];

function openBerita(idx) {
    const d = beritaData[idx];
    document.getElementById('beritaImg').src = d.img;
    document.getElementById('beritaImg').alt = d.judul;
    document.getElementById('beritaCat').textContent = d.kategori;
    document.getElementById('beritaTgl').innerHTML = '<i class="fas fa-calendar"></i> ' + d.tanggal;
    document.getElementById('beritaJudul').textContent = d.judul;
    document.getElementById('beritaIsi').innerHTML = d.isi;
    const modal = document.getElementById('beritaModal');
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}
function closeBerita(e) {
    if (e.target === document.getElementById('beritaModal')) closeBeritaBtn();
}
function closeBeritaBtn() {
    document.getElementById('beritaModal').style.display = 'none';
    document.body.style.overflow = '';
}
</script>
</body>
</html>
