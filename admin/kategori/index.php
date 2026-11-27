<?php
require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/kategori.php";

cekAdmin();

if (isset($_GET['cari'])) {
    $kategori = cariKategori($_GET['keyword'] ?? '');
} else {
    $kategori = getKategori();
}

$rows = [];
while ($row = mysqli_fetch_assoc($kategori)) {
    $rows[] = $row;
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-tags"></i> Data Kategori</h2>
        <a href="tambah.php" class="btn-purple">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    <form method="GET" class="search-bar">
        <input
            type="text"
            name="keyword"
            placeholder="Cari kategori..."
            value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        <button type="submit" name="cari"><i class="bi bi-search"></i> Cari</button>
    </form>

    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-list-ul"></i> Daftar Kategori</h5>
            <span style="color:var(--adm-text3);font-size:0.8rem;"><?= count($rows); ?> kategori</span>
        </div>

        <?php if (empty($rows)): ?>
        <div class="admin-empty">
            <i class="bi bi-tags"></i>
            <p>Belum ada kategori.</p>
            <small class="text-muted">Tambahkan kategori pertama untuk mulai mengelompokkan produk.</small>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody class="fx-stagger">
                    <?php $no = 1; foreach ($rows as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td style="font-weight:600;color:var(--adm-text1);"><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_kategori']; ?>" class="btn-edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_kategori']; ?>"
                               class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus kategori ini?')">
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
