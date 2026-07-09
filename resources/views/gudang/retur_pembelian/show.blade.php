@extends('layouts.app')
@section('title', 'Detail Retur Pembelian')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Retur Pembelian: <span class="text-primary">{{ $retur_pembelian->no_retur }}</span></h5>
        <a href="{{ route('gudang.retur-pembelian.index') }}" class="btn btn-label-secondary">
            <i class="ti ti-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="mb-1">Informasi Supplier:</h6>
                <div><strong>Nama:</strong> {{ $retur_pembelian->supplier ? $retur_pembelian->supplier->nama_supplier : '-' }}</div>
                <div><strong>Tanggal Retur:</strong> {{ \Carbon\Carbon::parse($retur_pembelian->tanggal_retur)->format('d M Y') }}</div>
                <div><strong>Keterangan:</strong> {{ $retur_pembelian->keterangan ?? '-' }}</div>
            </div>
        </div>

        <h6>Daftar Barang yang Diretur</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Obat</th>
                        <th>Batch Number</th>
                        <th>Jumlah Retur</th>
                        <th>Alasan Retur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($retur_pembelian->detail_returs as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($detail->stok_masuk && $detail->stok_masuk->obat)
                                    <span class="fw-semibold">{{ $detail->stok_masuk->obat->nama_obat }}</span><br>
                                    <small class="text-muted">{{ $detail->stok_masuk->obat->barcode_sku }}</small>
                                @else
                                    <span class="text-danger">Data Terhapus</span>
                                @endif
                            </td>
                            <td><span class="text-muted">{{ $detail->stok_masuk ? $detail->stok_masuk->batch_number : '-' }}</span></td>
                            <td><span class="fw-semibold">{{ $detail->jumlah_retur }}</span></td>
                            <td>{{ $detail->alasan_retur }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
