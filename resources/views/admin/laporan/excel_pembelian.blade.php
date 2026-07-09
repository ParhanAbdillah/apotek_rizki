<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #0c8a8a; }
        .header p { margin: 5px 0; color: #555; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #dddddd; padding: 8px; text-align: left; }
        th { background-color: #0c8a8a; color: white; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bg-light { background-color: #f9f9f9; }
        .fw-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMBELIAN / STOK MASUK APOTEK</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($start_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($end_date)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Tanggal Masuk</th>
                <th width="15%">Batch Number</th>
                <th width="20%">Supplier</th>
                <th width="20%">Nama Obat</th>
                <th class="text-center" width="10%">Jumlah Masuk</th>
                <th class="text-right" width="15%">Harga Beli (Rp)</th>
                <th class="text-right" width="15%">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($pembelians as $idx => $row)
            @php 
                $subtotal = $row->jumlah_masuk * $row->harga_beli;
                $grandTotal += $subtotal; 
            @endphp
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $row->batch_number ?? '-' }}</td>
                <td>{{ $row->supplier->nama_supplier ?? '-' }}</td>
                <td>{{ $row->obat->nama_obat ?? '-' }}</td>
                <td class="text-center">{{ $row->jumlah_masuk }} {{ $row->obat->satuan_kemasan ?? '' }}</td>
                <td class="text-right">{{ number_format($row->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right fw-bold">{{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-right fw-bold bg-light">GRAND TOTAL PEMBELIAN</td>
                <td class="text-right fw-bold bg-light" style="color: #0c8a8a; font-size: 14px;">{{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
