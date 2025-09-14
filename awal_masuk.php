<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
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
            height: 15cm;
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
                height: 15cm;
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
            <div class="collapse navbar-collapse me-auto" id="navbarSupportedContent">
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
            <form class="shadow-lg p-4 mb-0 bg-body-tertiary rounded" action="data_terverifikasi.php" method="post" style="height: fit-content;" enctype="multipart/form-data">
                <img src="icon/cek_logo.png" style="width: 30%;"></img>
                <p style="font-size: 30px; font-weight: bold;">CEK</p>
                <div class="input-group mb-3 mt-3">
                    <input type="file" accept=".wav" name="audios" class="form-control" id="inputGroupFile02">
                    <label class="input-group-text" for="inputGroupFile02">Upload</label>
                </div>
                <div class="serial " style="margin-top: 8%; margin-bottom: 5%;">
                    <label for="serialnmb" style="font-weight: bold;" class="form-label validate-input">Serial Number</label>
                    <input type="text" name="ser_num" class="form-control border-1" id="serialnmb" style="border-color: aquamarine; text-align: center;">
                </div>
                <button type="submit" class="btn btn-success mb-2" name="submit">SUBMIT</button>
            </form>
        </div>

        <!-- iklan -->
        <div class=" iklan ">
            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src=" icon/cuttt.png" class="d-block" width="100%" height="550px" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="icon/V-9.jpg" width="100%" height="550px" class="d-block " alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="icon/cuttt.png" class="d-block " width="100%" height="550px" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>