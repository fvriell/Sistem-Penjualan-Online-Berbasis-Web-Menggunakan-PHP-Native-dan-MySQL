<?php

require_once "../../config/session.php";
require_once "../../config/koneksi.php";

require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/validasi.php";
require_once "../../functions/kategori.php";

cekAdmin();

$error = [];

if (isset($_POST['simpan'])) {

    $nama = bersihkan($_POST['nama']);

    if ($pesan = validasiKosong($nama, "Nama Kategori")) {
        $error[] = $pesan;
    }

    if ($pesan = validasiPanjang($nama, "Nama Kategori", 3, 50)) {
        $error[] = $pesan;
    }

    if (empty($error)) {

        if (tambahKategori($nama) > 0) {

            alertRedirect(
                "Data berhasil ditambahkan",
                "index.php"
            );

        } else {

            $error[] = "Data gagal ditambahkan.";

        }

    }

}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";

?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-tag"></i> Tambah Kategori</h2>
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
                        placeholder="Contoh: Elektronik"
                        value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn-save">
                        <i class="bi bi-save"></i> Simpan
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
