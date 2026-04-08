@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header">
            <h4 class="mb-0">Transaksi Penjualan Obat</h4>
        </div>

        <div class="card-body">

            <form id="formTransaksi" action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Pilih Obat</label>
                        <select id="obatSelect" class="form-select">
                        <option value="">-- Pilih Obat --</option>

                        @foreach($obat as $o)
                            <option 
                                value="{{ $o->id }}"
                                data-nama="{{ $o->nama_obat }}"
                                data-harga="{{ $o->harga_jual }}"
                                data-stok="{{ $o->stok }}"
                                data-expired="{{ $o->tanggal_kadaluarsa }}"
                            >
                                {{ $o->nama_obat }} 
                                (Stok : {{ $o->stok }}) 
                                (Exp: {{ $o->tanggal_kadaluarsa }})
                            </option>
                        @endforeach
                    </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" id="jumlahInput" class="form-control">
                    </div>

                    <div class="col-md-3 d-grid">
                        <label class="form-label invisible">Tambah</label>
                        <button type="button" id="btnTambah" class="btn btn-success">
                            Tambah Keranjang
                        </button>
                    </div>

                </div>

                <hr>

                <h5>Keranjang Obat</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">
                            <tr>
                                <th>Obat</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th width="80">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="keranjang"></tbody>

                    </table>
                </div>

                <div class="row mt-3">

                    <div class="col-md-6">
                        <h4>
                            Total : 
                            <span class="text-primary" id="grandTotal">
                                Rp 0
                            </span>
                        </h4>
                    </div>

                <div class="col-md-3">
                    <label class="form-label">Uang Bayar</label>
                    <input type="text" name="bayar" id="bayarInput" class="form-control" placeholder="Rp 0">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kembalian</label>
                    <input type="text" id="kembalianText" class="form-control" readonly>
                </div>

                </div>

                <input type="hidden" name="data_transaksi" id="dataTransaksi">

                <div class="mt-4">
                    <button class="btn btn-primary">
                        Proses Transaksi
                    </button>

                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>


<script>

let keranjang = [];
let grandTotal = 0;

const kembalianText = document.getElementById("kembalianText");
const formTransaksi = document.getElementById("formTransaksi");
const bayarInput = document.getElementById("bayarInput");
const obatSelect = document.getElementById('obatSelect');
const jumlahInput = document.getElementById('jumlahInput');
const keranjangTable = document.getElementById('keranjang');
const grandTotalText = document.getElementById('grandTotal');
const dataTransaksi = document.getElementById('dataTransaksi');


document.getElementById('btnTambah').onclick = function(){

    const selected = obatSelect.options[obatSelect.selectedIndex];
    const expired = selected.getAttribute('data-expired');

// Ambil tanggal hari ini
const today = new Date();
const expDate = new Date(expired);

// Validasi: cek apakah sudah kadaluarsa
if (expDate < today) {
    alert("Obat sudah kadaluarsa dan tidak bisa dijual!");
    return;
}

    // Validasi: obat harus dipilih
    if (!selected.value) {
        alert("Pilih obat terlebih dahulu!");
        return;
    }

    const id     = selected.value;
    const nama   = selected.getAttribute('data-nama');
    const harga  = parseInt(selected.getAttribute('data-harga'));
    const stok   = parseInt(selected.getAttribute('data-stok'));
    const jumlah = parseInt(jumlahInput.value);

    // Validasi: jumlah harus diisi dan > 0
    if (!jumlah || jumlah <= 0) {
        alert("Masukkan jumlah yang valid!");
        return;
    }

    // Validasi: stok cukup
    if (jumlah > stok) {
        alert("Stok tidak cukup! Stok tersedia: " + stok);
        return;
    }

    // Validasi: cek apakah obat sudah ada di keranjang
    const existing = keranjang.findIndex(item => item.obat_id === id);
    if (existing !== -1) {
        // Jika sudah ada, tambahkan jumlahnya saja
        const totalJumlah = keranjang[existing].jumlah + jumlah;
        if (totalJumlah > stok) {
            alert("Total jumlah melebihi stok! Stok tersedia: " + stok);
            return;
        }
        keranjang[existing].jumlah   = totalJumlah;
        keranjang[existing].subtotal = harga * totalJumlah;
    } else {
        keranjang.push({
            obat_id: id,
            nama:    nama,
            harga:   harga,
            jumlah:  jumlah,
            subtotal: harga * jumlah
        });
    }

    jumlahInput.value = "";
    obatSelect.selectedIndex = 0;

    renderKeranjang();
};

formTransaksi.addEventListener("submit", function(e){

    const bayar = parseInt(bayarInput.value.replace(/[^0-9]/g,'')) || 0;

    if(keranjang.length === 0){
        alert("Keranjang masih kosong!");
        e.preventDefault();
        return;
    }

    if(bayar < grandTotal){
        alert("Uang bayar kurang! Total yang harus dibayar Rp " + grandTotal);
        e.preventDefault();
        return;
    }

});

bayarInput.addEventListener("input", function(){

    const bayar = parseInt(bayarInput.value.replace(/[^0-9]/g,'')) || 0;

    if(bayar >= grandTotal){
        const kembalian = bayar - grandTotal;
        kembalianText.value = "Rp " + kembalian.toLocaleString();
    }else{
        kembalianText.value = "Rp 0";
    }

});

function renderKeranjang(){

    keranjangTable.innerHTML = "";
    grandTotal = 0;

    keranjang.forEach((item, index) => {

        grandTotal += item.subtotal;

        keranjangTable.innerHTML += `
            <tr>
                <td>${item.nama}</td>
                <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                <td>${item.jumlah}</td>
                <td>Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                <td>
                    <button 
                        type="button"
                        onclick="hapusItem(${index})"
                        class="btn btn-danger btn-sm"
                    >
                        Hapus
                    </button>
                </td>
            </tr>
        `;

    });

    grandTotalText.innerText = "Rp " + grandTotal.toLocaleString('id-ID');
    dataTransaksi.value = JSON.stringify(keranjang);

}

bayarInput.addEventListener("keyup", function(e){

    let value = this.value.replace(/[^0-9]/g, "");

    if(value){
        this.value = "Rp " + parseInt(value).toLocaleString('id-ID');
    }else{
        this.value = "";
    }

    hitungKembalian();
});

function hitungKembalian(){

    let bayar = bayarInput.value.replace(/[^0-9]/g, "");
    bayar = parseInt(bayar) || 0;

    if(bayar >= grandTotal){
        let kembalian = bayar - grandTotal;
        kembalianText.value = "Rp " + kembalian.toLocaleString('id-ID');
    }else{
        kembalianText.value = "Rp 0";
    }

}


function hapusItem(index){
    keranjang.splice(index, 1);
    renderKeranjang();
}

</script>

@endsection