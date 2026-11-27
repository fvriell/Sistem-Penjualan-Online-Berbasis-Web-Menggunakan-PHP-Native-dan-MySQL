<?php
require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/user.php";

cekAdmin();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$result = getUserById($id);
$user   = mysqli_fetch_assoc($result);
if (!$user) { header("Location: index.php"); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $role     = $_POST['role'] ?? 'user';
    $password = $_POST['password'] ?? '';

    if (!$nama || !$email) {
        $error = 'Nama dan email wajib diisi.';
    } else {
        // Cek email duplikat (kecuali milik sendiri)
        $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE email = ? AND id_user != ?");
        mysqli_stmt_bind_param($cek, 'si', $email, $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = 'Email sudah digunakan user lain.';
        } else {
            if ($password) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, email=?, password=?, role=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $email, $hash, $role, $id);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, email=?, role=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, 'sssi', $nama, $email, $role, $id);
            }
            mysqli_stmt_execute($stmt);
            header("Location: index.php?msg=edit");
            exit;
        }
    }
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-person-gear"></i> Edit User</h2>
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <h2><i class="bi bi-pencil-square"></i> Detail User</h2>
        </div>
        <div class="form-card-body">

            <?php if ($error): ?>
                <div class="alert-custom-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama"
                           value="<?= htmlspecialchars($_POST['nama'] ?? $user['nama']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? $user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Password Baru <small style="text-transform:none;font-weight:400;">(kosongkan jika tidak diubah)</small></label>
                    <input type="password" name="password">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="user"  <?= ($user['role'] === 'user')  ? 'selected' : ''; ?>>User</option>
                        <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="index.php" class="btn-back">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require "../layout/footer.php"; ?>
