<?php

require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/produk.php";

cekAdmin();

if (isset($_GET['cari'])) {
    $produk = cariProduk($_GET['keyword'] ?? '');
} else {
    $produk = getProduk();
}

$rows = [];
while ($row = mysqli_fetch_assoc($produk)) {
    $rows[] = $row;
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-box-seam"></i> Data Produk</h2>
        <a href="tambah.php" class="btn-purple">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    <form method="GET" class="search-bar">
        <input
            type="text"
            name="keyword"
            placeholder="Cari produk..."
            value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        <button type="submit" name="cari"><i class="bi bi-search"></i> Cari</button>
    </form>

    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-list-ul"></i> Daftar Produk</h5>
            <span style="color:var(--adm-text3);font-size:0.8rem;"><?= count($rows); ?> produk</span>
        </div>

        <?php if (empty($rows)): ?>
        <div class="admin-empty">
            <i class="bi bi-box-seam"></i>
            <p>Belum ada produk.</p>
            <small class="text-muted">Tambahkan produk pertama untuk mulai berjualan.</small>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="90">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody class="fx-stagger">
                    <?php $no = 1; foreach ($rows as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <?php if ($row['gambar']): ?>
                                <img src="../../uploads/produk/<?= htmlspecialchars($row['gambar']); ?>"
                                     class="prod-img" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
                            <?php else: ?>
                                <span class="prod-img-placeholder"><i class="bi bi-image"></i></span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:600;color:var(--adm-text1);"><?= htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td style="font-weight:700;color:#a78bfa;">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <?php
                            $stokCls = $row['stok'] <= 0 ? 'stok-out' : ($row['stok'] <= 5 ? 'stok-low' : 'stok-ok');
                            ?>
                            <span class="<?= $stokCls; ?>"><?= $row['stok']; ?></span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_produk']; ?>" class="btn-edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_produk']; ?>"
                               class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                <i class="bi bi-trash"></i> Hapus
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
