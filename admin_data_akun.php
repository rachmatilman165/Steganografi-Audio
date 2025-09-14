<?php
session_start();
include "autentikasi_akun_admin.php";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Akun</title>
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
            font-size: small;
        }

        .btk {
            font-size: 5px;
        }

        .kc {
            font-size: xx-small;
            max-width: 2cm;
        }

        @media (min-width: 992px) {
            .table {
                font-size: large;
            }

            .btk {
                font-size: medium;
            }

            .kc {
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
                        <a class="nav-link title active" aria-current="page" href="#">Data Akun</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link title" aria-current="page" href="admin_data_music.php">Data Musik</a>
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
                            <img src="icon/admin2.png" alt="mdo" width="32" height="32" class="rounded-circle">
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
                        <th scope="col" class="border">Nama</th>
                        <th scope="col" class="border">Alamat</th>
                        <th scope="col" class="border">Tgl lahir</th>
                        <th scope="col" class="border">No Hp</th>
                        <th scope="col" class="border">Username</th>
                        <th scope="col" class="border">Password</th>
                        <th scope="col" class="border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $koneksi = new mysqli("localhost", "root", "", "stego_audios");
                    $sql = $koneksi->query("select * from akun");
                    while ($data = $sql->fetch_assoc()) {

                        $nohpe = md5($data['no_hp'], 1);
                        $pass = md5($data['pass'], 1);
                        $id = $data['id'];
                    ?>

                        <tr style="text-align: center; font-size: small;">
                            <td scope="col"><?php $id ?></td>
                            <td scope="col"><?php echo $data['nama'] ?></td>
                            <td scope="col"><?php echo $data['alamat'] ?></td>
                            <td scope="col"><?php echo $data['tgl_lahir'] ?></td>
                            <td scope="col" style="font-size: 8px;"><?php echo $nohpe ?></td>
                            <td scope="col"><?php echo $data['username'] ?></td>
                            <td scope="col" style="font-size: 8px;"><?php echo $pass ?></td>


                            <td>
                                <a href="#" class="btk btn btn-success">Ubah</a>
                                <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="admin_hapus.php?id=<?php echo $id ?>" class="btk btn btn-danger">Hapus</a>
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