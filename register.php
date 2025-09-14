<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Colorlib Templates">
    <meta name="author" content="Colorlib">
    <meta name="keywords" content="Colorlib Templates">

    <!-- Title Page-->
    <title>Sign Up</title>

    <!-- Icons font CSS-->
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <!-- Font special for pages-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">

    <!-- Vendor CSS-->
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="vendor/css/main.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <style>
        .titles {
            color: gray;
            font-weight: bold;
            font-style: italic;
        }

        .titles:hover {
            color: white;
            background-color: aqua;
            border-radius: 20px;
            font-weight: bold;
            width: fit-content;
        }
    </style>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-dark " data-bs-theme="dark">
        <div class="container-fluid ">
            <a class="foto " href="#">
                <img src="icon/cuttt.png" width="30px" height="30px" class="mx-2">
            </a>
            <a class="navbar-brand" href="awal_masuk.php">Steganografi Audio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse  me-auto" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link titles" aria-current="page" href="#">Newsletter</a>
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
                    <a href="login.php"><button class="btn btn-success mx-2" type="button">Login</button></a>
                </form>

            </div>
        </div>
    </nav>

    <!-- Form Register -->

    <div class="page-wrapper bg-white p-b-100 font-robo">
        <div class="wrapper wrapper--w960">
            <div class="cardu card-2">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="titlee">Registrasi</h2>
                    <form method="POST" action="register.php">
                        <div class="input-group">
                            <input class="input--style-2" type="text" placeholder="Name" name="nama">
                        </div>
                        <div class="input-group">
                            <input class="input--style-2" type="email" placeholder="Email" name="email">
                        </div>
                        <div class="input-group">
                            <input class="input--style-2" type="text" placeholder="Alamat" name="alamat">
                        </div>
                        <div class="row row-space">
                            <div class="cols-2">
                                <div class="input-group">
                                    <input class="input--style-2 js-datepicker" type="text" placeholder="Tgl Lahir" name="tgl_lahir">
                                    <i class="zmdi zmdi-calendar-note input-icon js-btn-calendar"></i>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="cols-2">
                        <div class="input-group">
                            <div class="rs-select2 js-select-simple select--no-search">
                                <select name="class">
                                    <option disabled="disabled" selected="selected">Class</option>
                                    <option>Class 1</option>
                                    <option>Class 2</option>
                                    <option>Class 3</option>
                                </select>
                                <div class="select-dropdown"></div>
                            </div>
                        </div> -->
                        <div class="row row-space">
                            <div class="cols-2">
                                <div class="input-group">
                                    <input class="input--style-2" type="number" placeholder="No Hp" name="no_hp">
                                </div>
                            </div>
                        </div>

                        <div class="row row-space">
                            <div class="cols-2">
                                <div class="input-group">
                                    <input class="input--style-2" type="text" placeholder="Username" name="username">
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="cols-2">
                                <div class="input-group">
                                    <input class="input--style-2" type="password" placeholder="Password" name="pass">
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="cols-2">
                                <div class="input-group">
                                    <a class="input--style-2">Foto</a>
                                    <input class="input--style-2" type="file" placeholder="Foto" name="foto">
                                </div>
                            </div>
                        </div>
                        <div class="p-t-30">
                            <button class="btns btn--radius btn--green m-auto" type="submit" name="submit">Simpan</button>
                        </div>
                    </form>
                    <?php
                    $koneksi = new mysqli("localhost", "root", "", "stego_audios");
                    if (isset($_POST['submit'])) {
                        $nama = $_POST['nama'];
                        $email = $_POST['email'];
                        $alamat = $_POST['alamat'];
                        $tgl_lahir = $_POST['tgl_lahir'];
                        $no_hp = $_POST['no_hp'];
                        $foto = $_POST['foto'];
                        $username = $_POST['username'];
                        $pass = $_POST['pass'];
                        $kode_akun = "2";

                        $sql = $koneksi->query("insert into akun (nama,email,alamat,tgl_lahir,no_hp,foto,username,pass,kode_akun) values('$nama','$email','$alamat','$tgl_lahir','$no_hp','$foto','$username','$pass','$kode_akun')");
                        if ($sql) {
                    ?>
                            <script type="text/javascript">
                                alert("Data Berhasil Disimpan");
                                window.location.href = "awal_masuk.php";
                            </script>

                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Jquery JS-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <!-- Vendor JS-->
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>

    <!-- Main JS-->
    <script src="vendor/js/global.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>

</body><!-- This templates was made by Colorlib (https://colorlib.com) -->

</html>
<!-- end document-->