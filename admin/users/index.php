<?php
require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/user.php";

cekAdmin();

// Hapus user
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    // Jangan hapus diri sendiri
    if ($id !== (int) $_SESSION['id_user']) {
        mysqli_query($conn, "DELETE FROM users WHERE id_user = $id");
    }
    header("Location: index.php?msg=hapus");
    exit;
}

// Cari user
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword'] ?? '');
    $users = mysqli_query($conn, "SELECT * FROM users WHERE nama LIKE '%$keyword%' OR email LIKE '%$keyword%' ORDER BY id_user DESC");
} else {
    $users = getAllUser();
}

$rows = [];
while ($row = mysqli_fetch_assoc($users)) {
    $rows[] = $row;
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-people"></i> Data User</h2>
        <a href="tambah.php" class="btn-purple">
            <i class="bi bi-plus-circle"></i> Tambah User
        </a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert-custom-success">
            <i class="bi bi-check-circle-fill"></i>
            <?php
            $msgs = [
                'hapus'  => 'User berhasil dihapus.',
                'tambah' => 'User berhasil ditambahkan.',
                'edit'   => 'User berhasil diperbarui.',
            ];
            echo $msgs[$_GET['msg']] ?? 'Berhasil.';
            ?>
        </div>
    <?php endif; ?>

    <form method="GET" class="search-bar">
        <input type="text" name="keyword"
               placeholder="Cari nama atau email..."
               value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        <button type="submit" name="cari"><i class="bi bi-search"></i> Cari</button>
    </form>

    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-list-ul"></i> Daftar User</h5>
            <span style="color:var(--adm-text3);font-size:0.8rem;"><?= count($rows); ?> user</span>
        </div>

        <?php if (empty($rows)): ?>
        <div class="admin-empty">
            <i class="bi bi-people"></i>
            <p>Belum ada user.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="90">Role</th>
                        <th width="140">Terdaftar</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody class="fx-stagger">
                    <?php $no = 1; foreach ($rows as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td style="font-weight:600;color:var(--adm-text1);"><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td>
                            <span class="<?= $row['role'] === 'admin' ? 'badge-role-admin' : 'badge-role-user'; ?>">
                                <?= $row['role']; ?>
                            </span>
                        </td>
                        <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_user']; ?>" class="btn-edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php if ($row['id_user'] != $_SESSION['id_user']): ?>
                            <a href="index.php?hapus=<?= $row['id_user']; ?>"
                               class="btn-hapus"
                               onclick="return confirm('Yakin hapus user ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                            <?php endif; ?>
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
