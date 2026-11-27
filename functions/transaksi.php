<?php

require_once __DIR__ . "/keranjang.php";

/*
====================================
CHECKOUT TRANSAKSI
====================================
*/
function checkout($id_user)
{
    global $conn;

    mysqli_begin_transaction($conn);

    try {
        $keranjang = getKeranjang($id_user);

        if (!$keranjang) {
            throw new Exception("Keranjang tidak ditemukan");
        }

        $items = [];
        $total = 0;

        while ($row = mysqli_fetch_assoc($keranjang)) {
            if ($row['stok'] < $row['jumlah']) {
                throw new Exception("Stok produk {$row['nama_produk']} tidak cukup");
            }
            $subtotal = $row['harga'] * $row['jumlah'];
            $total   += $subtotal;
            $items[]  = $row;
        }

        if (count($items) == 0) {
            throw new Exception("Keranjang kosong");
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO transaksi (id_user, total) VALUES (?, ?)");
        if (!$stmt) throw new Exception("Gagal membuat transaksi");
        mysqli_stmt_bind_param($stmt, "id", $id_user, $total);
        mysqli_stmt_execute($stmt);
        $id_transaksi = mysqli_insert_id($conn);

        foreach ($items as $item) {
            $subtotal = $item['harga'] * $item['jumlah'];
            $stmt = mysqli_prepare($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) throw new Exception("Gagal detail transaksi");
            mysqli_stmt_bind_param($stmt, "iidid", $id_transaksi, $item['id_produk'], $item['harga'], $item['jumlah'], $subtotal);
            mysqli_stmt_execute($stmt);

            $stmt2 = mysqli_prepare($conn, "UPDATE produk SET stok = stok - ? WHERE id_produk = ?");
            if (!$stmt2) throw new Exception("Gagal update stok");
            mysqli_stmt_bind_param($stmt2, "ii", $item['jumlah'], $item['id_produk']);
            mysqli_stmt_execute($stmt2);
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM keranjang WHERE id_user=?");
        if (!$stmt) throw new Exception("Gagal hapus keranjang");
        mysqli_stmt_bind_param($stmt, "i", $id_user);
        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);
        return $id_transaksi;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        return $e->getMessage();
    }
}


/*
====================================
RIWAYAT TRANSAKSI USER
====================================
*/
function getTransaksiByUser($id_user)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE id_user=? ORDER BY tanggal DESC");
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}


/*
====================================
DETAIL TRANSAKSI
====================================
*/
function getDetailTransaksi($id_transaksi)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "
        SELECT d.*, p.nama_produk, p.gambar
        FROM detail_transaksi d
        JOIN produk p ON d.id_produk = p.id_produk
        WHERE d.id_transaksi = ?
    ");
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}


/*
====================================
[ADMIN] SEMUA TRANSAKSI
====================================
*/
function getAllTransaksi()
{
    global $conn;
    $sql = "
        SELECT t.*, u.nama, u.email
        FROM transaksi t
        JOIN users u ON t.id_user = u.id_user
        ORDER BY t.tanggal DESC
    ";
    return mysqli_query($conn, $sql);
}


/*
====================================
[ADMIN] TRANSAKSI BY ID
====================================
*/
function getTransaksiById($id)
{
    global $conn;
    $id  = (int) $id;
    $sql = "
        SELECT t.*, u.nama, u.email
        FROM transaksi t
        JOIN users u ON t.id_user = u.id_user
        WHERE t.id_transaksi = $id
    ";
    return mysqli_query($conn, $sql);
}


/*
====================================
[ADMIN] UPDATE STATUS TRANSAKSI
====================================
*/
function updateStatusTransaksi($id, $status)
{
    global $conn;
    $id = (int) $id;

    // Validasi: hanya nilai yang diizinkan
    $allowed = ['pending', 'diproses', 'selesai', 'dibatalkan'];
    if (!in_array($status, $allowed)) {
        return false;
    }

    $stmt = mysqli_prepare($conn, "UPDATE transaksi SET status = ? WHERE id_transaksi = ?");
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    return mysqli_stmt_execute($stmt);
}
