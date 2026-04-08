@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4 fw-bold text-black">Edukasi Farmasi</h3>
    

    <style>
        .logo-obat{
            width:70px;
            height:70px;
            object-fit:contain;
            border-radius: 50%;
        }
    </style>


    {{-- JENIS GOLONGAN OBAT --}}
  
    <div class="card mb-4 shadow-sm">
        <div class="card-header text-white fw-bold" style="background-color: #eb84a3;">
            Jenis-Jenis Golongan Obat
        </div>

        <div class="card-body">
            <div class="row g-3">

                {{-- OBAT BEBAS --}}
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light text-center">
                        <img src="{{ asset('img/obat-bebas.jpg') }}" class="logo-obat mb-2">
                        <h5 class="text-success">Obat Bebas</h5>
                        <p>Obat yang dapat dibeli tanpa resep dokter dan aman digunakan sesuai aturan.</p>
                        <small><strong>Logo:</strong> Lingkaran hijau</small>
                    </div>
                </div>

                {{-- OBAT BEBAS TERBATAS --}}
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light text-center">
                        <img src="{{ asset('img/obat-terbatas.jpg') }}" class="logo-obat mb-2">
                        <h5 class="text-primary">Obat Bebas Terbatas</h5>
                        <p>Obat yang dapat dibeli tanpa resep tetapi memiliki peringatan khusus pada kemasan.</p>
                        <small><strong>Logo:</strong> Lingkaran biru</small>
                    </div>
                </div>

                {{-- OBAT KERAS --}}
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light text-center">
                        <img src="{{ asset('img/obat-keras.jpg') }}" class="logo-obat mb-2">
                        <h5 class="text-danger">Obat Keras</h5>
                        <p>Hanya boleh digunakan dengan resep dokter karena dapat menimbulkan efek berbahaya.</p>
                        <small><strong>Logo:</strong> Lingkaran merah dengan huruf K</small>
                    </div>
                </div>

                {{-- PSIKOTROPIKA --}}
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light text-center">
                        <img src="{{ asset('img/obat-keras.jpg') }}" class="logo-obat mb-2">
                        <h5>Psikotropika</h5>
                        <p>Memengaruhi susunan saraf pusat dan dapat menyebabkan ketergantungan.</p>
                        <small><strong>Logo:</strong> Lingkaran merah dengan huruf K</small>
                    </div>
                </div>

                {{-- NARKOTIKA --}}
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light text-center">
                        <img src="{{ asset('img/obat-narkotika.jpg') }}" class="logo-obat mb-2">
                        <h5>Narkotika</h5>
                        <p>Dapat menyebabkan ketergantungan kuat dan penggunaannya diawasi secara ketat.</p>
                        <small><strong>Logo:</strong> Palang merah dalam lingkaran</small>
                    </div>
                </div>

                {{-- OBAT TRADISIONAL --}}
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light text-center">
                        <img src="{{ asset('img/obat-tradisional.png') }}" class="logo-obat mb-2 ">
                        <h5>Obat Tradisional</h5>
                        <p>Berasal dari bahan alami dan digunakan secara turun-temurun.</p>
                        <small><strong>Logo:</strong> Gambar daun / jamu</small>
                    </div>
                </div>

            </div>
        </div>
    </div>

  
    {{--  TEKNOLOGI FARMASI --}}
  
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white fw-bold">
            Teknologi di Bidang Farmasi
        </div>

        <div class="card-body">

            <h5>1. Artificial Intelligence (AI)</h5>
            <p>Digunakan untuk membantu penemuan obat dan menganalisis data medis.</p>
            <ul>
                <li class="text-success">✔ Penelitian lebih cepat dan akurat</li>
                <li class="text-danger">✖ Biaya besar & ketergantungan teknologi</li>
            </ul>

            <h5>2. Machine Learning (ML)</h5>
            <p>Membantu sistem belajar dari data untuk prediksi terapi.</p>
            <ul>
                <li class="text-success">✔ Keputusan lebih tepat berbasis data</li>
                <li class="text-danger">✖ Risiko kesalahan jika data tidak akurat</li>
            </ul>

            <h5>3. Telepharmacy</h5>
            <p>Konsultasi obat jarak jauh melalui teknologi digital.</p>
            <ul>
                <li class="text-success">✔ Memperluas akses layanan</li>
                <li class="text-danger">✖ Kendala jaringan & kurang interaksi langsung</li>
            </ul>

            <h5>4. Dispensing Otomatis</h5>
            <p>Proses penyiapan dan pengeluaran obat secara otomatis.</p>
            <ul>
                <li class="text-success">✔ Mengurangi kesalahan & mempercepat pelayanan</li>
                <li class="text-danger">✖ Biaya instalasi dan perawatan tinggi</li>
            </ul>

        </div>
    </div>


    {{-- EDUKASI PENYALAHGUNAAN --}}

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">
            Informasi Edukasi Penggunaan Obat
        </div>

        <div class="card-body">

            <ol>
                <li><strong>Dexamethasone</strong> – Sering dianggap "obat dewa", padahal bisa menyebabkan diabetes & osteoporosis.</li>
                <li><strong>Tramadol</strong> – Disalahgunakan sebagai penenang dan bisa menyebabkan ketergantungan.</li>
                <li><strong>Trihexyphenidyl</strong> – Disalahgunakan untuk efek halusinasi.</li>
                <li><strong>Codeine</strong> – Berisiko adiksi jika digunakan berlebihan.</li>
                <li><strong>Amoxicillin</strong> – Tidak dihabiskan sehingga menyebabkan resistensi antibiotik.</li>
                <li><strong>Alprazolam</strong> – Dapat menyebabkan ketergantungan jika tidak diawasi dokter.</li>
            </ol>

        </div>
    </div>

</div>

@endsection