<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian - {{ $penjualan->nomor_invoice }}</title>
    <style>
        /* Desain Minimalis untuk Thermal Printer */
        @page {
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background-color: #fff;
            margin: 0;
            padding: 10px;
            width: 58mm; /* Sesuaikan dengan ukuran thermal printer 58mm */
            margin: 0 auto;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 2px 0;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .item-name {
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .border-bottom { border-bottom: 1px dashed #000; margin-bottom: 10px; padding-bottom: 10px; }
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mt-2 { margin-top: 10px; }
        .w-100 { width: 100%; }
        
        .logo { width: 40px; height: 40px; object-fit: contain; margin-bottom: 5px; }
        
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        
        .header h3 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; }
        
        @media print {
            .no-print { display: none; }
            body { width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print mb-2 text-center">
        <button onclick="window.print()" style="padding: 8px 15px; background: #000; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Cetak Struk</button>
    </div>

    <div class="header text-center border-bottom">
        @if($logo_apotek)
        <img src="{{ asset($logo_apotek) }}" class="logo" alt="Logo">
        @endif
        <h3>{{ strtoupper($nama_apotek) }}</h3>
        <p>{{ $alamat_apotek }}</p>
        <p>Telp: {{ $telepon_apotek }}</p>
    </div>

    <div class="border-bottom">
        <table class="w-100">
            <tr>
                <td>No</td>
                <td>: {{ $penjualan->nomor_invoice }}</td>
            </tr>
            <tr>
                <td>Tgl</td>
                <td>: {{ $penjualan->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>: {{ $penjualan->user->name ?? 'Kasir' }}</td>
            </tr>
            <tr>
                <td>Pasien</td>
                <td>: {{ $penjualan->tipe_pasien }}</td>
            </tr>
        </table>
    </div>

    <div class="border-bottom">
        <table class="w-100">
            @foreach($penjualan->detail_penjualans as $item)
            <tr>
                <td colspan="3" class="font-bold">{{ $item->obat->nama_obat ?? 'Obat Dihapus' }}</td>
            </tr>
            <tr>
                <td>{{ $item->jumlah_beli }} x {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right" colspan="2">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="border-bottom">
        <table class="w-100 font-bold">
            <tr>
                <td>Total Belanja</td>
                <td class="text-right">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tunai</td>
                <td class="text-right">Rp {{ number_format($penjualan->nominal_bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="text-right">Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="text-center font-bold mt-2">
        <p>{{ $footer_struk }}</p>
    </div>

    <script>
        // Otomatis print saat halaman diload
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
