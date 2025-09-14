<?php
session_start();
include "autentikasi_akun_user.php";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Musik</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <style>
        .title {
            color: gray;
        }

        .title:hover {
            color: white;
            background-color: aqua;
            border-radius: 20px;
            font-weight: bold;
            width: fit-content;
        }

        .table {
            font-size: 10px;
        }

        .btk {
            font-size: 10px;
        }

        @media (min-width: 992px) {
            .table {
                font-size: large;
            }

            .btk {
                font-size: medium;
            }
        }
    </style>

    <nav class="navbar navbar-expand-lg bg-dark " data-bs-theme="dark">
        <div class="container-fluid">
            <a class="foto " href="#">
                <img src="icon/cuttt.png" width="30px" height="30px" class="mx-2">
            </a>
            <a class="navbar-brand" href="#">Steganografi Audio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse me-auto" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link title" aria-current="page" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active title" aria-current="page" href="#">Musik Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link title" aria-current="page" href="daftar_sertifikasi.php">Daftar Sertifikasi</a>
                    </li>

                    <!--    Dropdown     -->
                    <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li> -->

                </ul>
                <form class="dropen" style="float: right;">
                    <div class="dropcol dropstart ">
                        <ul class="dropdown-menu text-small text-end">
                            <li><a class="dropdown-item" href="#">New project...</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
                        </ul>
                        <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </nav>
    <!-- ------------Form & Table------------- -->
    <div class="container">
        <form class="shadow-lg p-3 mb-5 bg-body-tertiary rounded" style="margin: 5%; ">
            <table class="table table-striped table-hover border" id="data_tabel">
                <thead class="border border-2">
                    <tr style="text-align: center;">
                        <th scope="col" class="border">Id</th>
                        <th scope="col" class="border">Judul</th>
                        <th scope="col" class="border">Album</th>
                        <th scope="col" class="border">Tanggal</th>
                        <th scope="col" class="border">kdm</th>
                        <th scope="col" class="border">Serial</th>
                        <th scope="col" class="border">Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $pass = $_SESSION['pass'];
                    include "algoritma/rc4_new.php";
                    $username = rc4Encrypt($_SESSION['username'], $pass);
                    $koneksi = new mysqli("localhost", "root", "", "stego_audios");
                    $sql = $koneksi->query("select * from audio where username = '$username' ");
                    while ($data = $sql->fetch_assoc()) {
                        $judul = $data['judul'];
                        $album = $data['album'];
                        $tgl_daftar = $data['tanggal_daftar'];
                        $serial = $data['serial_number'];
                        $juduls = rc4Decrypt($judul, $pass);
                        $albums = rc4Decrypt($album, $pass);
                        $kdm = $data['kdm'];
                        $id = $data['id'];

                    ?>

                        <tr style="text-align: center;">
                            <td><?php echo $id ?></td>
                            <td><?php echo $juduls ?></td>
                            <td><?php echo $albums ?></td>
                            <td><?php echo $tgl_daftar ?></td>
                            <td><?php echo $kdm ?></td>
                            <td><?php echo $serial ?></td>


                            <td>

                                <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="hapus.php?id=<?php echo $id ?>" class="btn btk btn-danger">Hapus</a>
                                <a href="cetak.php?id=<?php echo $kdm ?>" class="btn btk btn-outline-success">print </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>