<?php
session_start();
require_once 'config/database.php';

// Wajib login user atau admin untuk akses halaman jadwal
if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) {
    $_SESSION['redirect_after_login'] = 'jadwal.php?' . http_build_query($_GET);
    $_SESSION['toast'] = [
        'type' => 'warning',
        'msg'  => 'Silakan login terlebih dahulu untuk mencari jadwal.',
    ];
    header('Location: login-user.php');
    exit;
}

$from       = $_GET['from']       ?? '';
$to         = $_GET['to']         ?? '';
$date       = $_GET['date']       ?? date('Y-m-d');
$passengers = intval($_GET['passengers'] ?? 1);

// Validasi tanggal
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) < strtotime(date('Y-m-d'))) {
    $date = date('Y-m-d');
}

// Ambil semua kota aktif dari DB
$kota_list = dbRows("SELECT * FROM kota WHERE aktif = 1 ORDER BY provinsi, nama");

// Kelompokkan kota per provinsi untuk dropdown
$kota_by_provinsi = [];
foreach ($kota_list as $k) {
    $kota_by_provinsi[$k['provinsi']][] = $k;
}

// Cari jadwal dari DB
$filtered = [];
$error_db = false;

try {
    if ($from && $to) {
        // Cari jadwal berdasarkan kota asal & tujuan
        $sql = "
            SELECT
                j.id,
                j.jam_berangkat,
                j.jam_tiba,
                j.harga,
                j.hari_operasi,
                a.kode        AS armada_kode,
                a.nama        AS armada_nama,
                a.kelas,
                a.kapasitas,
                a.fasilitas,
                ka.kode       AS kode_asal,
                ka.nama       AS nama_asal,
                kt.kode       AS kode_tujuan,
                kt.nama       AS nama_tujuan,
                (a.kapasitas - COALESCE(
                    (SELECT COUNT(*) FROM kursi_terpesan kp
                     WHERE kp.jadwal_id = j.id AND kp.tanggal = :tanggal), 0
                )) AS sisa_kursi
            FROM jadwal j
            JOIN armada a  ON j.armada_id      = a.id
            JOIN kota  ka  ON j.kota_asal_id   = ka.id
            JOIN kota  kt  ON j.kota_tujuan_id = kt.id
            WHERE ka.kode = :from
              AND kt.kode = :to
              AND j.aktif = 1
            ORDER BY j.jam_berangkat ASC
        ";
        $filtered = dbRows($sql, [
            ':from'    => strtoupper($from),
            ':to'      => strtoupper($to),
            ':tanggal' => $date,
        ]);
    }
} catch (Exception $e) {
    $error_db = true;
}

// Helper: hitung durasi
function hitungDurasi(string $berangkat, string $tiba): string {
    $d1   = new DateTime($berangkat);
    $d2   = new DateTime($tiba);
    if ($d2 < $d1) $d2->modify('+1 day');
    $diff = $d1->diff($d2);
    return ($diff->h > 0 ? $diff->h . 'j ' : '') . $diff->i . 'm';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Keberangkatan - NusaShuttle Pulau Jawa</title>
    <link rel="icon" type="image/png" href="foto/logo-black.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="has-public-sidebar">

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
    $logged_name = $_SESSION['user']['name'] ?? $_SESSION['admin']['name'] ?? null;
    $logged_role = isset($_SESSION['user']) ? ucfirst($_SESSION['user']['role']) : (isset($_SESSION['admin']) ? ucfirst($_SESSION['admin']['level']) : null);
    $logged_dash = isset($_SESSION['admin']) ? 'admin/dashboard.php' : 'dashboard.php';
    ?>
    <?php if($logged_name): ?>
    <div class="pub-sidebar-user">
        <div class="pub-user-avatar"><?= strtoupper(substr($logged_name, 0, 1)) ?></div>
        <div>
            <strong><?= htmlspecialchars($logged_name) ?></strong>
            <span><?= htmlspecialchars($logged_role) ?></span>
        </div>
    </div>
    <?php endif; ?>
    <nav class="pub-sidebar-nav">
        <div class="pub-nav-group">
            <span class="pub-nav-label">Menu Utama</span>
            <a href="index.php" class="pub-nav-link"><i class="fas fa-home"></i> Beranda</a>
            <a href="index.php#destinations" class="pub-nav-link"><i class="fas fa-map-marked-alt"></i> Destinasi</a>
            <a href="index.php#services" class="pub-nav-link"><i class="fas fa-concierge-bell"></i> Layanan</a>
            <a href="index.php#about" class="pub-nav-link"><i class="fas fa-info-circle"></i> Tentang Kami</a>
            <a href="index.php#contact" class="pub-nav-link"><i class="fas fa-envelope"></i> Kontak</a>
        </div>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Pemesanan</span>
            <a href="jadwal.php" class="pub-nav-link active"><i class="fas fa-calendar-alt"></i> Jadwal Shuttle</a>
        </div>
        <?php if($logged_name): ?>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Akun</span>
            <a href="<?= $logged_dash ?>" class="pub-nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="logout.php" class="pub-nav-link pub-nav-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        <?php else: ?>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Akun</span>
            <a href='login-user.php' class="pub-nav-link"><i class="fas fa-sign-in-alt"></i> Masuk</a>
            <a href="register.php" class="pub-nav-link"><i class="fas fa-user-plus"></i> Daftar</a>
        </div>
        <?php endif; ?>
    </nav>
    <div class="pub-sidebar-footer">
        <div class="pub-sidebar-contact"><i class="fab fa-whatsapp"></i><span>+62 812-3456-7890</span></div>
        <div class="pub-social">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
</aside>

<!-- TOP BAR -->
<header class="pub-topbar scrolled" id="pubTopbar">
    <button class="pub-menu-btn" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <a href="index.php" class="pub-topbar-logo">
        <img src="foto/logo-black.png" alt="NusaShuttle" class="pub-topbar-logo-img pub-logo-dark">
        <span>NusaShuttle</span>
    </a>
    <div class="pub-topbar-actions">
        <?php if($logged_name): ?>
        <a href="<?= $logged_dash ?>" class="pub-topbar-user">
            <div class="pub-topbar-avatar"><?= strtoupper(substr($logged_name, 0, 1)) ?></div>
        </a>
        <?php else: ?>
        <a href='login-user.php' class="btn btn-outline-dark btn-sm">Masuk</a>
        <a href="register.php" class="btn btn-primary btn-sm">Daftar</a>
        <?php endif; ?>
    </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-calendar-alt"></i> Jadwal Keberangkatan</h1>
        <p>Rute shuttle antar kota di Pulau Jawa — Jawa Timur, Jawa Tengah, Jawa Barat, DI Yogyakarta & DKI Jakarta</p>
    </div>
</div>

<!-- SEARCH BAR -->
<div class="jadwal-search-wrap">
    <div class="container">
        <form method="GET" class="jadwal-search-form" id="searchForm">
            <div class="search-fields">
                <div class="search-field">
                    <label><i class="fas fa-map-marker-alt"></i> Dari</label>
                    <select name="from" id="selectFrom" required>
                        <option value="">Pilih Kota Asal</option>
                        <?php foreach($kota_by_provinsi as $prov => $kota_arr): ?>
                        <optgroup label="<?= htmlspecialchars($prov) ?>">
                            <?php foreach($kota_arr as $k): ?>
                            <option value="<?= $k['kode'] ?>" <?= strtoupper($from)===$k['kode']?'selected':'' ?>>
                                <?= htmlspecialchars($k['nama']) ?>
                            </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="swap-btn" onclick="swapSelect()" title="Tukar kota">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="search-field">
                    <label><i class="fas fa-map-pin"></i> Ke</label>
                    <select name="to" id="selectTo" required>
                        <option value="">Pilih Kota Tujuan</option>
                        <?php foreach($kota_by_provinsi as $prov => $kota_arr): ?>
                        <optgroup label="<?= htmlspecialchars($prov) ?>">
                            <?php foreach($kota_arr as $k): ?>
                            <option value="<?= $k['kode'] ?>" <?= strtoupper($to)===$k['kode']?'selected':'' ?>>
                                <?= htmlspecialchars($k['nama']) ?>
                            </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="search-field">
                    <label><i class="fas fa-calendar"></i> Tanggal</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" min="<?= date('Y-m-d') ?>">
                </div>
                <div class="search-field">
                    <label><i class="fas fa-users"></i> Penumpang</label>
                    <select name="passengers">
                        <?php for($i=1;$i<=8;$i++): ?>
                        <option value="<?= $i ?>" <?= $passengers==$i?'selected':'' ?>><?= $i ?> Penumpang</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-search">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- RUTE POPULER (tampil jika belum search) -->
<?php if(!$from && !$to):
// Ambil rute populer langsung dari database — harga termurah per rute
$rute_populer = [];
try {
    $rute_populer = dbRows("
        SELECT
            ka.kode AS kode_asal,   ka.nama AS nama_asal,
            kt.kode AS kode_tujuan, kt.nama AS nama_tujuan,
            MIN(j.harga) AS harga_min,
            COUNT(j.id)  AS jumlah_jadwal
        FROM jadwal j
        JOIN kota ka ON j.kota_asal_id   = ka.id
        JOIN kota kt ON j.kota_tujuan_id = kt.id
        WHERE j.aktif = 1
        GROUP BY ka.kode, kt.kode, ka.nama, kt.nama
        ORDER BY jumlah_jadwal DESC, harga_min ASC
        LIMIT 16
    ");
} catch (Exception $e) {
    // fallback hardcode jika DB error
    $rute_populer = [
        ['kode_asal'=>'SBY','nama_asal'=>'Surabaya','kode_tujuan'=>'MLG','nama_tujuan'=>'Malang','harga_min'=>85000,'jumlah_jadwal'=>6],
        ['kode_asal'=>'JKT','nama_asal'=>'Jakarta','kode_tujuan'=>'BDG','nama_tujuan'=>'Bandung','harga_min'=>120000,'jumlah_jadwal'=>5],
        ['kode_asal'=>'SMG','nama_asal'=>'Semarang','kode_tujuan'=>'YGY','nama_tujuan'=>'Yogyakarta','harga_min'=>90000,'jumlah_jadwal'=>6],
        ['kode_asal'=>'SLO','nama_asal'=>'Solo','kode_tujuan'=>'YGY','nama_tujuan'=>'Yogyakarta','harga_min'=>55000,'jumlah_jadwal'=>6],
    ];
}
?>
<div class="popular-routes-wrap">
    <div class="container">
        <h3 class="popular-routes-title">
            <i class="fas fa-fire"></i> Rute Populer Pulau Jawa
            <small style="font-size:0.75rem;font-weight:400;color:#888;margin-left:8px;">
                <?= count($rute_populer) ?> rute tersedia
            </small>
        </h3>
        <div class="popular-routes-grid">
            <?php foreach($rute_populer as $r): ?>
            <a href="jadwal.php?from=<?= urlencode($r['kode_asal']) ?>&to=<?= urlencode($r['kode_tujuan']) ?>&date=<?= $date ?>&passengers=1"
               class="popular-route-card">
                <div class="pr-cities">
                    <span><?= htmlspecialchars($r['nama_asal']) ?></span>
                    <i class="fas fa-arrow-right"></i>
                    <span><?= htmlspecialchars($r['nama_tujuan']) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px;">
                    <span class="pr-price">Rp <?= number_format($r['harga_min'],0,',','.') ?></span>
                    <span style="font-size:0.7rem;color:#aaa;"><?= $r['jumlah_jadwal'] ?> jadwal</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- RESULTS -->
<div class="jadwal-content">
    <div class="container">

        <?php if($error_db): ?>
        <div class="alert alert-error" style="margin-bottom:20px;">
            <i class="fas fa-exclamation-triangle"></i>
            Gagal terhubung ke database. Pastikan MySQL berjalan dan konfigurasi di <code>config/database.php</code> sudah benar.
        </div>
        <?php endif; ?>

        <?php if($from && $to): ?>
        <div class="jadwal-layout">
            <!-- FILTER SIDEBAR -->
            <aside class="filter-sidebar">
                <h3><i class="fas fa-filter"></i> Filter</h3>
                <div class="filter-group">
                    <h4>Kelas Shuttle</h4>
                    <label class="checkbox-label"><input type="checkbox" class="filter-kelas" value="Reguler" checked> Reguler</label>
                    <label class="checkbox-label"><input type="checkbox" class="filter-kelas" value="Eksekutif" checked> Eksekutif</label>
                    <label class="checkbox-label"><input type="checkbox" class="filter-kelas" value="VIP" checked> VIP</label>
                </div>
                <div class="filter-group">
                    <h4>Jam Keberangkatan</h4>
                    <label class="checkbox-label"><input type="checkbox" class="filter-jam" value="pagi" checked> Pagi (04:00–12:00)</label>
                    <label class="checkbox-label"><input type="checkbox" class="filter-jam" value="siang" checked> Siang (12:00–18:00)</label>
                    <label class="checkbox-label"><input type="checkbox" class="filter-jam" value="malam" checked> Malam (18:00–24:00)</label>
                </div>
                <div class="filter-group">
                    <h4>Harga Maksimal</h4>
                    <input type="range" min="30000" max="500000" step="5000" value="500000"
                           class="price-range" id="priceRange"
                           oninput="filterHarga(this.value)">
                    <span id="priceVal">Rp 500.000</span>
                </div>
                <div class="filter-group">
                    <h4>Kursi Tersedia</h4>
                    <label class="checkbox-label">
                        <input type="checkbox" id="filterAvail"> Hanya yang tersedia
                    </label>
                </div>
                <button class="btn btn-outline-dark btn-sm btn-full" onclick="resetFilter()" style="margin-top:10px;">
                    <i class="fas fa-undo"></i> Reset Filter
                </button>
            </aside>

            <!-- SCHEDULE LIST -->
            <div class="schedule-list" id="scheduleList">
                <div class="results-header">
                    <h3>
                        <?php
                        // Cari nama kota dari list
                        $nama_from = $from; $nama_to = $to;
                        foreach($kota_list as $k) {
                            if($k['kode'] === strtoupper($from)) $nama_from = $k['nama'];
                            if($k['kode'] === strtoupper($to))   $nama_to   = $k['nama'];
                        }
                        ?>
                        <?= htmlspecialchars($nama_from) ?> → <?= htmlspecialchars($nama_to) ?>
                        <span class="results-date"><?= date('d F Y', strtotime($date)) ?></span>
                    </h3>
                    <span class="results-count" id="resultsCount">
                        <?= count($filtered) ?> jadwal tersedia
                    </span>
                </div>

                <?php if(empty($filtered)): ?>
                <div class="empty-state">
                    <i class="fas fa-bus-alt"></i>
                    <h3>Tidak ada jadwal tersedia</h3>
                    <p>Coba ubah rute atau tanggal perjalanan Anda</p>
                    <a href="jadwal.php" class="btn btn-primary" style="margin-top:15px;">
                        <i class="fas fa-search"></i> Cari Rute Lain
                    </a>
                </div>
                <?php else: ?>

                <?php foreach($filtered as $s):
                    $fasilitas_arr = array_map('trim', explode(',', $s['fasilitas'] ?? ''));
                    $jam_num = intval(substr($s['jam_berangkat'], 0, 2));
                    $sesi = $jam_num < 12 ? 'pagi' : ($jam_num < 18 ? 'siang' : 'malam');
                ?>
                <div class="schedule-card <?= $s['sisa_kursi'] <= 0 ? 'sold-out' : '' ?>"
                     data-kelas="<?= $s['kelas'] ?>"
                     data-jam="<?= $sesi ?>"
                     data-harga="<?= $s['harga'] ?>"
                     data-sisa="<?= $s['sisa_kursi'] ?>">
                    <div class="schedule-main">
                        <div class="schedule-time">
                            <span class="time-depart"><?= substr($s['jam_berangkat'],0,5) ?></span>
                            <div class="time-duration">
                                <div class="duration-line"></div>
                                <span class="duration-text">
                                    <?= hitungDurasi($s['jam_berangkat'], $s['jam_tiba']) ?>
                                </span>
                                <div class="duration-line"></div>
                            </div>
                            <span class="time-arrive"><?= substr($s['jam_tiba'],0,5) ?></span>
                        </div>
                        <div class="schedule-route">
                            <span class="route-from"><?= htmlspecialchars($s['nama_asal']) ?></span>
                            <i class="fas fa-long-arrow-alt-right"></i>
                            <span class="route-to"><?= htmlspecialchars($s['nama_tujuan']) ?></span>
                        </div>
                        <div class="schedule-class">
                            <span class="class-badge class-<?= strtolower($s['kelas']) ?>"><?= $s['kelas'] ?></span>
                            <small class="armada-kode"><?= htmlspecialchars($s['armada_kode']) ?></small>
                        </div>
                        <div class="schedule-facilities">
                            <?php foreach($fasilitas_arr as $f): if(!$f) continue; ?>
                            <span class="facility-tag"><i class="fas fa-check"></i> <?= htmlspecialchars($f) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="schedule-seats">
                            <?php if($s['sisa_kursi'] <= 0): ?>
                            <span class="seats-full"><i class="fas fa-times-circle"></i> Penuh</span>
                            <?php elseif($s['sisa_kursi'] <= 3): ?>
                            <span class="seats-low"><i class="fas fa-fire"></i> <?= $s['sisa_kursi'] ?> kursi tersisa!</span>
                            <?php else: ?>
                            <span class="seats-ok"><i class="fas fa-chair"></i> <?= $s['sisa_kursi'] ?> kursi</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="schedule-action">
                        <div class="schedule-price">
                            <span class="price-label">Mulai dari</span>
                            <span class="price-amount">Rp <?= number_format($s['harga'], 0, ',', '.') ?></span>
                            <span class="price-per">/orang</span>
                        </div>
                        <?php if($s['sisa_kursi'] > 0): ?>
                        <a href="pilih-kursi.php?schedule_id=<?= $s['id'] ?>&date=<?= urlencode($date) ?>&passengers=<?= $passengers ?>"
                           class="btn btn-primary">
                            Pilih Kursi <i class="fas fa-arrow-right"></i>
                        </a>
                        <?php else: ?>
                        <button class="btn btn-disabled" disabled>Habis Terjual</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div><!-- /.schedule-list -->
        </div><!-- /.jadwal-layout -->
        <?php endif; ?>

    </div>
</div>

<!-- FOOTER SIMPLE -->
<footer class="footer-simple">
    <div class="container">
        <p>&copy; 2026 NusaShuttle — Travel Shuttle Pulau Jawa. All rights reserved. | <a href="index.php">Kembali ke Beranda</a></p>
    </div>
</footer>

<script>
/* ---- Swap kota ---- */
function swapSelect() {
    const f = document.getElementById('selectFrom');
    const t = document.getElementById('selectTo');
    const tmp = f.value; f.value = t.value; t.value = tmp;
}

/* ---- Sidebar ---- */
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

/* ---- Filter ---- */
let maxHarga = 500000;

function applyFilter() {
    const kelasCb  = [...document.querySelectorAll('.filter-kelas:checked')].map(c => c.value);
    const jamCb    = [...document.querySelectorAll('.filter-jam:checked')].map(c => c.value);
    const availOnly = document.getElementById('filterAvail')?.checked;
    const cards    = document.querySelectorAll('.schedule-card');
    let visible    = 0;

    cards.forEach(card => {
        const kelas = card.dataset.kelas;
        const jam   = card.dataset.jam;
        const harga = parseInt(card.dataset.harga);
        const sisa  = parseInt(card.dataset.sisa);

        const ok = kelasCb.includes(kelas)
                && jamCb.includes(jam)
                && harga <= maxHarga
                && (!availOnly || sisa > 0);

        card.style.display = ok ? '' : 'none';
        if(ok) visible++;
    });

    const rc = document.getElementById('resultsCount');
    if(rc) rc.textContent = visible + ' jadwal tersedia';
}

function filterHarga(val) {
    maxHarga = parseInt(val);
    document.getElementById('priceVal').textContent =
        'Rp ' + maxHarga.toLocaleString('id-ID');
    applyFilter();
}

function resetFilter() {
    document.querySelectorAll('.filter-kelas, .filter-jam').forEach(c => c.checked = true);
    maxHarga = 500000;
    document.getElementById('priceRange').value = 500000;
    document.getElementById('priceVal').textContent = 'Rp 500.000';
    if(document.getElementById('filterAvail')) document.getElementById('filterAvail').checked = false;
    applyFilter();
}

document.querySelectorAll('.filter-kelas, .filter-jam, #filterAvail').forEach(el => {
    el.addEventListener('change', applyFilter);
});
</script>
</body>
</html>
