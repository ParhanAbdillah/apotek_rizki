<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan ({{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }})</title>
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
        <p>LAPORAN PENJUALAN KASIR</p>
        <p>Periode: {{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">No. Invoice</th>
                <th width="15%">Kasir</th>
                <th width="10%">Tipe Pasien</th>
                <th width="25%">Item Terjual</th>
                <th class="text-right" width="15%">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($penjualans as $idx => $p)
            @php $grandTotal += $p->total_harga; @endphp
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $p->nomor_invoice }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td>{{ $p->tipe_pasien }}<br><small>{{ $p->nama_pasien }}</small></td>
                <td>
                    <ul style="margin: 0; padding-left: 15px; font-size: 10px;">
                        @foreach($p->detail_penjualans as $dp)
                            <li>{{ $dp->obat->nama_obat ?? 'Obat Dihapus' }} ({{ $dp->jumlah_beli }} {{ $dp->satuan_jual }})</li>
                        @endforeach
                    </ul>
                </td>
                <td class="text-right">{{ number_format($p->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data penjualan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <th colspan="6" class="text-right">TOTAL PENJUALAN KESELURUHAN</th>
                <th class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 40px; text-align: right; margin-right: 50px;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p><strong>Admin / Manajer</strong></p>
    </div>

    <script>
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
