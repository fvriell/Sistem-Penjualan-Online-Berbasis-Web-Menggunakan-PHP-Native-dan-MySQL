<?php

function validasiKosong($field, $namaField)
{
    if (empty(trim($field))) {
        return "$namaField tidak boleh kosong.";
    }
    return "";
}

function validasiPanjang($field, $namaField, $min, $max)
{
    $panjang = strlen(trim($field));

    if ($panjang < $min) {
        return "$namaField minimal $min karakter.";
    }

    if ($panjang > $max) {
        return "$namaField maksimal $max karakter.";
    }

    return "";
}

function validasiEmail($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Format email tidak valid.";
    }

    return "";
}

function validasiPassword($password)
{
    if(strlen($password) < 8){
        return "Password minimal 8 karakter.";
    }

    return "";
}

function validasiAngka($nilai, $namaField)
{
    if(!is_numeric($nilai)){
        return "$namaField harus berupa angka.";
    }

    return "";
}

function validasiStok($stok)
{
    if(!is_numeric($stok)){
        return "Stok harus berupa angka.";
    }

    if($stok < 0){
        return "Stok tidak boleh kurang dari nol.";
    }

    return "";
}

function validasiHarga($harga)
{
    if(!is_numeric($harga)){
        return "Harga harus berupa angka.";
    }

    if($harga <= 0){
        return "Harga harus lebih dari nol.";
    }

    return "";
}

function validasiTanggal($tanggal)
{
    if(strtotime($tanggal) == false){
        return "Tanggal tidak valid.";
    }

    return "";
}

function validasiJumlah($jumlah, $stok)
{
    if($jumlah > $stok){
        return "Jumlah pembelian melebihi stok.";
    }

    return "";
}

?>