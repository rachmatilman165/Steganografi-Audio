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
  </style>

  <nav class="navbar navbar-expand-lg bg-dark " data-bs-theme="dark">
    <div class="container-fluid border border-primary">
      <a class="foto " href="#">
        <img src="icon/cuttt.png" width="30px" height="30px" class="mx-2">
      </a>
      <a class="navbar-brand" href="#">Steganografi Audiosss</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse border border-primary me-auto" id="navbarSupportedContent">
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
          <button class="btn btn-outline-warning rounded-pill" type="submit">Sign Up</button>
          <button class="btn btn-success mx-2" type="submit">Login</button>
        </form>

      </div>
    </div>
  </nav>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>