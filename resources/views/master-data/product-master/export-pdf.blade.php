<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Stock Produk Gudang</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            margin-bottom: 20px;
            position: relative;
        }
        .logo {
            position: absolute;
            top: 0;
            left: 0;
            width: 65px;
            height: 65px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #c92a2a;
            text-align: center;
            margin: 5px 0 0 0;
        }
        .periode {
            font-size: 11px;
            text-align: center;
            margin: 5px 0 15px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th {
            background-color: #4a5568;
            color: white;
            font-weight: bold;
            padding: 8px;
            border: 1px solid #2d3748;
            text-align: center;
            font-size: 10px;
        }
        td {
            padding: 6px 8px;
            border: 1px solid #cbd5e0;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f7fafc;
        }
        .text-center {
            text-align: center;
        }
        .footer-note {
            font-size: 10px;
            font-style: italic;
            margin: 10px 0 20px 0;
        }
        .signature-section {
            margin-top: 30px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            vertical-align: top;
        }
        .signature-title {
            font-size: 10px;
            margin-bottom: 50px;
        }
        .signature-name {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .signature-line {
            font-size: 10px;
        }
    </style>
</head>
<body>
    @php
        $path = public_path('images/logo.jpg');
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $logoBase64 = '';
        }
    @endphp

    <div class="header">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" alt="Logo" class="logo">
        @endif

        <p class="company-name">Warung Sembako</p>
        <p class="report-title">Rekap Stock Produk Gudang</p>
        <p class="periode">Periode : {{ $periode }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 10%;">ID</th>
                <th style="width: 25%;">Name</th>
                <th style="width: 10%;">Unit</th>
                <th style="width: 12%;">Category</th>
                <th style="width: 23%;">Description</th>
                <th style="width: 8%;">Stock</th>
                <th style="width: 15%;">Supplier</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $product->id }}</td>
                <td>{{ $product->product_name }}</td>
                <td class="text-center">{{ $product->unit }}</td>
                <td>{{ $product->type }}</td>
                <td>{{ $product->information }}</td>
                <td class="text-center">{{ $product->qty }}</td>
                <td>{{ $product->producer }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-note">
        *) Termasuk di dalamnya adalah transaksi stock masuk, stock keluar dan saldo awal stock
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-title">Dilaksanakan Oleh,</div>
            <div class="signature-name">Logistik</div>
            <div class="signature-line">(.....................)</div>
        </div>
        <div class="signature-box">
            <div class="signature-title">Diketahui Oleh,</div>
            <div class="signature-name">Kepala Depo</div>
            <div class="signature-line">(.....................)</div>
        </div>
        <div class="signature-box">
            <div class="signature-title">&nbsp;</div>
            <div class="signature-name">Fin & ACC</div>
            <div class="signature-line">(.....................)</div>
        </div>
    </div>
</body>
</html>
