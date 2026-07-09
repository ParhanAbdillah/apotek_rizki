<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Retur Pembelian - {{ $retur_pembelian->no_retur }}</title>
    <style>
        body { font-family: sans-serif; font-size: 13px; margin: 0; padding: 30px; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .header h2 { margin: 0 0 5px 0; font-size: 22px; font-weight: bold; }
        .header p { margin: 0; font-size: 14px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 4px; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items-table th, .items-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .items-table th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .signature-box { width: 100%; margin-top: 50px; }
        .signature-box table { width: 100%; text-align: center; }
        .signature-box td { width: 33%; vertical-align: bottom; height: 120px; padding-bottom: 5px; }
        .signature-name { font-weight: bold; text-decoration: underline; }
        @media print {
            .btn-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print" style="margin-bottom: 20px; padding: 10px 20px; background: #0d6efd; color: #fff; border: none; cursor: pointer; border-radius: 4px; font-weight: bold;">Cetak Surat Retur</button>

    <div class="header">
        <h2>APOTEK RIZKI</h2>
        <p>Jl. Kesehatan No. 123, Kota Apotek</p>
        <p>Telp: 081234567890 | Email: admin@apotekrizki.com</p>
        <h3 style="margin-top: 15px; text-decoration: underline;">SURAT RETUR PEMBELIAN (NOTA RETUR)</h3>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>No. Retur</strong></td>
            <td width="35%">: {{ $retur_pembelian->no_retur }}</td>
            <td width="15%"><strong>Kepada Yth,</strong></td>
            <td width="35%">: {{ $retur_pembelian->supplier->nama_supplier ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td>: {{ \Carbon\Carbon::parse($retur_pembelian->tanggal_retur)->format('d F Y') }}</td>
            <td><strong>Kontak Supplier</strong></td>
            <td>: {{ $retur_pembelian->supplier->kontak ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Keterangan</strong></td>
            <td>: {{ $retur_pembelian->keterangan ?? '-' }}</td>
            <td><strong>Alamat Supplier</strong></td>
            <td>: {{ $retur_pembelian->supplier->alamat ?? '-' }}</td>
        </tr>
    </table>

    <p>Bersama surat ini, kami mengembalikan barang dengan rincian sebagai berikut:</p>

    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="30%">Nama Barang (Obat)</th>
                <th width="15%">No. Batch</th>
                <th class="text-center" width="10%">Qty Retur</th>
                <th width="15%">Satuan</th>
                <th width="25%">Alasan Retur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($retur_pembelian->detail_returs as $idx => $detail)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>{{ $detail->stok_masuk->obat->nama_obat ?? 'Obat Dihapus' }}</td>
                <td>{{ $detail->stok_masuk->batch_number ?? '-' }}</td>
                <td class="text-center"><strong>{{ $detail->jumlah_retur }}</strong></td>
                <td>{{ $detail->stok_masuk->obat->satuan_kemasan ?? '-' }}</td>
                <td>{{ $detail->alasan_retur }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p>Mohon untuk segera diproses sesuai dengan kesepakatan pengembalian barang. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>

    <div class="signature-box">
        <table>
            <tr>
                <td>
                    Diterima Oleh (Supplier),<br>
                    <br><br><br><br>
                    <span class="signature-name">( ................................... )</span><br>
                    Nama Jelas & Tanda Tangan
                </td>
                <td>
                    Pengemudi/Ekspedisi,<br>
                    <br><br><br><br>
                    <span class="signature-name">( ................................... )</span><br>
                    Nama Jelas & Tanda Tangan
                </td>
                <td>
                    Hormat Kami (Apotek),<br>
                    <br><br><br><br>
                    <span class="signature-name">{{ Auth::user()->name }}</span><br>
                    Bagian Gudang/Pembelian
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
