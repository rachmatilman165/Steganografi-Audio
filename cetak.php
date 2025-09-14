<?php
session_start();
include "autentikasi_akun_user.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-image: url("icon/bg_print.jpg");
            padding: 10%;
        }
    </style>
</head>

<body>
    <div style="text-align: center;">
        <h2>SERTIFIKAT AUDIO</h2>
    </div>
    <br>
    <?php
    $kdm = $_GET['id'];
    include "algoritma/rc4_new.php";
    $koneksi = new mysqli("localhost", "root", "", "stego_audios");
    $sql = $koneksi->query("select * from audio where kdm = '$kdm' ");

    ?>
    <div style="text-align: center;">
        <img src="icon/verify.png" width="15%" class="mb-3 mt-4">
        <h1 style="font-weight: bold; color: green;">Data Terverifikasi!</h1>
    </div>
    <table class="table" style=" text-align:left; margin-top: 10%; font-size: 18pt;" width="100%">
        <?php
        $pass = $_SESSION['pass'];
        while ($data = $sql->fetch_assoc()) {
            $judul = rc4Decrypt($data['judul'], $pass);
            $album = rc4Decrypt($data['album'], $pass);
            $tgl_daftar = $data['tanggal_daftar'];
            $serial = $data['serial_number'];
            $id = $data['id'];
        ?>
            <tr>
                <th>id</th>
                <th>:</th>
                <th><?php echo $id ?></th>
            </tr>
            <tr>
                <th>Judul</th>
                <th>:</th>
                <th><?php echo $judul ?></th>
            </tr>
            <tr>
                <th>Album</th>
                <th>:</th>
                <th><?php echo $album ?></th>
            </tr>
            <tr>
                <th>tgl daftar</th>
                <th>:</th>
                <th><?php echo $tgl_daftar ?></th>
            </tr>
        <?php
        }
        $suql = $koneksi->query("select * from detail_audio where serial_number = '$serial' ");
        while ($data = $suql->fetch_assoc()) {
            $pencipta = rc4Decrypt($data['pencipta'], $pass);
            $tahun = rc4Decrypt($data['tahun'], $pass);
            $lokasi = rc4Decrypt($data['lokasi'], $pass);
        ?>
            <tr>
                <th>pencipta</th>
                <th>:</th>
                <th><?php echo $pencipta ?></th>
            </tr>
            <tr>
                <th>tahun</th>
                <th>:</th>
                <th><?php echo $tahun ?></th>
            </tr>
            <tr>
                <th>Lokasi</th>
                <th>:</th>
                <th><?php echo $lokasi ?></th>
            </tr>
        <?php
        }
        ?>

    </table>

    <div style="float: right; margin-top: 40px; font-size: 18pt;">
        <h3>Serial Number</h3>
        <h3 style="color: green;"><?php echo $serial ?></h3>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>