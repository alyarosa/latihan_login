<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda | AleyyaShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom right, #f8f4f0, #f4e6f9);
      font-family: 'Poppins', sans-serif;
      color: #4a4a4a;
    }
    .navbar {
      background-color: #c8a2c8;
    }
    .navbar-brand {
      font-weight: bold;
      color: white !important;
    }
    .btn-custom {
      border-color: white;
      color: white;
    }
    .btn-custom:hover {
      background-color: white;
      color: #c8a2c8;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('beranda') }}">AleyyaShop</a>
    <div class="d-flex">
      <a href="{{ route('login') }}" class="btn btn-custom">Login</a>
    </div>
  </div>
</nav>

<div class="container text-center mt-5">
  <h1 class="fw-bold" style="color:#8a5fa1;">Selamat Datang di AleyyaShop</h1>
  <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" width="180" alt="Shopping Icon">
</div>
</body>
</html>
