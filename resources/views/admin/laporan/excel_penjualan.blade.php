<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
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
        <h2>LAPORAN PENJUALAN APOTEK</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($start_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($end_date)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">No Invoice</th>
                <th width="15%">Kasir</th>
                <th width="12%">Tipe Pasien</th>
                <th width="25%">Detail Obat</th>
                <th class="text-right" width="15%">Subtotal (Rp)</th>
                <th class="text-right" width="15%">Total Transaksi (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($penjualans as $idx => $row)
            @php 
                $grandTotal += $row->total_harga; 
                $rowspan = $row->detail_penjualans->count();
                if($rowspan == 0) $rowspan = 1;
            @endphp
            <tr>
                <td valign="top" rowspan="{{ $rowspan }}" class="text-center">{{ $idx + 1 }}</td>
                <td valign="top" rowspan="{{ $rowspan }}">{{ $row->created_at->format('d/m/Y H:i') }}</td>
                <td valign="top" rowspan="{{ $rowspan }}">{{ $row->nomor_invoice }}</td>
                <td valign="top" rowspan="{{ $rowspan }}">{{ $row->user->name ?? '-' }}</td>
                <td valign="top" rowspan="{{ $rowspan }}">{{ $row->tipe_pasien }}</td>
                
                @if($rowspan > 0 && isset($row->detail_penjualans[0]))
                    <td valign="top">{{ $row->detail_penjualans[0]->obat->nama_obat ?? '-' }} ({{ $row->detail_penjualans[0]->jumlah_beli }}x)</td>
                    <td valign="top" class="text-right">{{ number_format($row->detail_penjualans[0]->subtotal, 0, ',', '.') }}</td>
                @else
                    <td valign="top">-</td>
                    <td valign="top" class="text-right">0</td>
                @endif
                
                <td valign="top" rowspan="{{ $rowspan }}" class="text-right fw-bold" style="background-color: #f4fbfa;">{{ number_format($row->total_harga, 0, ',', '.') }}</td>
            </tr>
            
            @if($rowspan > 1)
                @for($i = 1; $i < $rowspan; $i++)
                <tr>
                    <td valign="top">{{ $row->detail_penjualans[$i]->obat->nama_obat ?? '-' }} ({{ $row->detail_penjualans[$i]->jumlah_beli }}x)</td>
                    <td valign="top" class="text-right">{{ number_format($row->detail_penjualans[$i]->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endfor
            @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-right fw-bold bg-light">GRAND TOTAL PENJUALAN</td>
                <td class="text-right fw-bold bg-light" style="color: #0c8a8a; font-size: 14px;">{{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
