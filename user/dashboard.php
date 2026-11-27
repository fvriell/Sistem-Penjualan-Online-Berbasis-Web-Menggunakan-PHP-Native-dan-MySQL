<?php
require "layout/header.php";
require "../functions/transaksi.php";

$totalProduk = mysqli_num_rows(
    mysqli_query($conn, "SELECT id_produk FROM produk")
);
$totalKategori = mysqli_num_rows(
    mysqli_query($conn, "SELECT id_kategori FROM kategori")
);
$totalTransaksi = mysqli_num_rows(
    mysqli_query($conn, "SELECT id_transaksi FROM transaksi WHERE id_user=" . (int)$_SESSION['id_user'])
);

require "layout/navbar.php";
?>

<div class="container page-content">

    <!-- Welcome banner -->
    <div class="welcome-banner">
        <div class="welcome-banner-content">
            <div class="welcome-title">Halo, <?= htmlspecialchars($_SESSION['nama']); ?> 👋</div>
            <p class="welcome-sub">Selamat datang kembali! Temukan produk terbaik pilihan kamu.</p>
            <a href="produk.php" class="btn-primary-custom">
                <i class="bi bi-grid"></i> Lihat Semua Produk
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4 fx-stagger">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon purple"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="stat-label">Total Produk</div>
                    <div class="stat-value"><?= $totalProduk; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-tags"></i></div>
                <div>
                    <div class="stat-label">Kategori</div>
                    <div class="stat-value"><?= $totalKategori; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-receipt-cutoff"></i></div>
                <div>
                    <div class="stat-label">Transaksi Saya</div>
                    <div class="stat-value"><?= $totalTransaksi; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick links -->
    <div class="row g-3 fx-stagger">
        <div class="col-md-6">
            <div class="stat-card" style="cursor:pointer;" onclick="location.href='keranjang.php'">
                <div class="stat-icon purple"><i class="bi bi-cart3"></i></div>
                <div>
                    <div class="stat-label">Keranjang Belanja</div>
                    <div style="color:var(--text-2);font-size:0.88rem;margin-top:4px;">
                        Lihat item yang sudah kamu tambahkan
                    </div>
                </div>
                <i class="bi bi-chevron-right ms-auto" style="color:var(--text-3);"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card" style="cursor:pointer;" onclick="location.href='transaksi.php'">
                <div class="stat-icon green"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="stat-label">Riwayat Transaksi</div>
                    <div style="color:var(--text-2);font-size:0.88rem;margin-top:4px;">
                        Cek status pesanan kamu
                    </div>
                </div>
                <i class="bi bi-chevron-right ms-auto" style="color:var(--text-3);"></i>
            </div>
        </div>
    </div>

</div>

<?php require "layout/footer.php"; ?>
