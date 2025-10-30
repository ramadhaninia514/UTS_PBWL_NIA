<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UTS Laravel - Form Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }

    /* ubah tampilan tombol hamburger agar seperti ikon tiga garis */
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%280,0,0,0.7%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }

    .page-title {
      margin-top: 25px;
      margin-left: 40px;
    }

    .navbar-brand {
      margin-left: 10px;
    }

    form {
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar bg-light shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-start py-2">
      <div>
        <a class="navbar-brand fw-semibold" href="#">UTS Laravel</a>
        <h1 class="fw-bold fs-2 page-title">Form Tambah Produk</h1>
      </div>

      <!-- Tombol Sidebar -->
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
        aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title fw-bold" id="offcanvasNavbarLabel">UTS Laravel</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
        <li class="nav-item">
          <a class="nav-link" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/produk">Produk</a>
        </li>
      </ul>
      <form class="d-flex mt-3" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>

  <!-- Form Tambah Produk -->
  <div class="container mt-4">
    <form>
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Kode Produk</label>
          <input type="text" class="form-control" placeholder="Input Kode Produk">
        </div>
        <div class="col-md-4">
          <label class="form-label">Nama Produk</label>
          <input type="text" class="form-control" placeholder="Input Nama Produk">
        </div>
        <div class="col-md-4">
          <label class="form-label">Jenis Produk</label>
          <select name="jenis_produk" class="form-select" required>
            <option value="">Pilih Produk</option>
            @for ($i = 0; $i < count($jenisProduk); $i++)
              <option value="{{ $jenisProduk[$i] }}">{{ $jenisProduk[$i] }}</option>
            @endfor
          </select>
        </div>
      </div>

      <!-- Modifikasi ringan di bagian ini -->
      <div class="row mb-3">
        <div class="col-md-8">
          <label class="form-label">Harga</label>
          <input type="number" class="form-control" placeholder="Input Harga">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button type="submit" class="btn btn-success w-100">Simpan</button>
        </div>
      </div>
      <!-- Akhir modifikasi -->
      
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
