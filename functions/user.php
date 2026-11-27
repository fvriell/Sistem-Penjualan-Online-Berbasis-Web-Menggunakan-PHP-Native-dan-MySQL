<?php

// =========================
// AMBIL SEMUA USER
// =========================
function getAllUser()
{
    global $conn;

    $sql = "SELECT id_user, nama, email, role, created_at FROM users ORDER BY id_user DESC";

    return mysqli_query($conn, $sql);
}

// =========================
// AMBIL USER BERDASARKAN ID
// =========================
function getUserById($id)
{
    global $conn;

    $sql = "SELECT id_user, nama, email, role FROM users WHERE id_user=?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}
?>
