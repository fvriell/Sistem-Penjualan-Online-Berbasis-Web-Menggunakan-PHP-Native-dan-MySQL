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

$kategori = getKategori();
$error = [];

if (isset($_POST['simpan'])) {

    $nama      = bersihkan($_POST['nama_produk'] ?? '');
    $kategoriId = $_POST['id_kategori'] ?? '';
    $deskripsi = bersihkan($_POST['deskripsi'] ?? '');
    $harga     = $_POST['harga'] ?? '';
    $stok      = $_POST['stok'] ?? '';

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

        $hasil = tambahProduk($_POST);

        if ($hasil > 0) {
            alertRedirect("Produk berhasil ditambahkan", "index.php");
        } elseif ($hasil === false) {
            $error[] = "Produk gagal ditambahkan.";
        } else {
            $error[] = "Upload gambar gagal atau format tidak didukung.";
        }
    }
}

require "../layout/header.php";
require "../layout/sidebar.php";
require "../layout/navbar.php";
?>

<div class="content">

    <div class="page-header">
        <h2><i class="bi bi-box-seam"></i> Tambah Produk</h2>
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
                    <input type="text" name="nama_produk" placeholder="Contoh: Kaos Polos Hitam"
                           value="<?= isset($_POST['nama_produk']) ? htmlspecialchars($_POST['nama_produk']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori">
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= $k['id_kategori']; ?>"
                            <?= (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" min="1" placeholder="0"
                           value="<?= isset($_POST['harga']) ? $_POST['harga'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" placeholder="0"
                           value="<?= isset($_POST['stok']) ? $_POST['stok'] : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="4" placeholder="Deskripsikan produk ini..."><?= isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Gambar Produk</label>
                    <input type="file" name="gambar" accept="image/jpeg,image/png">
                    <small>Format: JPG/PNG, Maks 2MB</small>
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
