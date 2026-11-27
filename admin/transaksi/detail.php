<?php
require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/transaksi.php";

cekAdmin();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$result   = getTransaksiById($id);
$transaksi = mysqli_fetch_assoc($result);
if (!$transaksi) { header("Location: index.php"); exit; }

// Update status dari form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    updateStatusTransaksi($id, $_POST['status']);
    header("Location: detail.php?id=$id&msg=update");
    exit;
}

$detail = getDetailTransaksi($id);

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-receipt"></i> Detail Transaksi #<?= $id; ?></h2>
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert-custom-success">
            <i class="bi bi-check-circle-fill"></i> Status berhasil diperbarui.
        </div>
    <?php endif; ?>

    <div class="row mb-4 g-3 fx-stagger">
        <div class="col-md-6">
            <div class="admin-card" style="margin-bottom:0;">
                <div class="admin-card-header">
                    <h5><i class="bi bi-info-circle"></i> Informasi Transaksi</h5>
                </div>
                <div style="padding:20px 24px;">
                    <table style="width:100%;font-size:0.88rem;">
                        <tr><td style="padding:8px 0;color:var(--adm-text3);width:140px;">ID Transaksi</td><td style="padding:8px 0;color:var(--adm-text1);">#<?= $transaksi['id_transaksi']; ?></td></tr>
                        <tr><td style="padding:8px 0;color:var(--adm-text3);">Pelanggan</td><td style="padding:8px 0;color:var(--adm-text1);"><?= htmlspecialchars($transaksi['nama']); ?></td></tr>
                        <tr><td style="padding:8px 0;color:var(--adm-text3);">Email</td><td style="padding:8px 0;color:var(--adm-text1);"><?= htmlspecialchars($transaksi['email']); ?></td></tr>
                        <tr><td style="padding:8px 0;color:var(--adm-text3);">Tanggal</td><td style="padding:8px 0;color:var(--adm-text1);"><?= date('d M Y H:i', strtotime($transaksi['tanggal'])); ?></td></tr>
                        <tr><td style="padding:8px 0;color:var(--adm-text3);">Total</td><td style="padding:8px 0;"><strong style="color:#a78bfa;font-size:1.05rem;">Rp <?= number_format($transaksi['total'], 0, ',', '.'); ?></strong></td></tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--adm-text3);">Status</td>
                            <td style="padding:8px 0;">
                                <?php
                                $badge = [
                                    'pending'    => 's-pending',
                                    'diproses'   => 's-diproses',
                                    'selesai'    => 's-selesai',
                                    'dibatalkan' => 's-dibatalkan',
                                ];
                                $cls = $badge[$transaksi['status']] ?? 's-pending';
                                ?>
                                <span class="status-badge <?= $cls; ?>"><?= ucfirst($transaksi['status']); ?></span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="admin-card" style="margin-bottom:0;">
                <div class="admin-card-header">
                    <h5><i class="bi bi-arrow-repeat"></i> Update Status</h5>
                </div>
                <div style="padding:20px 24px;">
                    <form method="POST">
                        <div class="form-group">
                            <label>Ubah Status Transaksi</label>
                            <select name="status">
                                <?php foreach (['pending','diproses','selesai','dibatalkan'] as $s): ?>
                                <option value="<?= $s; ?>" <?= $transaksi['status'] === $s ? 'selected' : ''; ?>>
                                    <?= ucfirst($s); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check-circle"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-bag-check"></i> Item yang Dibeli</h5>
        </div>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th width="80" style="text-align:center;">Qty</th>
                        <th width="150">Harga Satuan</th>
                        <th width="150">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="fx-stagger">
                    <?php while ($item = mysqli_fetch_assoc($detail)): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <?php if ($item['gambar']): ?>
                                <img src="../../uploads/produk/<?= htmlspecialchars($item['gambar']); ?>" class="prod-img" style="width:44px;height:44px;">
                                <?php endif; ?>
                                <span style="color:var(--adm-text1);font-weight:600;"><?= htmlspecialchars($item['nama_produk']); ?></span>
                            </div>
                        </td>
                        <td style="text-align:center;"><?= $item['jumlah']; ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td style="font-weight:700;color:var(--adm-text1);">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr style="background:var(--adm-card2);">
                        <th colspan="3" style="text-align:right;padding:14px 18px;color:var(--adm-text2);">Total</th>
                        <th style="padding:14px 18px;color:#a78bfa;font-size:1.05rem;">Rp <?= number_format($transaksi['total'], 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php require "../layout/footer.php"; ?>
