<?php
session_start();
include "autentikasi_akun_user.php";

$koneksi = new mysqli("localhost", "root", "", "stego_audios");

if (isset($_POST['simpan'])) {
    include "algoritma/enkrip_music.php";
    $retrievedMessage = retrieveMessageFromAudio($audioPath);
    $hsl_ency = $retrievedMessage;
    $ency = $koneksi->query("select * from audio where kdm = '$hsl_ency' ");
    if ($ency->num_rows > 0) {
?>

        <script type="text/javascript">
            alert("Gagal : Data Audio Sudah Terdaftar");
            window.location.href = "daftar_sertifikasi.php";
        </script>

        <?php

    } else {

        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        // Output: 54esmdr0qf 
        $kdm = substr(str_shuffle($permitted_chars), 0, 5);
        $serial = substr(str_shuffle($permitted_chars), 0, 10);


        $pass = $_SESSION["pass"];
        include "algoritma/rc4_new.php";
        $ciper_audio = rc4Encrypt($kdm, $serial);

        $username1 = $_SESSION["username"];

        $judul1 = $_POST['judul'];
        $album1 = $_POST['album'];
        $pencipta1 = $_POST['pencipta'];
        $tahun1 = $_POST['tahun'];
        $lokasi1 = $_POST['lokasi'];
        $tgl_daftar1 = $_POST['tgl_daftar'];
        $jenis_audio1 = $_POST['jenis_audio'];


        $username = rc4Encrypt($username1, $pass);
        $judul = rc4Encrypt($judul1, $pass);
        $album = rc4Encrypt($album1, $pass);
        $pencipta = rc4Encrypt($pencipta1, $pass);
        $tahun = rc4Encrypt($tahun1, $pass);
        $lokasi = rc4Encrypt($lokasi1, $pass);
        $tgl_daftar = rc4Encrypt($tgl_daftar1, $pass);
        $jenis_audio = rc4Encrypt($jenis_audio1, $pass);



        $sql = $koneksi->query("insert into audio (username,judul,album,jenis_audio,ency,tanggal_daftar,kdm,serial_number) values('$username','$judul','$album','$jenis_audio','$ciper_audio','$tgl_daftar1','$kdm','$serial')");
        $sql = $koneksi->query("insert into detail_audio (serial_number,pencipta,tahun,lokasi) values('$serial','$pencipta','$tahun','$lokasi')");

        hideMessageInAudio($audioPath, $kdm);


        if ($sql) {
        ?>

            <script type="text/javascript">
                alert("Data Berhasil Disimpan");
                window.location.href = "berhasil_tambah_audio.php?kdm=<?php echo $kdm ?>&serial=<?php echo $serial ?>&ency=<?php echo $hsl_ency ?>";
            </script>

<?php
        }
    }
}
?>

<script src="js/bootstrap.bundle.min.js"></script>