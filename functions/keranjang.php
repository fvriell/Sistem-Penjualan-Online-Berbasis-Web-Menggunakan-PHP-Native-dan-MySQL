<?php

/*
====================================
AMBIL KERANJANG USER
====================================
*/
function getKeranjang($id_user)
{
    global $conn;

    $sql = "
        SELECT
            k.id_keranjang,
            k.jumlah,
            p.id_produk,
            p.nama_produk,
            p.harga,
            p.stok,
            p.gambar
        FROM keranjang k
        JOIN produk p
            ON k.id_produk = p.id_produk
        WHERE k.id_user = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}


/*
====================================
TAMBAH KE KERANJANG
====================================
*/
function tambahKeranjang($id_user, $id_produk)
{
    global $conn;

    // cek produk
    $cekProduk = mysqli_prepare(
        $conn,
        "SELECT stok FROM produk WHERE id_produk=?"
    );

    mysqli_stmt_bind_param($cekProduk, "i", $id_produk);
    mysqli_stmt_execute($cekProduk);

    $result = mysqli_stmt_get_result($cekProduk);

    if(mysqli_num_rows($result) == 0){
        return false;
    }

    $produk = mysqli_fetch_assoc($result);



    // cek keranjang
    $cek = "
        SELECT *
        FROM keranjang
        WHERE id_user=?
        AND id_produk=?
    ";

    $stmt = mysqli_prepare($conn, $cek);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_produk);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);



    if(mysqli_num_rows($result) > 0){

        // update jumlah
        $sql = "
            UPDATE keranjang
            SET jumlah = jumlah + 1
            WHERE id_user=?
            AND id_produk=?
        ";

    } else {

        // insert baru
        $sql = "
            INSERT INTO keranjang
            (id_user, id_produk, jumlah)
            VALUES (?, ?, 1)
        ";

    }

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_produk);

    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}


/*
====================================
UPDATE JUMLAH KERANJANG
====================================
*/
function updateKeranjang($id_keranjang, $jumlah)
{
    global $conn;

    if($jumlah <= 0){
        return hapusKeranjang($id_keranjang);
    }

    $sql = "
        UPDATE keranjang
        SET jumlah=?
        WHERE id_keranjang=?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id_keranjang);
    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}


/*
====================================
HAPUS KERANJANG
====================================
*/
function hapusKeranjang($id)
{
    global $conn;

    $sql = "
        DELETE FROM keranjang
        WHERE id_keranjang=?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}

?>