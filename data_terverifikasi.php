<?php
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <style>
        .title {
            color: gray;
            font-weight: bold;
            font-style: italic;
        }

        .title:hover {
            color: white;
            background-color: aqua;
            border-radius: 20px;
            font-weight: bold;
            width: fit-content;
        }

        .iklan {
            width: 100%;
            float: left;
            margin-top: 40px;
        }

        .cek {
            width: 100%;
            height: 11cm;
            float: right;
            margin-left: 30px;
            margin-top: 40px;
        }

        @media (min-width: 992px) {
            .iklan {
                width: 50%;
                float: left;
            }

            .cek {
                width: 40%;
                height: 12cm;
                float: right;
                margin-left: 30px;
            }
        }
    </style>

    <nav class="navbar navbar-expand-lg bg-dark " data-bs-theme="dark">
        <div class="container-fluid ">
            <a class="foto " href="#">
                <img src="icon/cuttt.png" width="30px" height="30px" class="mx-2">
            </a>
            <a class="navbar-brand" href="#">Steganografi Audio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse  me-auto" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link title" aria-current="page" href="#">Newsletter</a>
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
                    <a href="register.php"><button class="btn btn-outline-warning rounded-pill" type="button">Sign Up</button></a>
                    <button class=" btn btn-success mx-2" type="button">Login</button>
                </form>

            </div>
        </div>
    </nav>

    <div class="container p-4">
        <!--  Tempat cek serial number -->

        <div class="cek " style="text-align: center;">
            <form class="shadow-lg p-4 mb-0 bg-body-tertiary rounded" action="data_terverifikasi.php" style="height: 11cm;" method="post" enctype="multipart/form-data">
                <p style="font-size: 80px;">CEK</p>
                <div class="input-group mb-3 mt-3">
                    <input type="file" accept=".wav" name="audios" class="form-control" id="inputGroupFile02">
                    <label class="input-group-text" for="inputGroupFile02">Upload</label>
                </div>
                <div class="serial" style="margin-top: 10%; margin-bottom: 5%;">
                    <label for="serialnmb" style="font-weight: bold;" class="form-label">Serial Number</label>
                    <input type="text" class="form-control border-1" name="ser_num" id="serialnmb" style="border-color: aquamarine; text-align: center;">
                </div>
                <button type="submit" name="submit" class="btn btn-success">SUBMIT</button>
            </form>
        </div>

        <?php
        if (isset($_POST['submit'])) {
            $audioee = $_FILES['audios'];
            $ser_num = $_POST['ser_num'];
        }
        if (empty($ser_num) || empty($audioee)) {
        ?>

            <script type="text/javascript">
                alert("pastikan mengisi audio & serial number");
                window.location.href = "awal_masuk.php";
            </script>

        <?php
        }
        ?>


        <!-- iklan -->
        <?php
        include "algoritma/dekrip_musik.php";
        include "algoritma/rc4_new.php";
        $serials = $_POST['ser_num'];
        $kdm = $retrievedMessage;

        ?>
        <div class=" iklan ">
            <form class="shadow-lg p-5 bg-body-tertiary rounded" style="height: fit-content; text-align: center;">
                <?php
                $koneksi = new mysqli("localhost", "root", "", "stego_audios");
                $sql = $koneksi->query("select * from audio where kdm = '$kdm' AND serial_number = '$serials' ");
                if ($sql->num_rows > 0) {
                ?>
                    <img src="icon/verify.png" width="15%" class="mb-3 mt-4">
                    <h2 style="font-weight: bold; color: green;">Data Terverifikasi!</h2>
                    <table class="table" style=" text-align:left; margin-top: 5%;">
                        <?php
                        while ($data = $sql->fetch_assoc()) {
                            $judul = $data['judul'];
                            $album = $data['album'];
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
                        <?php } ?>
                    </table>
                    <button type="button" class="btn btn-primary mt-4 ">Back Home</button>
                <?php } else {
                ?>
                    <img src="icon/silang.png" width="20%" class="mb-3 mt-4">
                    <h2 style="font-weight: bold; color: red;">Data Tidak Ditemukan!</h2>
                    <a href="awal_masuk.php" type="button" class="btn btn-primary mt-4 ">Back Home!</a>
                <?php
                } ?>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>