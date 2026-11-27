<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../config/session.php";
require_once "../config/koneksi.php";
require_once "../functions/helper.php";
require_once "../functions/auth.php";
require_once "../functions/keranjang.php";
require_once "../functions/transaksi.php";

cekUser();

if (isset($_POST['checkout'])) {
    $id_user = (int)$_SESSION['id_user'];

    // Cek keranjang tidak kosong
    $result_cek = getKeranjang($id_user);
    $ada_item   = $result_cek && mysqli_num_rows($result_cek) > 0;

    if (!$ada_item) {
        $_SESSION['_flash'] = "Keranjang kosong, tidak bisa checkout.";
        header("Location: keranjang.php");
        exit;
    }

    // Jalankan checkout — fungsi ini memanggil getKeranjang() lagi secara internal
    $hasil = checkout($id_user);

    if (is_numeric($hasil) && $hasil > 0) {
        $_SESSION['_flash'] = "Checkout berhasil! ID Transaksi: #$hasil";
        header("Location: transaksi.php");
    } else {
        $_SESSION['_flash'] = "Checkout gagal: $hasil";
        header("Location: keranjang.php");
    }
    exit;
}

// ── Render halaman ──
require "layout/header.php";

$result = getKeranjang($_SESSION['id_user']);
$items  = [];
$total  = 0;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $row['subtotal'] = $row['harga'] * $row['jumlah'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}

require "layout/navbar.php";
?>

<div class="container page-content">

    <div class="mb-4">
        <h1 class="section-title">✅ Konfirmasi Checkout</h1>
        <p class="section-sub">Pastikan pesananmu sudah benar sebelum dikonfirmasi</p>
    </div>

    <?php if (!empty($_SESSION['_flash'])): ?>
    <div style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;
                border-radius:10px;padding:14px 18px;margin-bottom:20px;font-weight:600;">
        <?= htmlspecialchars($_SESSION['_flash']); ?>
    </div>
    <?php unset($_SESSION['_flash']); endif; ?>

    <?php if (empty($items)): ?>
    <div class="empty-state">
        <i class="bi bi-cart-x"></i>
        <p>Keranjang kamu kosong.</p>
        <a href="produk.php" class="btn-primary-custom"><i class="bi bi-grid"></i> Belanja Sekarang</a>
    </div>
    <?php else: ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="cart-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $row): ?>
                    <tr>
                        <td style="font-weight:600;"><?= htmlspecialchars($row['nama_produk']); ?></td>
                        <td class="price-col">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <span style="background:rgba(255,255,255,0.06);padding:4px 12px;border-radius:8px;font-weight:700;">
                                <?= $row['jumlah']; ?>
                            </span>
                        </td>
                        <td class="price-col" style="font-weight:800;">
                            Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="cart-summary">
                <div class="cart-total-label">Total Pembayaran</div>
                <div class="cart-total-val">Rp <?= number_format($total, 0, ',', '.'); ?></div>
                <form method="POST">
                    <button name="checkout" class="btn-primary-custom w-100 justify-content-center mb-3">
                        <i class="bi bi-check-circle"></i> Konfirmasi Checkout
                    </button>
                </form>
                <a href="keranjang.php" class="btn-secondary-custom w-100 justify-content-center">
                    <i class="bi bi-arrow-left"></i> Kembali ke Keranjang
                </a>
            </div>
        </div>
    </div>

    <?php endif; ?>

</div>

<?php require "layout/footer.php"; ?>
