<?php

function bersihkan($data)
{
    return trim($data);
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

function alert($pesan)
{
    $pesan = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');
    echo "<script>alert('$pesan');</script>";
}

function alertRedirect($pesan, $url)
{
    // Pakai output buffering agar tidak ada "headers already sent"
    if (ob_get_level() === 0) ob_start();

    $pesan = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');
    $url   = htmlspecialchars($url,   ENT_QUOTES, 'UTF-8');

    // Simpan ke session supaya bisa ditampilkan setelah redirect
    $_SESSION['_flash'] = $pesan;

    header("Location: $url");
    exit;
}
?>
