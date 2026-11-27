<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../config/session.php";
require_once "../config/koneksi.php";
require_once "../functions/helper.php";
require_once "../functions/auth.php";
require_once "../functions/keranjang.php";

cekUser();

$id_user   = (int)$_SESSION['id_user'];
$id_produk = isset($_POST['id_produk']) ? (int)$_POST['id_produk'] : (isset($_GET['id_produk']) ? (int)$_GET['id_produk'] : 0);
$jumlah    = isset($_POST['jumlah'])    ? max(1, (int)$_POST['jumlah']) : 1;

if (!$id_produk) {
    header("Location: produk.php");
    exit;
}

// Cek stok
$cekProduk = mysqli_prepare($conn, "SELECT nama_produk, stok FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($cekProduk, "i", $id_produk);
mysqli_stmt_execute($cekProduk);
$resProduk = mysqli_stmt_get_result($cekProduk);
$produk    = mysqli_fetch_assoc($resProduk);

if (!$produk) {
    $_SESSION['_flash'] = "Produk tidak ditemukan.";
    header("Location: produk.php");
    exit;
}

if ($produk['stok'] <= 0) {
    $_SESSION['_flash'] = "Stok produk sudah habis.";
    header("Location: produk.php");
    exit;
}

$jumlah = min($jumlah, $produk['stok']);

// Loop tambah keranjang sebanyak jumlah
$hasil = false;
for ($i = 0; $i < $jumlah; $i++) {
    $hasil = tambahKeranjang($id_user, $id_produk);
    if (!$hasil) break;
}

if ($hasil) {
    $_SESSION['_flash'] = htmlspecialchars($produk['nama_produk']) . " (x{$jumlah}) berhasil ditambahkan ke keranjang!";
    header("Location: keranjang.php");
} else {
    $_SESSION['_flash'] = "Gagal menambahkan produk ke keranjang.";
    header("Location: produk.php");
}
exit;
