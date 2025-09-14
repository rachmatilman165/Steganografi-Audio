<?php

$konek = new mysqli("localhost", "root", "", "stego_audios");

$Id_User    = $_GET["id"];

if ($delete = mysqli_query($konek, "DELETE FROM audio WHERE id='$Id_User'")) {
    header("Location: musik_saya.php");
    exit();
}
die("Terapat Kesalahan :" . mysqli_error($konek));
