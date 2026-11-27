<?php
require "layout/header.php";
require "../functions/transaksi.php";

$data = getTransaksiByUser($_SESSION['id_user']);

require "layout/navbar.php";
?>

<div class="container page-content">

    <div class="mb-4">
        <h1 class="section-title">📋 Riwayat Transaksi</h1>
        <p class="section-sub">Semua pesanan yang pernah kamu buat</p>
    </div>

    <?php
    $rows = [];
    while ($row = mysqli_fetch_assoc($data)) $rows[] = $row;
    ?>

    <?php if (empty($rows)): ?>
    <div class="empty-state">
        <i class="bi bi-receipt"></i>
        <p>Kamu belum punya transaksi.</p>
        <a href="produk.php" class="btn-primary-custom"><i class="bi bi-grid"></i> Mulai Belanja</a>
    </div>
    <?php else: ?>

    <table class="transaksi-table">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="fx-stagger">
        <?php foreach ($rows as $row):
            $statusClass = match(strtolower($row['status'])) {
                'selesai'    => 'selesai',
                'diproses'   => 'diproses',
                'dibatalkan' => 'dibatalkan',
                default      => 'menunggu',
            };
        ?>
        <tr>
            <td style="font-weight:700;color:#a78bfa;">#<?= $row['id_transaksi']; ?></td>
            <td style="color:var(--text-2);"><?= htmlspecialchars($row['tanggal']); ?></td>
            <td style="font-weight:700;">Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
            <td>
                <span class="status-badge <?= $statusClass; ?>">
                    <i class="bi bi-circle-fill" style="font-size:6px;"></i>
                    <?= ucfirst(htmlspecialchars($row['status'])); ?>
                </span>
            </td>
            <td>
                <a href="detail_transaksi.php?id=<?= $row['id_transaksi']; ?>"
                   class="btn-secondary-custom" style="padding:7px 14px;font-size:0.8rem;">
                    <i class="bi bi-eye"></i> Detail
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php endif; ?>

</div>

<?php require "layout/footer.php"; ?>
