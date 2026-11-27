<?php

require_once "../../config/session.php";
require_once "../../config/koneksi.php";

require_once "../../functions/auth.php";
require_once "../../functions/helper.php";
require_once "../../functions/kategori.php";

cekAdmin();



if(!isset($_GET['id'])){

    redirect("index.php");

}



$id = (int)$_GET['id'];



$result = getKategoriById($id);


$data = mysqli_fetch_assoc($result);



if(!$data){

    alertRedirect(

        "Kategori tidak ditemukan",

        "index.php"

    );

}



$hapus = deleteKategori($id);



if($hapus > 0){


    alertRedirect(

        "Kategori berhasil dihapus",

        "index.php"

    );



}else{


    alertRedirect(

        "Kategori gagal dihapus atau masih digunakan produk",

        "index.php"

    );


}

?>