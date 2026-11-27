<?php

require_once "../../config/session.php";
require_once "../../config/koneksi.php";
require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/produk.php";

cekAdmin();

if (!isset($_GET['id'])) {
    redirect("index.php");
}

$id = (int)$_GET['id'];

if (deleteProduk($id) > 0) {
    alertRedirect("Produk berhasil dihapus", "index.php");
} else {
    alertRedirect("Produk gagal dihapus", "index.php");
}
?>
