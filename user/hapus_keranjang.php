<?php
require "../config/session.php";
require "../config/koneksi.php";
require "../functions/auth.php";
require "../functions/keranjang.php";
require "../functions/helper.php";

cekUser();

if (!isset($_GET['id'])) {
    redirect("keranjang.php");
}

$id = (int)$_GET['id'];

hapusKeranjang($id);

redirect("keranjang.php");
?>
