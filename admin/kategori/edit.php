<?php

require_once "../../config/session.php";
require_once "../../config/koneksi.php";

require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/validasi.php";
require_once "../../functions/kategori.php";

cekAdmin();

if (!isset($_GET['id'])) {
    redirect("index.php");
}

$id = (int)$_GET['id'];

$result = getKategoriById($id);

if (!$result) {
    alertRedirect(
        "Kategori tidak ditemukan",
        "index.php"
    );
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    alertRedirect(
        "Kategori tidak ditemukan",
        "index.php"
    );
}

$error = [];

if (isset($_POST['update'])) {

    $nama = bersihkan($_POST['nama']);

    if ($pesan = validasiKosong($nama, "Nama Kategori")) {
        $error[] = $pesan;
    }

    if ($pesan = validasiPanjang($nama, "Nama Kategori", 3, 50)) {
        $error[] = $pesan;
    }

    if (empty($error)) {

        if (updateKategori($id, $nama) >= 0) {

            alertRedirect(
                "Data berhasil diubah",
                "index.php"
            );

        }

    }

}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";

?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-tag"></i> Edit Kategori</h2>
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <h2><i class="bi bi-pencil-square"></i> Detail Kategori</h2>
        </div>
        <div class="form-card-body">

            <?php if (!empty($error)): ?>
            <div class="alert-custom-danger">
                <?php foreach ($error as $e): ?>
                    <?= htmlspecialchars($e); ?><br>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input
                        type="text"
                        name="nama"
                        value="<?= htmlspecialchars($data['nama_kategori']); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="btn-save">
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
