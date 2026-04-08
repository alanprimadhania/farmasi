@extends('layouts.app')

@section('content')

<style>
    .product-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .product-header {
        background: linear-gradient(135deg, #eb84a3, #ff5722);
        color: white;
        padding: 30px;
        text-align: center;
    }

    .product-header h3 {
        font-weight: bold;
    }

    .price-badge {
        background: white;
        color: #eb84a3;
        font-weight: bold;
        padding: 8px 15px;
        border-radius: 30px;
        display: inline-block;
        margin-top: 10px;
    }

    .section-title {
        margin-top: 20px;
        font-weight: bold;
        color: #eb84a3;
        border-left: 4px solid #eb84a3;
        padding-left: 10px;
    }

    ul li, ol li {
        margin-bottom: 5px;
    }
</style>

<div class="container">
    <h2 class="mb-4 fw-bold text-black">Produk Farmasi Sekolah</h2>

    <div class="card product-card">

        <!-- Header -->
        <div class="product-header">
            <img src="{{ asset('img/produk-jamu.jpg') }}" 
                 class="img-fluid mb-3" 
                 width="200"
                 border-radius="10%">
            <h3>Jamu Kunyit Asam</h3>
            <div class="price-badge">Rp 12.000 / Botol</div>
        </div>

        <!-- Body -->
        <div class="card-body p-4">

            <h5 class="section-title">Alat yang Digunakan</h5>
            <ul>
                <li>Pisau</li>
                <li>Talenan</li>
                <li>Parutan atau blender</li>
                <li>Panci</li>
                <li>Kompor</li>
                <li>Saringan</li>
                <li>Sendok</li>
                <li>Botol penyimpanan</li>
            </ul>

            <h5 class="section-title">Bahan-bahan</h5>
            <ul>
                <li>2–3 ruas kunyit</li>
                <li>1 sendok asam jawa</li>
                <li>500 ml air</li>
                <li>1–2 sendok makan gula merah atau gula pasir</li>
            </ul>

            <h5 class="section-title">Cara Membuat</h5>
            <ol>
                <li>Kupas dan cuci bersih kunyit.</li>
                <li>Parut atau blender kunyit dengan sedikit air.</li>
                <li>Rebus air hingga mendidih.</li>
                <li>Masukkan kunyit yang sudah diparut atau diblender.</li>
                <li>Tambahkan gula dan asam jawa.</li>
                <li>Rebus sekitar 10–15 menit.</li>
                <li>Angkat lalu saring.</li>
                <li>Dinginkan dan jamu siap diminum.</li>
            </ol>

            <h5 class="section-title">Manfaat</h5>
            <ul>
                <li>Menjaga daya tahan tubuh</li>
                <li>Membantu meredakan sakit perut</li>
                <li>Mengurangi peradangan dalam tubuh</li>
                <li>Membantu melancarkan pencernaan</li>
                <li>Menghangatkan badan</li>
                <li>Membantu meredakan nyeri haid</li>
                <li>Baik untuk kesehatan kulit</li>
            </ul>

            <div class="text-center mt-4">
                  <a href="https://wa.me/6285258462963?text=Saya%20ingin%20membeli%20Jamu%20Kunyit%20Asam" 
                     target="_blank" 
                     class="btn btn-warning px-4">
                     🛒 Beli Sekarang
                  </a>
            </div>

        </div>
    </div>
</div>

@endsection