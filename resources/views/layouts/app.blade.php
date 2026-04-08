<!DOCTYPE html>
<html>
<head>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <title>Sistem Informasi Farmasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            font-family:'Poppins';
        }
        
        .content {
           flex: 1;
        }

        .sidebar a.active {
         background-color: #eb84a3;
        font-weight: 600;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background-color: #FEE0E9;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: black;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #eb84a3;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        footer {
            margin-left: 250px; 
            color: black;
            text-align: center;
            padding: 15px 10px;
            font-size: 14px;
        }
        
        footer p {
            margin: 0;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
   <div class="text-center mb-4">
         <img src="{{ asset('img/logo-tf.png') }}" width="80" class="mb-2">
         <h4 class="text-black">Teknologi Farmasi</h4>
    </div>

    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Dashboard</a>
    <a href="/products" class="{{ request()->is('products*') ? 'active' : '' }}">Produk</a>
    <a href="/jenis-obat" class="{{ request()->is('jenis-obat*') ? 'active' : '' }}">Jenis Obat</a>
    <a href="/obat" class="{{ request()->is('obat*') ? 'active' : '' }}">Data Obat</a>

    {{-- Menu hanya untuk ADMIN --}}
    @if(Auth::user()->role == 'admin')

        <a href="/transaksi" class="{{ request()->is('transaksi*') ? 'active' : '' }}">Transaksi</a>

        <a class="d-flex justify-content-between align-items-center {{ request()->is('laporan*') ? '' : 'collapsed' }}"
   data-bs-toggle="collapse"
   href="#menuLaporan"
   role="button">
    Laporan
    <span>▼</span>
</a>

        <div class="collapse" id="menuLaporan">
           <a href="/laporan/harian" class="ps-4 {{ request()->is('laporan/harian') ? 'active' : '' }}">Laporan Harian</a>

<a href="/laporan/bulanan" class="ps-4 {{ request()->is('laporan/bulanan') ? 'active' : '' }}">Laporan Bulanan</a>

<a href="/laporan/produk" class="ps-4 {{ request()->is('laporan/produk') ? 'active' : '' }}">Laporan Produk</a>
        </div>

    @endif

    <a href="/edukasi" class="{{ request()->is('edukasi*') ? 'active' : '' }}">Edukasi Farmasi</a>
    <a href="/sejarah" class="{{ request()->is('sejarah*') ? 'active' : '' }}">Sejarah</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100 mt-3">
            Logout
        </button>
    </form> 
</div>

<!-- Content -->
<div class="content">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')

</div>
 
<footer>
    <p><strong>Sistem Informasi Farmasi</strong></p>
    <p>© {{ date('Y') }} SMK Negeri 1 Purwokerto</p>
</footer>


</body>
</html>