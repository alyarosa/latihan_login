<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Produk | AleyyaShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #faf7f5;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background-color: #c8a2c8;
    }
    .navbar-brand {
      font-weight: bold;
      color: white !important;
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

@php
  // Simulasi data produk
  $produk = [
    1 => [
      'nama' => 'Tas Kulit Elegan',
      'harga' => 'Rp 350.000',
      'foto' => 'images/tas.jpg',
      'deskripsi' => 'Tas kulit warna lilac dengan bahan premium dan finishing halus. Cocok untuk acara formal maupun santai.',
      'spesifikasi' => [
        'Bahan' => 'Kulit sintetis premium',
        'Warna' => 'Lilac lembut',
        'Ukuran' => '25cm x 15cm x 10cm',
        'Berat' => '500 gram',
      ]
    ],
    2 => [
      'nama' => 'Sepatu Casual Lilac',
      'harga' => 'Rp 280.000',
      'foto' => 'images/sepatu.jpg',
      'deskripsi' => 'Sepatu casual yang ringan dan stylish dengan warna lilac pastel. Cocok untuk dipadukan dengan outfit harian.',
      'spesifikasi' => [
        'Bahan' => 'Kanvas lembut',
        'Sol' => 'Karet anti slip',
        'Warna' => 'Lilac pastel',
        'Ukuran' => '36 - 41',
      ]
    ],
    3 => [
      'nama' => 'Dress Krem Mewah',
      'harga' => 'Rp 420.000',
      'foto' => 'images/dress.jpg',
      'deskripsi' => 'Dress mewah dengan bahan satin lembut dan desain elegan, cocok untuk acara pesta dan formal.',
      'spesifikasi' => [
        'Bahan' => 'Satin silk premium',
        'Warna' => 'Krem muda',
        'Panjang' => '110 cm',
        'Ukuran' => 'S - XL',
      ]
    ]
  ];

  // ambil id produk dari URL
  $id = request()->get('id');
  $detail = $produk[$id] ?? null;
@endphp

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ url('produk') }}">AleyyaShop</a>
  </div>
</nav>

<div class="container mt-5">
  @if($detail)
  <div class="row">
    <div class="col-md-5">
      <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-7">
      <h2 class="fw-bold" style="color:#8a5fa1;">{{ $detail['nama'] }}</h2>
      <h4 class="text-success">{{ $detail['harga'] }}</h4>
      <p class="mt-3">{{ $detail['deskripsi'] }}</p>
      <h5 class="mt-4">Spesifikasi Produk:</h5>
      <ul>
        @foreach($detail['spesifikasi'] as $key => $val)
          <li><b>{{ $key }}:</b> {{ $val }}</li>
        @endforeach
      </ul>
      <div class="mt-4">
        <button class="btn btn-lilac me-2">Konfirmasi Pembelian</button>
        <a href="{{ url('produk') }}" class="btn btn-outline-secondary">Kembali ke Produk</a>
      </div>
    </div>
  </div>
  @else
  <div class="alert alert-danger text-center">
    Produk tidak ditemukan.
  </div>
  @endif
</div>

</body>
</html>
