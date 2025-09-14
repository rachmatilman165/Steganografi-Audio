<?php
session_start();
include "autentikasi_akun_user.php";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Sertifikasi</title>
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
                        <a class="nav-link title" aria-current="page" href="musik_saya.php">Musik Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active title" aria-current="page" href="#">Daftar Sertifikasi</a>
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

    <div class="container">
        <form class="shadow-lg p-3 mb-5 bg-body-tertiary rounded" style="margin: 5%;" name="form" method="post" action="proses_daftar_sertifikasi.php" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="judul" class="form-label ms-2">Judul</label>
                <input type="text" class="form-control" name="judul" id="judul">
            </div>
            <div class="mb-4">
                <label for="album" class="form-label ms-2">Album</label>
                <input type="text" class="form-control" name="album" id="album">
            </div>
            <div class="mb-4">
                <label for="pencipta" class="form-label ms-2">Pencipta</label>
                <input type="text" class="form-control" name="pencipta" id="pencipta">
            </div>
            <div class="mb-4">
                <label for="bhs" class="form-label ms-2">Jenis Audio</label>
                <select class="form-control" name="jenis_audio" id="bh">
                    <option value="Murottal">Murottal</option>
                    <option value="Musik">Musik</option>
                    <option value="Puisi">Puisi</option>
                    <option value="Nada Dering">Nada dering</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="tahun" class="form-label ms-2">Tahun</label>
                <input type="text" class="form-control" name="tahun" id="tahun">
            </div>
            <div class="mb-4">
                <label for="lokasi" class="form-label ms-2">Lokasi</label>
                <input type="text" class="form-control" name="lokasi" id="lokasi">
            </div>
            <div class="mb-4">
                <label for="tgl_daftar" class="form-label ms-2">Tanggal Daftar</label>
                <input type="date" class="form-control" name="tgl_daftar" id="tgl_daftar">
            </div>
            <div class="mb-3">
                <label for="audio" class="form-label ms-2">Audio</label>
                <input type="file" class="form-control" name="audios" id="audio" accept=".wav">
            </div>
            <input type="submit" name="simpan" id="simpan" class="btn btn-primary ms-2"></input>
        </form>
    </div>


    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>