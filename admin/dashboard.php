<?php
require "../config/session.php";
require "../config/koneksi.php";
require "../functions/auth.php";
cekAdmin();

require "../functions/upload.php";

$totalKategori = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori"));
$totalProduk   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM produk"));
$totalUser     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));

$resTrx  = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(total),0) as revenue FROM transaksi");
$dataTrx = mysqli_fetch_assoc($resTrx);
$totalTrx = $dataTrx['total'];
$totalRev = $dataTrx['revenue'];

$recentTrx = mysqli_query($conn, "
    SELECT t.id_transaksi, t.total, t.tanggal, t.status, u.nama
    FROM transaksi t JOIN users u ON t.id_user = u.id_user
    ORDER BY t.tanggal DESC LIMIT 5
");

$jam   = (int) date('H');
$salam = $jam < 12 ? 'Selamat Pagi' : ($jam < 17 ? 'Selamat Siang' : ($jam < 20 ? 'Selamat Sore' : 'Selamat Malam'));

require "layout/header.php";
require "layout/sidebar.php";
require "layout/navbar.php";
?>

<style>
/* ══════════════════════════════════════════
   DASHBOARD DARK THEME — full rework
   ══════════════════════════════════════════ */

/* Pastikan body & wrapper tidak putih */
body { background: #080814 !important; }
.content-wrapper { background: #080814 !important; }
.content { padding: 28px; }

/* ── HERO BANNER ── */
.dash-hero {
    position: relative;
    background: linear-gradient(135deg, #0d0b2e 0%, #1a0a3e 30%, #0e1a50 60%, #0a2040 100%);
    border-radius: 22px;
    padding: 42px 44px 38px;
    margin-bottom: 28px;
    overflow: hidden;
    color: #fff;
    border: 1px solid rgba(124,58,237,0.2);
    box-shadow: 0 0 80px rgba(124,58,237,0.15), 0 0 40px rgba(37,99,235,0.1);
}

/* grid pattern */
.dash-hero::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
    background-size: 44px 44px;
    pointer-events: none;
}

/* aurora blobs */
.hero-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    pointer-events: none;
    opacity: 0.55;
    animation: blobFloat 7s ease-in-out infinite;
}
.hero-blob-1 {
    width: 340px; height: 340px;
    background: radial-gradient(circle, #7c3aed, transparent 70%);
    top: -100px; right: 80px;
    animation-delay: 0s;
}
.hero-blob-2 {
    width: 260px; height: 260px;
    background: radial-gradient(circle, #2563eb, transparent 70%);
    bottom: -80px; right: 260px;
    animation-delay: 2s;
}
.hero-blob-3 {
    width: 180px; height: 180px;
    background: radial-gradient(circle, #06b6d4, transparent 70%);
    top: 10px; right: 420px;
    opacity: 0.3;
    animation-delay: 4s;
}
@keyframes blobFloat {
    0%,100% { transform: translateY(0) scale(1); }
    50%      { transform: translateY(-18px) scale(1.06); }
}

.hero-content { position: relative; z-index: 2; }

.hero-date {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 30px;
    padding: 5px 14px;
    font-size: 0.78rem; font-weight: 600;
    color: rgba(255,255,255,0.75);
    margin-bottom: 16px;
    letter-spacing: 0.3px;
}

.hero-title {
    font-size: 1.9rem; font-weight: 800;
    letter-spacing: -0.5px; line-height: 1.2;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #fff 0%, #c4b5fd 50%, #93c5fd 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-sub { color: rgba(255,255,255,0.5); font-size: 0.92rem; margin-bottom: 26px; }

.hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }

.hero-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px;
    border-radius: 12px; font-weight: 700; font-size: 0.88rem;
    text-decoration: none; transition: all .2s; border: none; cursor: pointer;
}
.hero-btn-solid {
    background: linear-gradient(135deg, #7c3aed, #2563eb);
    color: #fff;
    box-shadow: 0 4px 20px rgba(124,58,237,0.45);
}
.hero-btn-solid:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(124,58,237,0.55); color: #fff; }
.hero-btn-ghost {
    background: rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.85);
    border: 1px solid rgba(255,255,255,0.15);
    backdrop-filter: blur(6px);
}
.hero-btn-ghost:hover { background: rgba(255,255,255,0.14); color: #fff; transform: translateY(-2px); }

/* Revenue pill di kanan hero */
.hero-rev-pill {
    position: absolute; right: 44px; top: 50%;
    transform: translateY(-50%);
    z-index: 2;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 18px;
    padding: 20px 28px;
    text-align: center;
    display: none; /* tampil hanya >= 1100px */
}
@media (min-width: 1100px) { .hero-rev-pill { display: block; } }
.hero-rev-label { font-size: 0.72rem; color: rgba(255,255,255,0.45); font-weight: 600; text-transform: uppercase; letter-spacing: .8px; margin-bottom: 6px; }
.hero-rev-val { font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, #a78bfa, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

/* ── STAT CARDS ── */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}

.sc {
    position: relative;
    border-radius: 18px;
    padding: 24px;
    overflow: hidden;
    border: 1px solid transparent;
    transition: transform .25s, box-shadow .25s;
    cursor: default;
}
.sc:hover { transform: translateY(-4px); }

/* Purple card */
.sc-1 {
    background: linear-gradient(145deg, #1a0f3e, #2a1060);
    border-color: rgba(124,58,237,0.3);
    box-shadow: 0 4px 24px rgba(124,58,237,0.12);
}
.sc-1:hover { box-shadow: 0 0 0 1px rgba(124,58,237,0.5), 0 8px 40px rgba(124,58,237,0.3); }

/* Blue card */
.sc-2 {
    background: linear-gradient(145deg, #0a1535, #0d2060);
    border-color: rgba(37,99,235,0.3);
    box-shadow: 0 4px 24px rgba(37,99,235,0.12);
}
.sc-2:hover { box-shadow: 0 0 0 1px rgba(37,99,235,0.5), 0 8px 40px rgba(37,99,235,0.3); }

/* Teal card */
.sc-3 {
    background: linear-gradient(145deg, #052825, #063d38);
    border-color: rgba(16,185,129,0.3);
    box-shadow: 0 4px 24px rgba(16,185,129,0.1);
}
.sc-3:hover { box-shadow: 0 0 0 1px rgba(16,185,129,0.5), 0 8px 40px rgba(16,185,129,0.25); }

/* Orange card */
.sc-4 {
    background: linear-gradient(145deg, #2a1200, #3d1e00);
    border-color: rgba(234,88,12,0.3);
    box-shadow: 0 4px 24px rgba(234,88,12,0.1);
}
.sc-4:hover { box-shadow: 0 0 0 1px rgba(234,88,12,0.5), 0 8px 40px rgba(234,88,12,0.25); }

/* glow blob inside card */
.sc-glow-orb {
    position: absolute;
    width: 120px; height: 120px;
    border-radius: 50%;
    bottom: -40px; right: -30px;
    filter: blur(45px);
    opacity: 0.5;
    pointer-events: none;
}
.sc-1 .sc-glow-orb { background: #7c3aed; }
.sc-2 .sc-glow-orb { background: #2563eb; }
.sc-3 .sc-glow-orb { background: #10b981; }
.sc-4 .sc-glow-orb { background: #ea580c; }

/* second smaller orb, top-left */
.sc-glow-orb2 {
    position: absolute;
    width: 60px; height: 60px;
    border-radius: 50%;
    top: -15px; left: -10px;
    filter: blur(28px);
    opacity: 0.3;
    pointer-events: none;
}
.sc-1 .sc-glow-orb2 { background: #a78bfa; }
.sc-2 .sc-glow-orb2 { background: #60a5fa; }
.sc-3 .sc-glow-orb2 { background: #34d399; }
.sc-4 .sc-glow-orb2 { background: #fb923c; }

.sc-icon-wrap {
    width: 46px; height: 46px;
    border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    font-size: 21px; margin-bottom: 18px;
    position: relative; z-index: 1;
}
.sc-1 .sc-icon-wrap { background: rgba(124,58,237,0.25); color: #c4b5fd; }
.sc-2 .sc-icon-wrap { background: rgba(37,99,235,0.25);  color: #93c5fd; }
.sc-3 .sc-icon-wrap { background: rgba(16,185,129,0.25); color: #6ee7b7; }
.sc-4 .sc-icon-wrap { background: rgba(234,88,12,0.25);  color: #fdba74; }

.sc-number {
    font-size: 2.2rem; font-weight: 800;
    color: #fff; line-height: 1;
    margin-bottom: 5px;
    position: relative; z-index: 1;
}
.sc-label {
    font-size: 0.79rem; font-weight: 600;
    color: rgba(255,255,255,0.45);
    text-transform: uppercase; letter-spacing: .6px;
    position: relative; z-index: 1;
}

/* ── BOTTOM GRID ── */
.dash-bottom {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 20px;
}

/* Recent transactions card */
.dash-card {
    background: #0e0e24;
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 18px;
    overflow: hidden;
}
.dash-card-head {
    padding: 18px 24px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(255,255,255,0.02);
}
.dash-card-head h5 {
    font-size: 0.92rem; font-weight: 700;
    color: #fff; margin: 0;
    display: flex; align-items: center; gap: 8px;
}
.dash-card-head h5 i { color: #a78bfa; }
.dash-card-head a { font-size: 0.8rem; color: #a78bfa; text-decoration: none; font-weight: 600; }
.dash-card-head a:hover { color: #c4b5fd; }

/* trx table */
.rtx-table { width: 100%; border-collapse: collapse; }
.rtx-table th {
    padding: 11px 20px;
    font-size: 0.7rem; color: rgba(255,255,255,0.3);
    font-weight: 700; text-transform: uppercase; letter-spacing: .7px;
    background: rgba(255,255,255,0.02);
}
.rtx-table td {
    padding: 13px 20px;
    font-size: 0.86rem; color: rgba(255,255,255,0.7);
    border-top: 1px solid rgba(255,255,255,0.04);
}
.rtx-table tr:hover td { background: rgba(124,58,237,0.05); }
.rtx-id { font-weight: 800; color: #a78bfa !important; }
.rtx-price { font-weight: 700; color: #fff !important; }
.rtx-date { color: rgba(255,255,255,0.3) !important; }

.rtx-badge {
    display: inline-flex; align-items: center;
    padding: 3px 10px; border-radius: 20px;
    font-size: 0.71rem; font-weight: 700;
}
.rb-pending    { background: rgba(245,158,11,0.15); color: #fcd34d; }
.rb-diproses   { background: rgba(37,99,235,0.15);  color: #93c5fd; }
.rb-selesai    { background: rgba(16,185,129,0.15); color: #6ee7b7; }
.rb-dibatalkan { background: rgba(239,68,68,0.15);  color: #fca5a5; }

/* Quick links */
.ql-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 16px; }
.ql-btn {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 9px; padding: 20px 12px;
    border-radius: 14px; text-decoration: none;
    font-size: 0.78rem; font-weight: 700;
    transition: all .2s; position: relative; overflow: hidden;
    border: 1px solid transparent;
}
.ql-btn::before {
    content: '';
    position: absolute; inset: 0;
    opacity: 0; transition: opacity .2s;
}
.ql-btn:hover::before { opacity: 1; }
.ql-btn:hover { transform: translateY(-3px); }

.ql-1 { background: rgba(124,58,237,0.1); border-color: rgba(124,58,237,0.2); color: #c4b5fd; }
.ql-1::before { background: rgba(124,58,237,0.1); }
.ql-1:hover { border-color: rgba(124,58,237,0.5); box-shadow: 0 4px 20px rgba(124,58,237,0.25); color: #e9d5ff; }

.ql-2 { background: rgba(37,99,235,0.1); border-color: rgba(37,99,235,0.2); color: #93c5fd; }
.ql-2:hover { border-color: rgba(37,99,235,0.5); box-shadow: 0 4px 20px rgba(37,99,235,0.25); color: #bfdbfe; }

.ql-3 { background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.2); color: #6ee7b7; }
.ql-3:hover { border-color: rgba(16,185,129,0.5); box-shadow: 0 4px 20px rgba(16,185,129,0.2); color: #a7f3d0; }

.ql-4 { background: rgba(234,88,12,0.1); border-color: rgba(234,88,12,0.2); color: #fdba74; }
.ql-4:hover { border-color: rgba(234,88,12,0.5); box-shadow: 0 4px 20px rgba(234,88,12,0.2); color: #fed7aa; }

.ql-5 {
    grid-column: span 2;
    background: linear-gradient(135deg, rgba(124,58,237,0.15), rgba(37,99,235,0.15));
    border-color: rgba(124,58,237,0.25); color: #c4b5fd;
    flex-direction: row; justify-content: center;
}
.ql-5:hover { border-color: rgba(124,58,237,0.5); box-shadow: 0 4px 20px rgba(124,58,237,0.2); color: #e9d5ff; }

.ql-btn i { font-size: 22px; position: relative; z-index: 1; }
.ql-btn span { position: relative; z-index: 1; }

@media (max-width: 1100px) {
    .stat-grid { grid-template-columns: repeat(2, 1fr); }
    .dash-bottom { grid-template-columns: 1fr; }
    .hero-rev-pill { display: none !important; }
}
@media (max-width: 600px) {
    .stat-grid { grid-template-columns: 1fr; }
    .dash-hero { padding: 28px 22px; }
    .hero-title { font-size: 1.4rem; }
}
</style>

<div class="content">

    <!-- HERO BANNER -->
    <div class="dash-hero">
        <div class="hero-blob hero-blob-1"></div>
        <div class="hero-blob hero-blob-2"></div>
        <div class="hero-blob hero-blob-3"></div>

        <div class="hero-content">
            <div class="hero-date">
                <i class="bi bi-calendar3"></i>
                <?= date('l, d F Y'); ?>
            </div>
            <h1 class="hero-title"><?= $salam ?>, <?= htmlspecialchars($_SESSION['nama']); ?>! 👋</h1>
            <p class="hero-sub">Berikut ringkasan aktivitas toko kamu hari ini. Kelola semua dari sini.</p>
            <div class="hero-actions">
                <a href="produk/tambah.php" class="hero-btn hero-btn-solid">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Produk
                </a>
                <a href="transaksi/index.php" class="hero-btn hero-btn-ghost">
                    <i class="bi bi-receipt"></i> Lihat Transaksi
                </a>
            </div>
        </div>

        <div class="hero-rev-pill">
            <div class="hero-rev-label">Total Revenue</div>
            <div class="hero-rev-val">Rp <?= number_format($totalRev, 0, ',', '.'); ?></div>
        </div>
    </div>

    <!-- STAT CARDS -->
    <div class="stat-grid fx-stagger">
        <div class="sc sc-1">
            <div class="sc-glow-orb"></div>
            <div class="sc-glow-orb2"></div>
            <div class="sc-icon-wrap"><i class="bi bi-box-seam"></i></div>
            <div class="sc-number"><?= $totalProduk; ?></div>
            <div class="sc-label">Total Produk</div>
        </div>
        <div class="sc sc-2">
            <div class="sc-glow-orb"></div>
            <div class="sc-glow-orb2"></div>
            <div class="sc-icon-wrap"><i class="bi bi-tags"></i></div>
            <div class="sc-number"><?= $totalKategori; ?></div>
            <div class="sc-label">Total Kategori</div>
        </div>
        <div class="sc sc-3">
            <div class="sc-glow-orb"></div>
            <div class="sc-glow-orb2"></div>
            <div class="sc-icon-wrap"><i class="bi bi-people"></i></div>
            <div class="sc-number"><?= $totalUser; ?></div>
            <div class="sc-label">Total User</div>
        </div>
        <div class="sc sc-4">
            <div class="sc-glow-orb"></div>
            <div class="sc-glow-orb2"></div>
            <div class="sc-icon-wrap"><i class="bi bi-cart-check"></i></div>
            <div class="sc-number"><?= $totalTrx; ?></div>
            <div class="sc-label">Total Transaksi</div>
        </div>
    </div>

    <!-- BOTTOM -->
    <div class="dash-bottom">
        <!-- Recent Transactions -->
        <div class="dash-card">
            <div class="dash-card-head">
                <h5><i class="bi bi-clock-history"></i> Transaksi Terbaru</h5>
                <a href="transaksi/index.php">Lihat semua →</a>
            </div>
            <table class="rtx-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody class="fx-stagger">
                    <?php if (mysqli_num_rows($recentTrx) === 0): ?>
                    <tr><td colspan="5" style="text-align:center;padding:32px;color:rgba(255,255,255,0.2);">Belum ada transaksi</td></tr>
                    <?php else: while ($t = mysqli_fetch_assoc($recentTrx)): ?>
                    <tr>
                        <td class="rtx-id">#<?= $t['id_transaksi']; ?></td>
                        <td><?= htmlspecialchars($t['nama']); ?></td>
                        <td class="rtx-price">Rp <?= number_format($t['total'], 0, ',', '.'); ?></td>
                        <td>
                            <?php
                            $bc = ['pending'=>'rb-pending','diproses'=>'rb-diproses','selesai'=>'rb-selesai','dibatalkan'=>'rb-dibatalkan'];
                            $cls = $bc[$t['status']] ?? 'rb-pending';
                            ?>
                            <span class="rtx-badge <?= $cls ?>"><?= ucfirst($t['status']); ?></span>
                        </td>
                        <td class="rtx-date"><?= date('d M Y', strtotime($t['tanggal'])); ?></td>
                    </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Links -->
        <div class="dash-card">
            <div class="dash-card-head">
                <h5><i class="bi bi-lightning-charge"></i> Akses Cepat</h5>
            </div>
            <div class="ql-grid fx-stagger">
                <a href="kategori/index.php" class="ql-btn ql-1">
                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </a>
                <a href="produk/index.php" class="ql-btn ql-2">
                    <i class="bi bi-box-seam"></i>
                    <span>Produk</span>
                </a>
                <a href="users/index.php" class="ql-btn ql-3">
                    <i class="bi bi-people"></i>
                    <span>User</span>
                </a>
                <a href="transaksi/index.php" class="ql-btn ql-4">
                    <i class="bi bi-receipt"></i>
                    <span>Transaksi</span>
                </a>
                <a href="produk/tambah.php" class="ql-btn ql-5">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Produk Baru</span>
                </a>
            </div>
        </div>
    </div>

</div>

<?php require "layout/footer.php"; ?>
