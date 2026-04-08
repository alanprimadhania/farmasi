<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi</title>
    <style>
        body{
            font-family: monospace;
            font-size: 12px;
        }

        .container{
            width: 250px;
            margin: auto;
        }

        .center{
            text-align: center;
        }

        .line{
            border-top: 1px dashed black;
            margin: 8px 0;
        }

        table{
            width: 100%;
        }

        td{
            font-size: 12px;
        }

        .right{
            text-align: right;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="center">
        <h3>FARMASI SMECONE</h3>
        <p>SMK Negeri 1 Purwokerto</p>
        <p>Telp: 0852-5846-2963</p>
    </div>

    <div class="line"></div>

    <p>Tanggal : {{ date('d-m-Y', strtotime($data->created_at)) }}</p>
    <p>No Transaksi : {{ $data->id }}</p>

    <div class="line"></div>

    <table>
        @foreach($data->detailTransaksis as $detail)
        <tr>
            <td colspan="2">{{ $detail->obat->nama_obat }}</td>
        </tr>
        <tr>
            <td>{{ $detail->jumlah }} x {{ number_format($detail->harga) }}</td>
            <td class="right">{{ number_format($detail->subtotal) }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td>Total</td>
            <td class="right">Rp {{ number_format($data->total) }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="right">Rp {{ number_format($data->bayar ?? 0) }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="right">
                Rp {{ number_format(($data->bayar ?? 0) - $data->total) }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="center">
        <p>Terima Kasih</p>
        <p>Semoga Lekas Sembuh</p>
    </div>

</div>

</body>
</html>