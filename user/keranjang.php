<?php
require "layout/header.php";
require "../functions/keranjang.php";

$data = getKeranjang($_SESSION['id_user']);

require "layout/navbar.php";
?>

<div class="container page-content">

    <div class="mb-4">
        <h1 class="section-title">🛒 Keranjang Belanja</h1>
        <p class="section-sub">Review produk sebelum checkout</p>
    </div>

    <?php
    $total = 0;
    $ada = false;
    $items = [];
    while ($row = mysqli_fetch_assoc($data)) {
        $row['subtotal'] = $row['harga'] * $row['jumlah'];
        $total += $row['subtotal'];
        $items[] = $row;
        $ada = true;
    }
    ?>

    <?php if (!$ada): ?>
    <div class="empty-state">
        <i class="bi bi-cart-x"></i>
        <p>Keranjang kamu masih kosong.</p>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="fx-stagger">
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
                        <td>
                            <a href="hapus_keranjang.php?id=<?= $row['id_keranjang']; ?>"
                               class="btn-danger-custom"
                               onclick="return confirm('Hapus item ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="cart-summary">
                <div class="cart-total-label">Total Belanja</div>
                <div class="cart-total-val">Rp <?= number_format($total, 0, ',', '.'); ?></div>
                <a href="checkout.php" class="btn-primary-custom w-100 justify-content-center mb-3">
                    <i class="bi bi-cart-check"></i> Checkout Sekarang
                </a>
                <a href="produk.php" class="btn-secondary-custom w-100 justify-content-center">
                    <i class="bi bi-arrow-left"></i> Lanjut Belanja
                </a>
            </div>
        </div>
    </div>

    <?php endif; ?>

</div>

<?php require "layout/footer.php"; ?>
