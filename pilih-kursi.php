<?php
session_start();
require_once 'config/database.php';

$schedule_id = intval($_GET['schedule_id'] ?? 0);
$date        = $_GET['date']       ?? date('Y-m-d');
$passengers  = intval($_GET['passengers'] ?? 1);

// Validasi
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $date = date('Y-m-d');
if ($passengers < 1 || $passengers > 8) $passengers = 1;

// Ambil data jadwal dari DB
$schedule = null;
$error_db = false;
try {
    $schedule = dbRow("
        SELECT j.*, j.id AS jadwal_id,
               a.kode AS armada_kode, a.nama AS armada_nama,
               a.kelas, a.kapasitas, a.fasilitas,
               ka.nama AS nama_asal,   ka.kode AS kode_asal,
               kt.nama AS nama_tujuan, kt.kode AS kode_tujuan
        FROM jadwal j
        JOIN armada a ON j.armada_id      = a.id
        JOIN kota  ka ON j.kota_asal_id   = ka.id
        JOIN kota  kt ON j.kota_tujuan_id = kt.id
        WHERE j.id = ? AND j.aktif = 1
    ", [$schedule_id]);
} catch (Exception $e) {
    $error_db = true;
}

if (!$schedule) {
    // Jadwal tidak ditemukan, redirect
    header('Location: jadwal.php');
    exit;
}

// Ambil kursi yang sudah terpesan untuk jadwal + tanggal ini
$booked_seats = [];
try {
    $rows = dbRows(
        "SELECT nomor_kursi FROM kursi_terpesan WHERE jadwal_id = ? AND tanggal = ?",
        [$schedule_id, $date]
    );
    $booked_seats = array_column($rows, 'nomor_kursi');
} catch (Exception $e) {}

// Layout kursi: baris A-G, kolom 1-4 (2+2)
// Kapasitas menyesuaikan armada (VIP=16, Reguler/Eksekutif=20)
$kapasitas   = intval($schedule['kapasitas'] ?? 20);
$all_rows    = ['A','B','C','D','E','F','G'];
$cols_left   = [1, 2];
$cols_right  = [3, 4];
$seats_per_row = count($cols_left) + count($cols_right); // 4
$total_rows  = (int) ceil($kapasitas / $seats_per_row);
$rows_seat   = array_slice($all_rows, 0, $total_rows);
$total_seats = $total_rows * $seats_per_row;

// Handle booking submission
$booking_success = false;
$booking_data    = null;
$booking_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_seats   = $_POST['seats']          ?? [];
    $passenger_name   = trim($_POST['passenger_name']  ?? '');
    $passenger_phone  = trim($_POST['passenger_phone'] ?? '');
    $passenger_email  = trim($_POST['passenger_email'] ?? '');
    $catatan          = trim($_POST['notes']           ?? '');

    // Validasi
    if (empty($selected_seats)) {
        $booking_error = 'Pilih kursi terlebih dahulu!';
    } elseif (count($selected_seats) !== $passengers) {
        $booking_error = "Pilih tepat $passengers kursi!";
    } elseif (!$passenger_name) {
        $booking_error = 'Nama penumpang wajib diisi!';
    } elseif (!$passenger_phone) {
        $booking_error = 'Nomor telepon wajib diisi!';
    } else {
        try {
            $db = null;
            $db = getDB();
            $db->beginTransaction();

            // Cek apakah kursi masih tersedia (race condition guard)
            foreach ($selected_seats as $seat) {
                $cek = dbRow(
                    "SELECT id FROM kursi_terpesan WHERE jadwal_id=? AND tanggal=? AND nomor_kursi=?",
                    [$schedule_id, $date, $seat]
                );
                if ($cek) {
                    $db->rollBack();
                    $booking_error = "Kursi $seat sudah dipesan orang lain. Silakan pilih kursi lain.";
                    break;
                }
            }

            if (!$booking_error) {
                $kode_booking = 'NS-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
                $total_harga  = $schedule['harga'] * count($selected_seats) + 5000;
                $user_id      = $_SESSION['user']['id'] ?? null;

                // Insert pemesanan dengan status pending
                dbQuery("
                    INSERT INTO pemesanan
                        (kode_booking, user_id, jadwal_id, tanggal, nama_penumpang,
                         telepon, email, catatan, total_harga, status)
                    VALUES (?,?,?,?,?,?,?,?,?,'pending')
                ", [$kode_booking, $user_id, $schedule_id, $date,
                    $passenger_name, $passenger_phone, $passenger_email,
                    $catatan, $total_harga]);

                $pemesanan_id = $db->lastInsertId();

                // Insert detail pemesanan saja — kursi_terpesan BELUM diisi
                // Kursi baru dikunci setelah admin konfirmasi
                foreach ($selected_seats as $seat) {
                    dbQuery("
                        INSERT INTO detail_pemesanan (pemesanan_id, nomor_kursi, harga_satuan)
                        VALUES (?,?,?)
                    ", [$pemesanan_id, $seat, $schedule['harga']]);
                }

                $db->commit();

                $booking_success = true;
                $booking_data = [
                    'id'       => $kode_booking,
                    'seats'    => $selected_seats,
                    'name'     => $passenger_name,
                    'phone'    => $passenger_phone,
                    'email'    => $passenger_email,
                    'total'    => $total_harga,
                    'schedule' => $schedule,
                    'date'     => $date,
                ];

                // Refresh booked seats
                $booked_seats = array_merge($booked_seats, $selected_seats);
            }
        } catch (Exception $e) {
            if (isset($db)) $db->rollBack();
            $booking_error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi - NusaShuttle Pulau Jawa</title>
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
        <button class="pub-sidebar-close" onclick="closeSidebar()"><i class="fas fa-times"></i></button>
    </div>
    <?php if(isset($_SESSION['user'])): ?>
    <div class="pub-sidebar-user">
        <div class="pub-user-avatar"><?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?></div>
        <div>
            <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
            <span><?= ucfirst($_SESSION['user']['role']) ?></span>
        </div>
    </div>
    <?php endif; ?>
    <nav class="pub-sidebar-nav">
        <div class="pub-nav-group">
            <span class="pub-nav-label">Menu Utama</span>
            <a href="index.php" class="pub-nav-link"><i class="fas fa-home"></i> Beranda</a>
            <a href="index.php#destinations" class="pub-nav-link"><i class="fas fa-map-marked-alt"></i> Destinasi</a>
            <a href="index.php#services" class="pub-nav-link"><i class="fas fa-concierge-bell"></i> Layanan</a>
        </div>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Pemesanan</span>
            <a href="jadwal.php" class="pub-nav-link"><i class="fas fa-calendar-alt"></i> Jadwal Shuttle</a>
            <a href="#" class="pub-nav-link active"><i class="fas fa-chair"></i> Pilih Kursi</a>
        </div>
        <?php if(isset($_SESSION['user'])): ?>
        <div class="pub-nav-group">
            <span class="pub-nav-label">Akun</span>
            <a href="dashboard.php" class="pub-nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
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
        <?php if(isset($_SESSION['user'])): ?>
        <a href="dashboard.php" class="pub-topbar-user">
            <div class="pub-topbar-avatar"><?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?></div>
        </a>
        <?php else: ?>
        <a href='login-user.php' class="btn btn-outline-dark btn-sm">Masuk</a>
        <?php endif; ?>
    </div>
</header>

<!-- BOOKING SUCCESS MODAL -->
<?php if($booking_success && $booking_data): ?>
<div class="modal-overlay active" id="successModal">
    <div class="modal-box">
        <div class="modal-success-icon" style="color:#f59e0b;"><i class="fas fa-clock"></i></div>
        <h2>Pemesanan Diterima!</h2>
        <p>Pesanan Anda sedang <strong>menunggu konfirmasi admin</strong>. Kursi akan dikunci setelah dikonfirmasi.</p>
        <div class="booking-code">
            <span>Kode Booking</span>
            <strong><?= htmlspecialchars($booking_data['id']) ?></strong>
        </div>
        <div class="booking-summary">
            <div class="bs-row">
                <span>Status</span>
                <strong style="color:#f59e0b;"><i class="fas fa-clock"></i> Menunggu Konfirmasi</strong>
            </div>
            <div class="bs-row">
                <span>Rute</span>
                <strong><?= htmlspecialchars($booking_data['schedule']['nama_asal']) ?> → <?= htmlspecialchars($booking_data['schedule']['nama_tujuan']) ?></strong>
            </div>
            <div class="bs-row">
                <span>Tanggal</span>
                <strong><?= date('d F Y', strtotime($booking_data['date'])) ?></strong>
            </div>
            <div class="bs-row">
                <span>Jam Berangkat</span>
                <strong><?= substr($booking_data['schedule']['jam_berangkat'],0,5) ?> WIB</strong>
            </div>
            <div class="bs-row">
                <span>Armada</span>
                <strong><?= htmlspecialchars($booking_data['schedule']['armada_kode']) ?> · <?= $booking_data['schedule']['kelas'] ?></strong>
            </div>
            <div class="bs-row">
                <span>Kursi Dipilih</span>
                <strong><?= implode(', ', array_map('htmlspecialchars', $booking_data['seats'])) ?></strong>
            </div>
            <div class="bs-row">
                <span>Penumpang</span>
                <strong><?= htmlspecialchars($booking_data['name']) ?></strong>
            </div>
            <div class="bs-row total-row">
                <span>Total Bayar</span>
                <strong>Rp <?= number_format($booking_data['total'], 0, ',', '.') ?></strong>
            </div>
        </div>
        <div class="modal-actions">
            <a href="tiket.php?kode=<?= urlencode($booking_data['id']) ?>" class="btn btn-primary btn-full">
                <i class="fas fa-ticket-alt"></i> Lihat Detail Pesanan
            </a>
            <a href="dashboard.php" class="btn btn-outline btn-full">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="jadwal.php" class="btn btn-outline btn-full">
                <i class="fas fa-search"></i> Pesan Lagi
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="jadwal.php">Jadwal</a>
            <i class="fas fa-chevron-right"></i>
            <a href="jadwal.php?from=<?= urlencode($schedule['kode_asal']) ?>&to=<?= urlencode($schedule['kode_tujuan']) ?>&date=<?= urlencode($date) ?>&passengers=<?= $passengers ?>">
                <?= htmlspecialchars($schedule['nama_asal']) ?> → <?= htmlspecialchars($schedule['nama_tujuan']) ?>
            </a>
            <i class="fas fa-chevron-right"></i>
            <span>Pilih Kursi</span>
        </div>
        <h1><i class="fas fa-chair"></i> Pilih Kursi</h1>
    </div>
</div>

<div class="seat-page">
    <div class="container">

        <?php if($booking_error): ?>
        <div class="alert alert-error" style="margin-bottom:20px;">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($booking_error) ?>
        </div>
        <?php endif; ?>

        <!-- TRIP INFO BAR -->
        <div class="trip-info-bar">
            <div class="trip-info-item">
                <i class="fas fa-route"></i>
                <div>
                    <span class="trip-label">Rute</span>
                    <strong><?= htmlspecialchars($schedule['nama_asal']) ?> → <?= htmlspecialchars($schedule['nama_tujuan']) ?></strong>
                </div>
            </div>
            <div class="trip-info-item">
                <i class="fas fa-calendar"></i>
                <div>
                    <span class="trip-label">Tanggal</span>
                    <strong><?= date('d F Y', strtotime($date)) ?></strong>
                </div>
            </div>
            <div class="trip-info-item">
                <i class="fas fa-clock"></i>
                <div>
                    <span class="trip-label">Berangkat → Tiba</span>
                    <strong><?= substr($schedule['jam_berangkat'],0,5) ?> → <?= substr($schedule['jam_tiba'],0,5) ?> WIB</strong>
                </div>
            </div>
            <div class="trip-info-item">
                <i class="fas fa-bus"></i>
                <div>
                    <span class="trip-label">Armada</span>
                    <strong><?= htmlspecialchars($schedule['armada_kode']) ?> · <?= $schedule['kelas'] ?></strong>
                </div>
            </div>
            <div class="trip-info-item">
                <i class="fas fa-users"></i>
                <div>
                    <span class="trip-label">Penumpang</span>
                    <strong><?= $passengers ?> orang</strong>
                </div>
            </div>
        </div>

        <form method="POST" id="bookingForm" <?= $booking_success ? 'style="display:none;"' : '' ?>>
            <input type="hidden" name="schedule_id" value="<?= $schedule_id ?>">
            <input type="hidden" name="date"        value="<?= htmlspecialchars($date) ?>">

            <div class="seat-layout">
                <!-- SEAT MAP -->
                <div class="seat-map-section">
                    <h3><i class="fas fa-map"></i> Peta Kursi</h3>

                    <div class="seat-legend">
                        <div class="legend-item"><div class="seat-demo seat-available"></div><span>Tersedia</span></div>
                        <div class="legend-item"><div class="seat-demo seat-selected"></div><span>Dipilih</span></div>
                        <div class="legend-item"><div class="seat-demo seat-booked"></div><span>Terisi</span></div>
                    </div>

                    <div class="bus-container">
                        <div class="bus-front">
                            <div class="bus-driver"><i class="fas fa-steering-wheel"></i><span>Pengemudi</span></div>
                            <div class="bus-door"><i class="fas fa-door-open"></i> Pintu</div>
                        </div>
                        <div class="bus-body">
                            <div class="seat-header-row">
                                <span></span>
                                <span class="col-label">1</span>
                                <span class="col-label">2</span>
                                <span class="col-aisle"></span>
                                <span class="col-label">3</span>
                                <span class="col-label">4</span>
                            </div>
                            <?php foreach($rows_seat as $row): ?>
                            <div class="seat-row">
                                <span class="row-label"><?= $row ?></span>
                                <?php foreach($cols_left as $col):
                                    $sid = $row.$col;
                                    $booked = in_array($sid, $booked_seats);
                                ?>
                                <div class="seat <?= $booked ? 'seat-booked' : 'seat-available' ?>"
                                     data-seat="<?= $sid ?>"
                                     <?= $booked ? '' : 'onclick="toggleSeat(this)"' ?>
                                     title="Kursi <?= $sid ?> — <?= $booked ? 'Terisi' : 'Tersedia' ?>">
                                    <i class="fas fa-chair"></i>
                                    <span><?= $sid ?></span>
                                </div>
                                <?php endforeach; ?>
                                <div class="seat-aisle"></div>
                                <?php foreach($cols_right as $col):
                                    $sid = $row.$col;
                                    $booked = in_array($sid, $booked_seats);
                                ?>
                                <div class="seat <?= $booked ? 'seat-booked' : 'seat-available' ?>"
                                     data-seat="<?= $sid ?>"
                                     <?= $booked ? '' : 'onclick="toggleSeat(this)"' ?>
                                     title="Kursi <?= $sid ?> — <?= $booked ? 'Terisi' : 'Tersedia' ?>">
                                    <i class="fas fa-chair"></i>
                                    <span><?= $sid ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="bus-back">
                            <div class="bus-back-label"><i class="fas fa-door-open"></i> Pintu Belakang</div>
                        </div>
                    </div>

                    <!-- Info armada dari DB -->
                    <div style="background:#f8f9fa;border-radius:10px;padding:12px 16px;margin-top:14px;font-size:0.82rem;color:#555;">
                        <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
                            <span><i class="fas fa-bus" style="color:#FF6B35;"></i> <strong><?= htmlspecialchars($schedule['armada_kode']) ?></strong> — <?= htmlspecialchars($schedule['armada_nama']) ?></span>
                            <span><i class="fas fa-star" style="color:#FF6B35;"></i> Kelas: <strong><?= $schedule['kelas'] ?></strong></span>
                            <span><i class="fas fa-chair" style="color:#FF6B35;"></i> Kapasitas: <strong><?= $kapasitas ?> kursi</strong></span>
                            <?php
                            $fas_list = array_filter(array_map('trim', explode(',', $schedule['fasilitas'] ?? '')));
                            foreach($fas_list as $f): ?>
                            <span style="background:#fff;border:1px solid #e0e0e0;padding:2px 8px;border-radius:50px;">
                                <i class="fas fa-check" style="color:#38a169;font-size:0.7rem;"></i> <?= htmlspecialchars($f) ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="seat-info-note">
                        <i class="fas fa-info-circle"></i>
                        Pilih <strong><?= $passengers ?></strong> kursi untuk <?= $passengers ?> penumpang
                        &nbsp;|&nbsp; Kapasitas armada: <strong><?= $kapasitas ?> kursi</strong>
                    </div>

                    <!-- Statistik kursi -->
                    <div class="seat-stats">
                        <div class="seat-stat-item">
                            <span class="seat-stat-dot dot-available"></span>
                            <span>Tersedia: <strong><?= $total_seats - count($booked_seats) ?></strong></span>
                        </div>
                        <div class="seat-stat-item">
                            <span class="seat-stat-dot dot-booked"></span>
                            <span>Terisi: <strong><?= count($booked_seats) ?></strong></span>
                        </div>
                        <div class="seat-stat-item">
                            <span class="seat-stat-dot dot-total"></span>
                            <span>Total: <strong><?= $total_seats ?></strong></span>
                        </div>
                    </div>
                </div>

                <!-- BOOKING FORM -->
                <div class="booking-form-section">
                    <h3><i class="fas fa-user-edit"></i> Data Penumpang</h3>

                    <div class="selected-seats-display">
                        <h4>Kursi Dipilih <span id="seatCountBadge" class="seat-count-badge">0/<?= $passengers ?></span></h4>
                        <div class="selected-seats-list" id="selectedSeatsList">
                            <span class="no-seat-msg">Belum ada kursi dipilih</span>
                        </div>
                        <div id="seatInputs"></div>
                    </div>

                    <div class="passenger-form">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nama Penumpang Utama</label>
                            <input type="text" name="passenger_name" placeholder="Nama sesuai KTP"
                                   value="<?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['name']) : htmlspecialchars($_POST['passenger_name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> No. Telepon</label>
                            <input type="tel" name="passenger_phone" placeholder="08123456789"
                                   value="<?= htmlspecialchars($_POST['passenger_phone'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="passenger_email" placeholder="email@contoh.com"
                                   value="<?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['email']) : htmlspecialchars($_POST['passenger_email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-sticky-note"></i> Catatan (opsional)</label>
                            <textarea name="notes" placeholder="Permintaan khusus..." rows="3"><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="price-summary">
                        <h4><i class="fas fa-receipt"></i> Ringkasan Harga</h4>
                        <div class="price-row">
                            <span>Harga tiket</span>
                            <span>Rp <?= number_format($schedule['harga'],0,',','.') ?> × <span id="seatCount">0</span></span>
                        </div>
                        <div class="price-row">
                            <span>Biaya layanan</span>
                            <span>Rp 5.000</span>
                        </div>
                        <div class="price-row price-total">
                            <strong>Total</strong>
                            <strong id="totalPrice">Rp 0</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full btn-lg" id="bookBtn" disabled>
                        <i class="fas fa-ticket-alt"></i> Pesan Sekarang
                    </button>
                    <p class="booking-note"><i class="fas fa-shield-alt"></i> Pembayaran aman & terenkripsi</p>
                </div>
            </div>
        </form>
    </div>
</div>

<footer class="footer-simple">
    <div class="container">
        <p>&copy; 2026 NusaShuttle — Travel Shuttle Pulau Jawa. All rights reserved. | <a href="index.php">Kembali ke Beranda</a></p>
    </div>
</footer>

<script>
const maxSeats    = <?= $passengers ?>;
const pricePerSeat = <?= $schedule['harga'] ?>;
let selectedSeats = [];

function toggleSeat(el) {
    const seatId = el.dataset.seat;
    if (el.classList.contains('seat-selected')) {
        el.classList.replace('seat-selected', 'seat-available');
        selectedSeats = selectedSeats.filter(s => s !== seatId);
    } else {
        if (selectedSeats.length >= maxSeats) {
            alert('Anda hanya dapat memilih ' + maxSeats + ' kursi!');
            return;
        }
        el.classList.replace('seat-available', 'seat-selected');
        selectedSeats.push(seatId);
    }
    updateSummary();
}

function updateSummary() {
    const list    = document.getElementById('selectedSeatsList');
    const inputs  = document.getElementById('seatInputs');
    const countEl = document.getElementById('seatCount');
    const badgeEl = document.getElementById('seatCountBadge');
    const totalEl = document.getElementById('totalPrice');
    const bookBtn = document.getElementById('bookBtn');

    list.innerHTML = selectedSeats.length === 0
        ? '<span class="no-seat-msg">Belum ada kursi dipilih</span>'
        : selectedSeats.map(s => `<span class="selected-seat-tag"><i class="fas fa-chair"></i> ${s}</span>`).join('');

    inputs.innerHTML = selectedSeats.map(s =>
        `<input type="hidden" name="seats[]" value="${s}">`).join('');

    countEl.textContent = selectedSeats.length;
    badgeEl.textContent = selectedSeats.length + '/' + maxSeats;
    badgeEl.style.background = selectedSeats.length === maxSeats ? 'var(--primary)' : '#ccc';

    const total = (pricePerSeat * selectedSeats.length) + 5000;
    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');

    const ready = selectedSeats.length === maxSeats;
    bookBtn.disabled = !ready;
    bookBtn.style.opacity = ready ? '1' : '0.6';
}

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
</script>
</body>
</html>
