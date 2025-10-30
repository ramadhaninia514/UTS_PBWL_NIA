<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UTS Laravel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }

    /* ubah tampilan tombol hamburger agar seperti ikon tiga garis */
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%280,0,0,0.7%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }

    /* geser tulisan "Halaman Home" sedikit ke bawah dan ke kanan */
    .page-title {
      margin-top: 25px;
      margin-left: 40px;
    }

    .navbar-brand {
      margin-left: 10px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar bg-light shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-start py-2">
      <div>
        <a class="navbar-brand fw-semibold" href="#">UTS Laravel</a>
        <h1 class="fw-bold fs-2 page-title">Halaman Home</h1>
      </div>

      <!-- Tombol sidebar di kanan -->
      <button class="navbar-toggler me-3 mt-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <!-- Sidebar kanan (offcanvas) -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
      <h5 id="offcanvasRightLabel">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="list-unstyled">
        <li><a href="#" class="text-decoration-none d-block mb-2">Home</a></li>
        <li><a href="#" class="text-decoration-none d-block mb-2">Profil</a></li>
        <li><a href="#" class="text-decoration-none d-block">Kontak</a></li>
      </ul>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
