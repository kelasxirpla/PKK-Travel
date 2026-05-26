
<?php
session_start();
require_once 'config/database.php';

// ── Ambil kode booking dari URL ──────────────────────────────
$kode = trim($_GET['kode'] ?? '');
if (!$kode) {
    header('Location: ' . (isset($_SESSION['user']) ? 'dashboard.php' : 'index.php'));
    exit;
}

// ── Query data tiket dari DB ─────────────────────────────────
$booking = null;
$seats   = [];
$db_error = '';

try {
    $booking = dbRow("
        SELECT
            p.id, p.kode_booking, p.user_id, p.tanggal,
            p.nama_penumpang, p.telepon, p.email,
            p.catatan, p.total_harga, p.status, p.created_at,
            ka.nama          AS nama_asal,
            kt.nama          AS nama_tujuan,
            j.jam_berangkat,
            j.jam_tiba,
            j.harga          AS harga_per_kursi,
            a.kode           AS armada_kode,
            a.kelas,
            a.fasilitas
        FROM pemesanan p
        JOIN jadwal j  ON p.jadwal_id      = j.id
        JOIN armada a  ON j.armada_id      = a.id
        JOIN kota   ka ON j.kota_asal_id   = ka.id
        JOIN kota   kt ON j.kota_tujuan_id = kt.id
        WHERE p.kode_booking = ?
        LIMIT 1
    ", [$kode]);

    if ($booking) {
        // Ambil kolom opsional yang mungkin belum ada di DB lama
        try {
            $extra = dbRow("
                SELECT
                    ka.terminal      AS terminal_asal,
                    ka.alamat_terminal AS alamat_asal,
                    kt.terminal      AS terminal_tujuan,
                    kt.alamat_terminal AS alamat_tujuan,
                    a.plat_nomor
                FROM pemesanan p
                JOIN jadwal j  ON p.jadwal_id      = j.id
                JOIN armada a  ON j.armada_id      = a.id
                JOIN kota   ka ON j.kota_asal_id   = ka.id
                JOIN kota   kt ON j.kota_tujuan_id = kt.id
                WHERE p.kode_booking = ?
                LIMIT 1
            ", [$kode]);
            if ($extra) {
                $booking = array_merge($booking, $extra);
            }
        } catch (Exception $e2) {
            // Kolom opsional tidak ada — lanjut tanpa error
            $booking['terminal_asal']   = '';
            $booking['alamat_asal']     = '';
            $booking['terminal_tujuan'] = '';
            $booking['alamat_tujuan']   = '';
            $booking['plat_nomor']      = '';
        }

        // Ambil detail kursi
        $seats = dbRows("
            SELECT nomor_kursi, harga_satuan
            FROM detail_pemesanan
            WHERE pemesanan_id = ?
            ORDER BY nomor_kursi ASC
        ", [$booking['id']]);
    }

} catch (Exception $e) {
    $db_error = $e->getMessage();
}
// ── Cek akses ────────────────────────────────────────────────
// User login → hanya boleh lihat tiket miliknya
if ($booking && isset($_SESSION['user'])) {
    if ((int)$booking['user_id'] !== (int)$_SESSION['user']['id']) {
        header('Location: dashboard.php');
        exit;
    }
}
// Admin → boleh lihat semua (tidak ada pembatasan)
// Tamu (tidak login) → boleh lihat jika punya kode booking

// ── Helper durasi ────────────────────────────────────────────
function durasi(string $dari, string $ke): string {
    $d1 = new DateTime($dari);
    $d2 = new DateTime($ke);
    if ($d2 <= $d1) $d2->modify('+1 day');
    $diff = $d1->diff($d2);
    $out  = '';
    if ($diff->h) $out .= $diff->h . ' jam ';
    if ($diff->i) $out .= $diff->i . ' menit';
    return trim($out) ?: '-';
}

// ── Status config ────────────────────────────────────────────
$status_cfg = [
    'pending'   => ['label'=>'Menunggu Konfirmasi', 'bg'=>'#fefcbf', 'color'=>'#744210', 'icon'=>'fa-clock'],
    'confirmed' => ['label'=>'Terkonfirmasi',        'bg'=>'#c6f6d5', 'color'=>'#276749', 'icon'=>'fa-check-circle'],
    'completed' => ['label'=>'Perjalanan Selesai',   'bg'=>'#bee3f8', 'color'=>'#2b6cb0', 'icon'=>'fa-flag-checkered'],
    'cancelled' => ['label'=>'Dibatalkan',           'bg'=>'#fed7d7', 'color'=>'#c53030', 'icon'=>'fa-times-circle'],
];

// Ambil status config — HANYA jika booking ada
$scfg = ($booking && isset($status_cfg[$booking['status']]))
    ? $status_cfg[$booking['status']]
    : $status_cfg['pending'];

$fasilitas_icons = [
    'AC'       => 'fa-snowflake',
    'WiFi'     => 'fa-wifi',
    'Reclining'=> 'fa-couch',
    'Snack'    => 'fa-cookie-bite',
    'Toilet'   => 'fa-restroom',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket — NusaShuttle</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .tk-page  { max-width: 680px; margin: 0 auto; padding: 24px 16px 60px; }

        /* topbar */
        .tk-topbar { display: flex; align-items: center; justify-content: space-between;
            background: #fff; border-radius: var(--radius); padding: 14px 20px;
            box-shadow: var(--shadow); margin-bottom: 20px; }
        .tk-topbar-logo { display: flex; align-items: center; gap: 8px;
            font-weight: 700; font-size: 1rem; color: var(--secondary); }
        .tk-topbar-logo img { height: 26px; }

        /* status banner */
        .tk-status { display: flex; align-items: center; gap: 14px;
            border-radius: var(--radius); padding: 14px 20px;
            border: 2px solid; margin-bottom: 20px; }
        .tk-status i  { font-size: 1.5rem; flex-shrink: 0; }
        .tk-status h4 { font-size: 0.95rem; font-weight: 700; margin-bottom: 2px; }
        .tk-status p  { font-size: 0.8rem; opacity: 0.85; margin: 0; }

        /* card */
        .tk-card { background: #fff; border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg); overflow: hidden; margin-bottom: 20px; }

        /* header gradient */
        .tk-head { background: linear-gradient(135deg, #1A1A2E, #16213E);
            padding: 24px 28px; color: #fff; }
        .tk-head-top { display: flex; justify-content: space-between;
            align-items: flex-start; margin-bottom: 22px; }
        .tk-brand { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 1rem; }
        .tk-brand img { height: 28px; filter: brightness(0) invert(1); }
        .tk-kode-box { text-align: right; }
        .tk-kode-box small { display: block; font-size: 0.7rem; opacity: 0.6; margin-bottom: 3px; }
        .tk-kode-box strong { font-size: 1.1rem; letter-spacing: 2px; font-family: monospace; }

        /* route */
        .tk-route { display: flex; align-items: center; gap: 10px; }
        .tk-city { flex: 1; }
        .tk-city .time { font-size: 1.9rem; font-weight: 800; line-height: 1; }
        .tk-city .city { font-size: 0.88rem; opacity: 0.85; margin-top: 4px; }
        .tk-city .term { font-size: 0.72rem; opacity: 0.55; margin-top: 2px; }
        .tk-city-r { text-align: right; }
        .tk-mid { flex: 1; text-align: center; }
        .tk-mid-line { display: flex; align-items: center; gap: 6px;
            justify-content: center; margin-bottom: 5px; }
        .tk-mid-line::before, .tk-mid-line::after {
            content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.25); }
        .tk-mid-line i { color: #FF6B35; font-size: 1.1rem; }
        .tk-mid small { font-size: 0.72rem; opacity: 0.65; }

        /* dashed divider */
        .tk-dash { position: relative; height: 24px; }
        .tk-dash::before { content: ''; position: absolute; left: 20px; right: 20px;
            top: 50%; border-top: 2px dashed #e0e0e0; }
        .tk-dash-circles { position: absolute; top: 50%; left: 0; right: 0;
            display: flex; justify-content: space-between; transform: translateY(-50%); }
        .tk-dash-circles span { width: 24px; height: 24px; background: #f0f2f5;
            border-radius: 50%; display: block; }

        /* info grid */
        .tk-grid { display: grid; grid-template-columns: repeat(3,1fr); }
        .tk-cell { padding: 18px 20px; border-right: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0; }
        .tk-cell:nth-child(3n) { border-right: none; }
        .tk-cell:nth-last-child(-n+3) { border-bottom: none; }
        .tk-cell-label { font-size: 0.68rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; }
        .tk-cell-val { font-size: 0.9rem; font-weight: 700; color: #1A1A2E; }
        .tk-cell-sub { font-size: 0.75rem; color: #888; margin-top: 2px; }

        /* seats */
        .tk-seats { padding: 18px 20px; border-bottom: 1px solid #f0f0f0; }
        .tk-seats-label { font-size: 0.68rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .tk-seats-list { display: flex; gap: 8px; flex-wrap: wrap; }
        .tk-seat { background: #1A1A2E; color: #fff; padding: 7px 14px;
            border-radius: 8px; font-size: 0.88rem; font-weight: 700;
            display: flex; align-items: center; gap: 6px; }
        .tk-seat i { opacity: 0.6; font-size: 0.8rem; }

        /* facilities */
        .tk-fac { padding: 14px 20px; border-bottom: 1px solid #f0f0f0;
            display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .tk-fac-label { font-size: 0.68rem; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.5px; }
        .tk-fac-tag { background: #f0fff4; color: #276749; padding: 4px 10px;
            border-radius: 50px; font-size: 0.75rem; font-weight: 600;
            display: flex; align-items: center; gap: 4px; }

        /* price */
        .tk-price { padding: 18px 20px; background: #fafafa; }
        .tk-price-row { display: flex; justify-content: space-between;
            font-size: 0.85rem; color: #666; margin-bottom: 7px; }
        .tk-price-total { display: flex; justify-content: space-between;
            align-items: center; padding-top: 10px; margin-top: 6px;
            border-top: 2px solid #e0e0e0; }
        .tk-price-total span { font-size: 0.88rem; font-weight: 700; color: #1A1A2E; }
        .tk-price-total strong { font-size: 1.2rem; font-weight: 800; color: #FF6B35; }

        /* kode besar */
        .tk-code-box { padding: 22px 20px; text-align: center;
            border-top: 2px dashed #e0e0e0; }
        .tk-code-big { font-family: monospace; font-size: 1.5rem; font-weight: 800;
            letter-spacing: 4px; color: #1A1A2E; background: #f8f9fa;
            padding: 12px 24px; border-radius: 10px; display: inline-block;
            border: 2px solid #e0e0e0; margin-bottom: 8px; }
        .tk-code-note { font-size: 0.75rem; color: #aaa; }

        /* notes */
        .tk-note { padding: 14px 20px; font-size: 0.82rem;
            display: flex; gap: 8px; align-items: flex-start; }
        .tk-note i { flex-shrink: 0; margin-top: 2px; }
        .tk-note-yellow { background: #fffbeb; color: #744210; border-top: 1px solid #fef3c7; }
        .tk-note-blue   { background: #ebf8ff; color: #2b6cb0; border-top: 1px solid #bee3f8; }

        /* not found */
        .tk-notfound { background: #fff; border-radius: var(--radius-lg);
            box-shadow: var(--shadow); padding: 60px 20px; text-align: center; }
        .tk-notfound i { font-size: 4rem; color: #e0e0e0; display: block; margin-bottom: 16px; }
        .tk-notfound h2 { color: #1A1A2E; margin-bottom: 8px; }
        .tk-notfound p  { color: #888; margin-bottom: 20px; }

        /* actions */
        .tk-actions { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; }

        @media (max-width: 560px) {
            .tk-grid { grid-template-columns: repeat(2,1fr); }
            .tk-cell:nth-child(3n) { border-right: 1px solid #f0f0f0; }
            .tk-cell:nth-child(2n) { border-right: none; }
            .tk-route { flex-direction: column; gap: 8px; text-align: center; }
            .tk-city-r { text-align: center; }
            .tk-mid { transform: rotate(90deg); }
            .tk-head-top { flex-direction: column; gap: 10px; }
            .tk-kode-box { text-align: left; }
        }
    </style>
</head>
<body>
<div class="tk-page">

    <!-- TOP BAR -->
    <div class="tk-topbar">
        <a href="<?= isset($_SESSION['user']) ? 'dashboard.php' : 'index.php' ?>" class="tk-topbar-logo">
            <img src="foto/logo-black.png" alt="NusaShuttle">
            <span>NusaShuttle</span>
        </a>
        <?php if (isset($_SESSION['user'])): ?>
        <a href="dashboard.php" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
        <?php endif; ?>
    </div>

    <?php if ($db_error): ?>
    <!-- ERROR DB -->
    <div class="tk-notfound">
        <i class="fas fa-exclamation-triangle" style="color:#e53e3e;"></i>
        <h2>Terjadi Kesalahan</h2>
        <p>Gagal mengambil data dari database.</p>
        <a href="dashboard.php" class="btn btn-primary">Kembali</a>
    </div>

    <?php elseif (!$booking): ?>
    <!-- TIKET TIDAK DITEMUKAN -->
    <div class="tk-notfound">
        <i class="fas fa-ticket-alt"></i>
        <h2>Tiket Tidak Ditemukan</h2>
        <p>Kode booking <strong><?= htmlspecialchars($kode) ?></strong> tidak ada di sistem.</p>
        <a href="<?= isset($_SESSION['user']) ? 'dashboard.php' : 'index.php' ?>" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <?php else: ?>

    <!-- STATUS BANNER -->
    <div class="tk-status"
         style="background:<?= $scfg['bg'] ?>;border-color:<?= $scfg['color'] ?>;color:<?= $scfg['color'] ?>;">
        <i class="fas <?= $scfg['icon'] ?>"></i>
        <div>
            <h4><?= $scfg['label'] ?></h4>
            <p>
                <?php if ($booking['status'] === 'confirmed'): ?>
                    Tiket terkonfirmasi. Tunjukkan kode booking kepada petugas saat naik shuttle.
                <?php elseif ($booking['status'] === 'pending'): ?>
                    Menunggu konfirmasi. Hubungi kami jika lebih dari 1 jam belum dikonfirmasi.
                <?php elseif ($booking['status'] === 'completed'): ?>
                    Perjalanan selesai. Terima kasih telah menggunakan NusaShuttle!
                <?php else: ?>
                    Pemesanan ini telah dibatalkan.
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- KARTU TIKET -->
    <div class="tk-card">

        <!-- HEADER -->
        <div class="tk-head">
            <div class="tk-head-top">
                <div class="tk-brand">
                    <img src="foto/logo-white.png" alt="NusaShuttle">
                    <span>NusaShuttle</span>
                </div>
                <div class="tk-kode-box">
                    <small>Kode Booking</small>
                    <strong><?= htmlspecialchars($booking['kode_booking']) ?></strong>
                </div>
            </div>

            <!-- RUTE -->
            <div class="tk-route">
                <div class="tk-city">
                    <div class="time"><?= substr($booking['jam_berangkat'], 0, 5) ?></div>
                    <div class="city"><?= htmlspecialchars($booking['nama_asal']) ?></div>
                    <div class="term"><?= htmlspecialchars($booking['terminal_asal'] ?? '') ?></div>
                </div>
                <div class="tk-mid">
                    <div class="tk-mid-line"><i class="fas fa-bus"></i></div>
                    <small><?= durasi($booking['jam_berangkat'], $booking['jam_tiba']) ?></small>
                </div>
                <div class="tk-city tk-city-r">
                    <div class="time"><?= substr($booking['jam_tiba'], 0, 5) ?></div>
                    <div class="city"><?= htmlspecialchars($booking['nama_tujuan']) ?></div>
                    <div class="term"><?= htmlspecialchars($booking['terminal_tujuan'] ?? '') ?></div>
                </div>
            </div>
        </div>

        <!-- DIVIDER BERLUBANG -->
        <div class="tk-dash">
            <div class="tk-dash-circles"><span></span><span></span></div>
        </div>

        <!-- INFO GRID -->
        <div class="tk-grid">
            <div class="tk-cell">
                <div class="tk-cell-label"><i class="fas fa-calendar-alt"></i> Tanggal</div>
                <div class="tk-cell-val"><?= date('d M Y', strtotime($booking['tanggal'])) ?></div>
                <div class="tk-cell-sub"><?= date('l', strtotime($booking['tanggal'])) ?></div>
            </div>
            <div class="tk-cell">
                <div class="tk-cell-label"><i class="fas fa-user"></i> Penumpang</div>
                <div class="tk-cell-val"><?= htmlspecialchars($booking['nama_penumpang']) ?></div>
                <div class="tk-cell-sub"><?= htmlspecialchars($booking['telepon']) ?></div>
            </div>
            <div class="tk-cell">
                <div class="tk-cell-label"><i class="fas fa-bus"></i> Armada</div>
                <div class="tk-cell-val"><?= htmlspecialchars($booking['armada_kode']) ?></div>
                <div class="tk-cell-sub"><?= $booking['kelas'] ?><?= $booking['plat_nomor'] ? ' · '.$booking['plat_nomor'] : '' ?></div>
            </div>
            <div class="tk-cell">
                <div class="tk-cell-label"><i class="fas fa-clock"></i> Berangkat</div>
                <div class="tk-cell-val"><?= substr($booking['jam_berangkat'], 0, 5) ?> WIB</div>
                <div class="tk-cell-sub">Hadir 15 menit sebelumnya</div>
            </div>
            <div class="tk-cell">
                <div class="tk-cell-label"><i class="fas fa-clock"></i> Tiba (Est.)</div>
                <div class="tk-cell-val"><?= substr($booking['jam_tiba'], 0, 5) ?> WIB</div>
                <div class="tk-cell-sub"><?= durasi($booking['jam_berangkat'], $booking['jam_tiba']) ?></div>
            </div>
            <div class="tk-cell">
                <div class="tk-cell-label"><i class="fas fa-calendar-check"></i> Dipesan</div>
                <div class="tk-cell-val"><?= date('d M Y', strtotime($booking['created_at'])) ?></div>
                <div class="tk-cell-sub"><?= date('H:i', strtotime($booking['created_at'])) ?> WIB</div>
            </div>
        </div>

        <!-- KURSI -->
        <div class="tk-seats">
            <div class="tk-seats-label"><i class="fas fa-chair"></i> Nomor Kursi</div>
            <div class="tk-seats-list">
                <?php if (!empty($seats)): ?>
                    <?php foreach ($seats as $s): ?>
                    <div class="tk-seat">
                        <i class="fas fa-chair"></i>
                        <?= htmlspecialchars($s['nomor_kursi']) ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span style="color:#aaa;font-size:.85rem;">Data kursi tidak tersedia</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- FASILITAS -->
        <?php if (!empty($booking['fasilitas'])): ?>
        <div class="tk-fac">
            <span class="tk-fac-label">Fasilitas</span>
            <?php foreach (explode(',', $booking['fasilitas']) as $f):
                $f = trim($f); if (!$f) continue;
                $ico = $fasilitas_icons[$f] ?? 'fa-check';
            ?>
            <span class="tk-fac-tag">
                <i class="fas <?= $ico ?>"></i> <?= htmlspecialchars($f) ?>
            </span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- HARGA -->
        <div class="tk-price">
            <?php
            $subtotal = 0;
            foreach ($seats as $s): $subtotal += $s['harga_satuan'];
            ?>
            <div class="tk-price-row">
                <span>Tiket kursi <?= htmlspecialchars($s['nomor_kursi']) ?></span>
                <span>Rp <?= number_format($s['harga_satuan'], 0, ',', '.') ?></span>
            </div>
            <?php endforeach; ?>
            <?php $biaya = $booking['total_harga'] - $subtotal; if ($biaya > 0): ?>
            <div class="tk-price-row">
                <span>Biaya layanan</span>
                <span>Rp <?= number_format($biaya, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <div class="tk-price-total">
                <span>Total Pembayaran</span>
                <strong>Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?></strong>
            </div>
        </div>

        <!-- KODE BESAR -->
        <div class="tk-code-box">
            <div class="tk-code-big"><?= htmlspecialchars($booking['kode_booking']) ?></div>
            <div class="tk-code-note">Tunjukkan kode ini kepada petugas saat naik shuttle</div>
        </div>

        <!-- CATATAN PENUMPANG -->
        <?php if (!empty($booking['catatan'])): ?>
        <div class="tk-note tk-note-yellow">
            <i class="fas fa-sticky-note"></i>
            <span><strong>Catatan:</strong> <?= htmlspecialchars($booking['catatan']) ?></span>
        </div>
        <?php endif; ?>

        <!-- INFO TITIK JEMPUT -->
        <div class="tk-note tk-note-blue">
            <i class="fas fa-map-marker-alt"></i>
            <span>
                <strong>Titik Jemput:</strong>
                <?= htmlspecialchars($booking['terminal_asal'] ?? $booking['nama_asal']) ?>
                <?php if (!empty($booking['alamat_asal'])): ?>
                — <?= htmlspecialchars($booking['alamat_asal']) ?>
                <?php endif; ?>
            </span>
        </div>

    </div><!-- /.tk-card -->

    <!-- TOMBOL AKSI -->
    <div class="tk-actions">
        <?php if (isset($_SESSION['user'])): ?>
        <a href="dashboard.php" class="btn btn-outline-dark">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <?php else: ?>
        <a href="index.php" class="btn btn-outline-dark">
            <i class="fas fa-home"></i> Beranda
        </a>
        <?php endif; ?>
        <a href="jadwal.php" class="btn btn-primary">
            <i class="fas fa-search"></i> Pesan Tiket Lagi
        </a>
    </div>

    <?php endif; ?>
</div>
</body>
</html>
