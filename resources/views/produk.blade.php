<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk | AleyyaShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #fdfcfb;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background-color: #c8a2c8;
    }
    .navbar-brand {
      font-weight: bold;
      color: white !important;
    }
    .card {
      border: none;
      background-color: #fff9f6;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .btn-lilac {
      background-color: #c8a2c8;
      color: white;
      border: none;
    }
    .btn-lilac:hover {
      background-color: #b286b2;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">AleyyaShop</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center mb-4 fw-bold" style="color:#8a5fa1;">Koleksi Produk AleyyaShop</h2>

  <div class="row justify-content-center">
    <!-- Produk 1 -->
    <div class="col-md-3">
      <div class="card mb-4 shadow-sm">
        <img src="{{ asset('images/tas.jpg') }}" class="card-img-top rounded-top" alt="Tas Kulit Elegan" style="height:200px; object-fit:cover;">
        <div class="card-body text-center">
          <h5 class="card-title">Tas Kulit Elegan</h5>
          <p class="card-text text-muted">Rp 350.000</p>
          <a href="{{ url('detail?id=1') }}" class="btn btn-lilac">Lihat Detail</a>
        </div>
      </div>
    </div>

    <!-- Produk 2 -->
    <div class="col-md-3">
      <div class="card mb-4 shadow-sm">
        <img src="{{ asset('images/sepatu.jpg') }}" class="card-img-top rounded-top" alt="Sepatu Casual Lilac" style="height:200px; object-fit:cover;">
        <div class="card-body text-center">
          <h5 class="card-title">Sepatu Casual Lilac</h5>
          <p class="card-text text-muted">Rp 280.000</p>
          <a href="{{ url('detail?id=2') }}" class="btn btn-lilac">Lihat Detail</a>
        </div>
      </div>
    </div>

    <!-- Produk 3 -->
    <div class="col-md-3">
      <div class="card mb-4 shadow-sm">
        <img src="{{ asset('images/dress.jpg') }}" class="card-img-top rounded-top" alt="Dress Krem Mewah" style="height:200px; object-fit:cover;">
        <div class="card-body text-center">
          <h5 class="card-title">Dress Krem Mewah</h5>
          <p class="card-text text-muted">Rp 420.000</p>
          <a href="{{ url('detail?id=3') }}" class="btn btn-lilac">Lihat Detail</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
