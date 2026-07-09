@extends('layouts.app')
@section('title', 'Detail Retur Penjualan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Retur: <span class="text-primary">{{ $retur_penjualan->no_retur }}</span></h5>
        <a href="{{ route('kasir.retur-penjualan.index') }}" class="btn btn-label-secondary">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-sm-6">
                <div><strong>No Invoice Awal:</strong> {{ $retur_penjualan->penjualan ? $retur_penjualan->penjualan->nomor_invoice : '-' }}</div>
                <div><strong>Tanggal Retur:</strong> {{ \Carbon\Carbon::parse($retur_penjualan->tanggal_retur)->format('d M Y') }}</div>
                <div><strong>Total Refund:</strong> <span class="text-danger fw-bold">Rp {{ number_format($retur_penjualan->total_pengembalian_dana, 0, ',', '.') }}</span></div>
                <div><strong>Keterangan:</strong> {{ $retur_penjualan->keterangan ?? '-' }}</div>
            </div>
        </div>

        <h6>Daftar Barang yang Diretur</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Obat</th>
                        <th>Satuan Jual</th>
                        <th>Jumlah Retur (Base Unit)</th>
                        <th>Status Barang</th>
                        <th>Alasan Retur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($retur_penjualan->detail_returs as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($detail->detail_penjualan && $detail->detail_penjualan->obat)
                                    <span class="fw-semibold">{{ $detail->detail_penjualan->obat->nama_obat }}</span>
                                @else
                                    <span class="text-danger">Data Terhapus</span>
                                @endif
                            </td>
                            <td>{{ $detail->detail_penjualan ? $detail->detail_penjualan->satuan_jual : '-' }}</td>
                            <td><span class="fw-semibold">{{ $detail->jumlah_retur }}</span></td>
                            <td>
                                @if($detail->status_barang == 'siap_jual')
                                    <span class="badge bg-success">Masuk Stok</span>
                                @else
                                    <span class="badge bg-danger">Rusak</span>
                                @endif
                            </td>
                            <td>{{ $detail->alasan_retur }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
