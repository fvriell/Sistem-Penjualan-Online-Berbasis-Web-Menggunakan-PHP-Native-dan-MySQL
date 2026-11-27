<?php
require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/transaksi.php";

cekAdmin();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_transaksi'])) {
    updateStatusTransaksi($_POST['id_transaksi'], $_POST['status']);
    header("Location: index.php?msg=update");
    exit;
}

// Hapus transaksi
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM detail_transaksi WHERE id_transaksi = $id");
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi = $id");
    header("Location: index.php?msg=hapus");
    exit;
}

// Filter status
$filterStatus = $_GET['status'] ?? '';
if ($filterStatus) {
    $fs       = mysqli_real_escape_string($conn, $filterStatus);
    $transaksi = mysqli_query($conn, "
        SELECT t.*, u.nama, u.email
        FROM transaksi t JOIN users u ON t.id_user = u.id_user
        WHERE t.status = '$fs'
        ORDER BY t.tanggal DESC
    ");
} else {
    $transaksi = getAllTransaksi();
}

$rows = [];
while ($row = mysqli_fetch_assoc($transaksi)) {
    $rows[] = $row;
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-receipt"></i> Data Transaksi</h2>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert-custom-success">
            <i class="bi bi-check-circle-fill"></i>
            <?php echo $_GET['msg'] === 'update' ? 'Status transaksi berhasil diperbarui.' : 'Transaksi berhasil dihapus.'; ?>
        </div>
    <?php endif; ?>

    <!-- Filter Status -->
    <div class="filter-tabs">
        <a href="index.php" class="filter-tab <?= !$filterStatus ? 'active' : ''; ?>">Semua</a>
        <?php foreach (['pending','diproses','selesai','dibatalkan'] as $s): ?>
        <a href="index.php?status=<?= $s; ?>"
           class="filter-tab <?= $filterStatus === $s ? 'active' : ''; ?>">
            <?= ucfirst($s); ?>
        </a>
        <?php endforeach; ?>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-list-ul"></i> Daftar Transaksi</h5>
            <span style="color:var(--adm-text3);font-size:0.8rem;"><?= count($rows); ?> transaksi</span>
        </div>

        <?php if (empty($rows)): ?>
        <div class="admin-empty">
            <i class="bi bi-receipt"></i>
            <p>Belum ada transaksi<?= $filterStatus ? ' dengan status ini.' : '.'; ?></p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>ID Trx</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th width="120">Tanggal</th>
                        <th width="120">Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody class="fx-stagger">
                    <?php $no = 1; foreach ($rows as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td style="font-weight:700;color:#a78bfa;">#<?= $row['id_transaksi']; ?></td>
                        <td>
                            <strong style="color:var(--adm-text1);"><?= htmlspecialchars($row['nama']); ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($row['email']); ?></small>
                        </td>
                        <td style="font-weight:700;color:var(--adm-text1);">Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                        <td><?= date('d M Y H:i', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <?php
                            $badge = [
                                'pending'     => 's-pending',
                                'diproses'    => 's-diproses',
                                'selesai'     => 's-selesai',
                                'dibatalkan'  => 's-dibatalkan',
                            ];
                            $cls = $badge[$row['status']] ?? 's-pending';
                            ?>
                            <span class="status-badge <?= $cls; ?>"><?= ucfirst($row['status']); ?></span>
                        </td>
                        <td>
                            <a href="detail.php?id=<?= $row['id_transaksi']; ?>" class="btn-detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="index.php?hapus=<?= $row['id_transaksi']; ?>"
                               class="btn-hapus"
                               onclick="return confirm('Hapus transaksi ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require "../layout/footer.php"; ?>
