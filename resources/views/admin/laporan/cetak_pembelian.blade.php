<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembelian/Stok Masuk ({{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }})</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 0; padding: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0 0 5px 0; font-size: 18px; }
        .header p { margin: 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row th { font-weight: bold; }
        @media print {
            .btn-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print" style="margin-bottom: 15px; padding: 8px 15px; background: #0d6efd; color: #fff; border: none; cursor: pointer; border-radius: 4px;">Cetak Laporan (PDF)</button>

    <div class="header">
        <h2>APOTEK RIZKI</h2>
        <p>LAPORAN PEMBELIAN / BARANG MASUK</p>
        <p>Periode: {{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">Batch Number</th>
                <th width="20%">Supplier</th>
                <th width="20%">Nama Obat</th>
                <th width="13%">Jumlah Masuk</th>
                <th class="text-right" width="15%">Total Beli (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($pembelians as $idx => $p)
            @php 
                $total_harga_baris = $p->jumlah_masuk * $p->harga_beli;
                $grandTotal += $total_harga_baris; 
            @endphp
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $p->created_at->format('d/m/Y') }}</td>
                <td>{{ $p->batch_number ?? '-' }}</td>
                <td>{{ $p->supplier->nama_supplier ?? '-' }}</td>
                <td>{{ $p->obat->nama_obat ?? '-' }}</td>
                <td>{{ $p->jumlah_masuk }} {{ $p->obat->satuan_kemasan ?? '' }}</td>
                <td class="text-right">{{ number_format($total_harga_baris, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data pembelian/barang masuk pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <th colspan="6" class="text-right">TOTAL PENGELUARAN KESELURUHAN</th>
                <th class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 40px; text-align: right; margin-right: 50px;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p><strong>Admin / Manajer</strong></p>
    </div>

</body>
</html>
