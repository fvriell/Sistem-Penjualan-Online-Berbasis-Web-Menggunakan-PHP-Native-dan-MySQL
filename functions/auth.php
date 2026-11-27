<?php

require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/helper.php";

/*
====================================
LOGIN
====================================
*/
function login($email, $password)
{
    global $conn;

    $sql = "SELECT * FROM users WHERE email=?";

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) === 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            session_regenerate_id(true);

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            return true;
        }
    }

    return false;
}


/*
====================================
REGISTER USER
====================================
*/
function registerUser($data)
{
    global $conn;

    $nama = bersihkan($data['nama']);
    $email = bersihkan($data['email']);

    $password = password_hash(
        $data['password'],
        PASSWORD_DEFAULT
    );

    // cek email
    $cek = mysqli_prepare(
        $conn,
        "SELECT id_user FROM users WHERE email=?"
    );

    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if(mysqli_stmt_num_rows($cek) > 0){
        return -1;
    }

    $sql = "INSERT INTO users
            (nama,email,password,role)
            VALUES (?,?,?,'user')";

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $nama,
        $email,
        $password
    );

    mysqli_stmt_execute($stmt);

    return mysqli_affected_rows($conn);
}


/*
====================================
CEK LOGIN
====================================
*/
function cekLogin()
{
    if(empty($_SESSION['login'])){
        redirect("/login.php");
    }
}


/*
====================================
CEK ADMIN
====================================
*/
function cekAdmin()
{
    cekLogin();

    if(($_SESSION['role'] ?? '') !== "admin"){
        redirect("/user/dashboard.php");
    }
}


/*
====================================
CEK USER
====================================
*/
function cekUser()
{
    cekLogin();

    if(($_SESSION['role'] ?? '') !== "user"){
        redirect("/admin/dashboard.php");
    }
}

?>