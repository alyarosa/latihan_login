<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | AleyyaShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f3e8f9, #fff9f6);
      font-family: 'Poppins', sans-serif;
    }
    .card {
      border: none;
      border-radius: 15px;
      background-color: white;
    }
    .card-header {
      background-color: #c8a2c8;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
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
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-lg">
        <div class="card-header text-white text-center">
          <h4>Login ke AleyyaShop</h4>
        </div>
        <div class="card-body">
          @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
          @endif
          <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label>Username</label>
              <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-lilac">Login</button>
            </div>
          </form>
        </div>
        <div class="card-footer text-center bg-light">
          <small>Gunakan username: <b>admin</b> dan password: <b>12345</b></small>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
