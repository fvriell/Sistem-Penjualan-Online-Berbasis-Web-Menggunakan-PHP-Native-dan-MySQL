<?php
require "layout/header.php";
require "../functions/transaksi.php";

if (!isset($_GET['id'])) {
    header("Location: transaksi.php"); exit;
}

$id = (int)$_GET['id'];
$data = getDetailTransaksi($id);

require "layout/navbar.php";
?>

<div class="container page-content">

    <div class="mb-4">
        <a href="transaksi.php" class="btn-secondary-custom mb-4" style="display:inline-flex;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h1 class="section-title">Detail Transaksi <span style="color:#a78bfa;">#<?= $id; ?></span></h1>
    </div>

    <?php
    $items = [];
    $total = 0;
    while ($row = mysqli_fetch_assoc($data)) {
        $row['subtotal'] = $row['harga'] * $row['jumlah'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
    ?>

    <?php if (empty($items)): ?>
    <div class="empty-state"><i class="bi bi-inbox"></i><p>Data transaksi tidak ditemukan.</p></div>
    <?php else: ?>

    <div class="cart-wrap mb-4">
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

    <div class="cart-summary" style="max-width:360px;">
        <div class="cart-total-label">Total Transaksi</div>
        <div class="cart-total-val">Rp <?= number_format($total, 0, ',', '.'); ?></div>
    </div>

    <?php endif; ?>

</div>

<?php require "layout/footer.php"; ?>
