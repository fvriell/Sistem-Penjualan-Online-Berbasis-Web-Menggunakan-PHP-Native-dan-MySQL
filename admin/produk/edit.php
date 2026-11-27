<?php

require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/validasi.php";
require_once "../../functions/upload.php";
require_once "../../functions/produk.php";
require_once "../../functions/kategori.php";

cekAdmin();

// BUG FIX: validasi ID sebelum digunakan
if (!isset($_GET['id'])) {
    redirect("index.php");
}

$id = (int)$_GET['id'];

$data = mysqli_fetch_assoc(getProdukById($id));

if (!$data) {
    alertRedirect("Produk tidak ditemukan", "index.php");
}

$kategori = getKategori();
$error = [];

if (isset($_POST['update'])) {

    $nama      = bersihkan($_POST['nama_produk'] ?? '');
    $kategoriId = $_POST['id_kategori'] ?? '';
    $harga     = $_POST['harga'] ?? '';
    $stok      = $_POST['stok'] ?? '';
    $deskripsi = bersihkan($_POST['deskripsi'] ?? '');

    if ($pesan = validasiKosong($nama, "Nama Produk"))
        $error[] = $pesan;

    if ($pesan = validasiPanjang($nama, "Nama Produk", 3, 100))
        $error[] = $pesan;

    if ($pesan = validasiHarga($harga))
        $error[] = $pesan;

    if ($pesan = validasiStok($stok))
        $error[] = $pesan;

    if (empty($kategoriId)) {
        $error[] = "Kategori harus dipilih.";
    }

    if (empty($error)) {
        $hasil = updateProduk($id, $_POST);

        if ($hasil >= 0) {
            alertRedirect("Produk berhasil diperbarui", "index.php");
        } else {
            $error[] = "Produk gagal diperbarui.";
        }
    }
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-box-seam"></i> Edit Produk</h2>
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <h2><i class="bi bi-pencil-square"></i> Detail Produk</h2>
        </div>
        <div class="form-card-body">

            <?php if (!empty($error)): ?>
            <div class="alert-custom-danger">
                <?php foreach ($error as $e): ?>
                    <?= htmlspecialchars($e); ?><br>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk"
                           value="<?= htmlspecialchars($data['nama_produk']); ?>">
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori">
                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= $k['id_kategori']; ?>"
                            <?= ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" min="1"
                           value="<?= $data['harga']; ?>">
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" min="0"
                           value="<?= $data['stok']; ?>">
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="4"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Gambar Saat Ini</label>
                    <?php if ($data['gambar']): ?>
                        <div style="margin-top:6px;">
                            <img src="../../uploads/produk/<?= htmlspecialchars($data['gambar']); ?>"
                                 class="prod-img" style="width:90px;height:90px;">
                        </div>
                    <?php else: ?>
                        <small>Belum ada gambar.</small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" accept="image/jpeg,image/png">
                    <small>Format: JPG/PNG, Maks 2MB</small>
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
