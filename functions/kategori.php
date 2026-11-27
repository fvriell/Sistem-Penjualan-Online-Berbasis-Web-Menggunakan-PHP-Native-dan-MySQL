<?php

// =========================
// AMBIL SEMUA KATEGORI
// =========================
function getKategori()
{
    global $conn;

    $sql = "SELECT * FROM kategori ORDER BY nama_kategori ASC";

    return mysqli_query($conn, $sql);
}

// =========================
// AMBIL BERDASARKAN ID
// =========================
function getKategoriById($id)
{
    global $conn;

    $sql = "SELECT * FROM kategori WHERE id_kategori=?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}

// =========================
// TAMBAH KATEGORI
// =========================
function tambahKategori($nama)
{
    global $conn;

    $sql = "INSERT INTO kategori (nama_kategori) VALUES (?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}

// =========================
// UPDATE KATEGORI
// =========================
function updateKategori($id, $nama)
{
    global $conn;

    $sql = "UPDATE kategori SET nama_kategori=? WHERE id_kategori=?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "si", $nama, $id);
    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}

// =========================
// HAPUS KATEGORI
// =========================
function deleteKategori($id)
{
    global $conn;

    $sql = "DELETE FROM kategori WHERE id_kategori=?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}

// =========================
// CARI KATEGORI
// =========================
function cariKategori($keyword)
{
    global $conn;

    $keyword = "%" . $keyword . "%";

    $sql = "SELECT * FROM kategori WHERE nama_kategori LIKE ? ORDER BY nama_kategori ASC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $keyword);
    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}
?>
