<?php
session_start();
include "koneksi.php";
include "../algoritma/enkrip.php";

if (isset($_POST['Login'])) {
    $Username = $_POST["username"];
    $Password = $_POST["pass"];
}

$query = mysqli_query($konek, "SELECT * FROM akun WHERE username='$Username' AND pass='$Password'");
$cek = mysqli_num_rows($query);
// Validasi Login
if ($cek > 0) {

    $queryuser = mysqli_query($konek, "SELECT * FROM akun WHERE username='$Username'");

    $user = mysqli_fetch_array($queryuser);

    if ($user) {

        $_SESSION["nama"]             = $user["nama"];
        $_SESSION["email"]            = $user["email"];
        $_SESSION["alamat"]           = $user["alamat"];
        $_SESSION["tgl_lahir"]        = $user["tgl_lahir"];
        $_SESSION["no_hp"]            = $user["no_hp"];
        $_SESSION["foto"]             = $user["foto"];
        $_SESSION["username"]         = $user["username"];
        $_SESSION["pass"]             = $user["pass"];
        $_SESSION["kode_akun"]        = $user["kode_akun"];
        $_SESSION["Login"]            = true;
        $_SESSION["user_enc"]         = enkrips($user["username"]);

        if ($_SESSION["kode_akun"] == 1) {
            header("Location: ../admin_data_akun.php");
            exit();
        } else if ($_SESSION["kode_akun"] == 2) {
            header("Location: ../home.php");
            exit();
        } else {
            header("Location :pagenotfound.php");
            exit();
        }
    } else {
        header("Location: ../login.php?pesan=salahpass");
        exit();
    }
} else {
    header("Location: ../login.php?pesan=gagal");
    exit();
}
