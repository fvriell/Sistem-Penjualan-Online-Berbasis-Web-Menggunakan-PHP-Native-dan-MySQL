<?php

// =========================
// TAMPIL SEMUA PRODUK
// =========================
function getProduk()
{
    global $conn;

    $sql = "SELECT
                p.id_produk,
                p.nama_produk,
                p.deskripsi,
                p.harga,
                p.stok,
                p.gambar,
                k.nama_kategori
            FROM produk p
            INNER JOIN kategori k
            ON p.id_kategori = k.id_kategori
            ORDER BY p.id_produk DESC";

    return mysqli_query($conn, $sql);
}

// =========================
// TAMPIL BERDASARKAN ID
// =========================
function getProdukById($id)
{
    global $conn;

    $sql = "SELECT * FROM produk
            WHERE id_produk=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}


// =========================
// TAMBAH PRODUK
// =========================
function tambahProduk($data)
{
    global $conn;

    $nama      = bersihkan($data['nama_produk']);
    $kategori  = (int)$data['id_kategori'];
    $deskripsi = bersihkan($data['deskripsi']);
    $harga     = (float)$data['harga'];
    $stok      = (int)$data['stok'];

    $gambar = uploadProduk();
    if ($gambar === false) {
        return false;
    }

    $sql = "
        INSERT INTO produk
        (
            id_kategori,
            nama_produk,
            deskripsi,
            harga,
            stok,
            gambar
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?
        )
    ";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "issdis",
        $kategori,
        $nama,
        $deskripsi,
        $harga,
        $stok,
        $gambar
    );

    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}

// =========================
// UPDATE PRODUK
// =========================
function updateProduk($id,$data)
{
    global $conn;

    $nama = bersihkan($data['nama_produk']);
    $kategori = (int)$data['id_kategori'];
    $deskripsi = bersihkan($data['deskripsi']);
    $harga = (float)$data['harga'];
    $stok = (int)$data['stok'];


    $gambarBaru = uploadProduk();



    /*
    ==========================
    TANPA GAMBAR BARU
    ==========================
    */

    if($gambarBaru == false){


        $sql = "

        UPDATE produk

        SET

        id_kategori=?,

        nama_produk=?,

        deskripsi=? ,

        harga=? ,

        stok=?

        WHERE id_produk=?

        ";


        $stmt = mysqli_prepare(

            $conn,

            $sql

        );


        if(!$stmt){

            return false;

        }


        mysqli_stmt_bind_param(

            $stmt,

            "issdii",

            $kategori,

            $nama,

            $deskripsi,

            $harga,

            $stok,

            $id

        );



    }


    /*
    ==========================
    ADA GAMBAR BARU
    ==========================
    */

    else{


        $lama = mysqli_fetch_assoc(

            getProdukById(

                $id

            )

        );



        if(

            !empty(

                $lama['gambar']

            )

        ){

            $file =

            __DIR__

            .
            "/../uploads/produk/"

            .

            $lama['gambar'];
            if(
                file_exists(
                    $file
                )
            ){
                unlink(
                    $file
                );
            }
        }
        $sql = "
        UPDATE produk
        SET
        id_kategori=?,
        nama_produk=?,
        deskripsi=?,
        harga=?,
        stok=?,
        gambar=?
        WHERE id_produk=?
        ";
        $stmt = mysqli_prepare(
            $conn,
            $sql
        );
        if(!$stmt){
            return false;
        }
        mysqli_stmt_bind_param(
            $stmt,
            "issdisi",
            $kategori,
            $nama,
            $deskripsi,
            $harga,
            $stok,
            $gambarBaru,
            $id
        );
    }
    mysqli_stmt_execute(
        $stmt
    );
    return mysqli_affected_rows(
        $conn
    );
}

// =========================
// HAPUS PRODUK
// =========================
function deleteProduk($id)
{
    global $conn;

    $produk = mysqli_fetch_assoc(getProdukById($id));
    if (!$produk) {
        return false;
    }

    $sql = "
        DELETE FROM produk
        WHERE id_produk = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_affected_rows($conn) > 0) {
        if (!empty($produk['gambar'])) {
            $file = __DIR__ . "/../uploads/produk/" . $produk['gambar'];
            if (file_exists($file)) {
                unlink($file);
            }
        }
        return 1;
    }

    return 0;
}

// =========================
// PENCARIAN
// =========================
function cariProduk($keyword)
{
    global $conn;

    $keyword = "%".$keyword."%";

    $sql = "SELECT
                p.*,
                k.nama_kategori
            FROM produk p
            JOIN kategori k
            ON p.id_kategori=k.id_kategori
            WHERE p.nama_produk LIKE ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $keyword);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}

?>