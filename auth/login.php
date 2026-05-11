
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Pharmative — Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">

  <!-- FONTS -->
  <link rel="stylesheet" href="../fonts/icomoon/style.css">
  <link rel="stylesheet" href="../fonts/flaticon/font/flaticon.css">

  <!-- CSS -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/magnific-popup.css">
  <link rel="stylesheet" href="../css/jquery-ui.css">
  <link rel="stylesheet" href="../css/owl.carousel.min.css">
  <link rel="stylesheet" href="../css/owl.theme.default.min.css">
  <link rel="stylesheet" href="../css/aos.css">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <div class="site-wrap">

    <!-- HEADER -->
    <div class="site-navbar py-2">
      <div class="container">
        <div class="d-flex align-items-center justify-content-between">
          <div class="logo">
            <div class="site-logo">
              <a href="#" class="js-logo-clone">
                <strong class="text-primary">Pharma</strong>tive
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- HERO -->
    <div class="site-blocks-cover overlay" style="background-image: url('../images/hero_bg.jpg');">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-6 text-center bg-white p-5 rounded">

            <h2 class="mb-4 text-primary">ĐĂNG NHẬP HỆ THỐNG</h2>

            
            <form action="check_login.php" method="post">

              <div class="form-group">
                <input type="text" name="username" class="form-control"
                       placeholder="Tên đăng nhập" required>
              </div>

              <div class="form-group">
                <input type="password" name="password" class="form-control"
                       placeholder="Mật khẩu" required>
              </div>

              <button type="submit" class="btn btn-primary btn-block">
                Đăng nhập
              </button>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- JS -->
  <script src="../js/jquery-3.3.1.min.js"></script>
  <script src="../js/jquery-ui.js"></script>
  <script src="../js/popper.min.js"></script>
  <script src="../js/bootstrap.min.js"></script>
  <script src="../js/owl.carousel.min.js"></script>
  <script src="../js/jquery.magnific-popup.min.js"></script>
  <script src="../js/aos.js"></script>
  <script src="../js/main.js"></script>

</body>
</html>
