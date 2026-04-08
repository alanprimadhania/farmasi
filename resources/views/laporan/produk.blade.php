@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-black">Laporan Produk - Jamu Kunyit Asem</h3>

<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        Biaya Produksi (100 Botol)
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <td>Bahan Baku</td>
                <td>Rp 425.000</td>
            </tr>
            <tr>
                <td>Tenaga Kerja Langsung</td>
                <td>Rp 100.000</td>
            </tr>
            <tr>
                <td>Tenaga Kerja Tidak Langsung</td>
                <td>Rp 50.000</td>
            </tr>
            <tr>
                <td>Overhead Pabrik</td>
                <td>Rp 70.000</td>
            </tr>
            <tr class="table-secondary">
                <td><strong>Total Biaya Produksi</strong></td>
                <td><strong>Rp 645.000</strong></td>
            </tr>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        Harga Pokok Produksi
    </div>
    <div class="card-body">
        <p>Total Biaya Produksi ÷ 100 Botol</p>
        <h5>Rp 645.000 ÷ 100 = <strong>Rp 6.450 / botol</strong></h5>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        Biaya Non Produksi
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <td>Sewa Tempat</td>
                <td>Rp 100.000</td>
            </tr>
            <tr>
                <td>Pemasaran</td>
                <td>Rp 100.000</td>
            </tr>
            <tr>
                <td>Administrasi</td>
                <td>Rp 50.000</td>
            </tr>
            <tr class="table-secondary">
                <td><strong>Total Biaya Non Produksi</strong></td>
                <td><strong>Rp 250.000</strong></td>
            </tr>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-success text-white">
        Penentuan Harga Jual
    </div>
    <div class="card-body">
        <p>Jumlah Biaya: Rp 895.000</p>
        <p>Biaya per Botol: Rp 8.950</p>
        <p>Laba Diinginkan: Rp 3.000 / botol</p>
        <h5>Harga Jual = <strong>Rp 12.000 / botol</strong></h5>
    </div>
</div>

<div class="card">
    <div class="card-header bg-danger text-white">
        Laporan Laba Rugi (Jika 100 Botol Habis Terjual)
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <td>Total Penjualan</td>
                <td>Rp 1.200.000</td>
            </tr>
            <tr>
                <td>Total Beban</td>
                <td>Rp 895.000</td>
            </tr>
            <tr class="table-success">
                <td><strong>Laba Bersih</strong></td>
                <td><strong>Rp 305.000</strong></td>
            </tr>
        </table>
    </div>
</div>

@endsection