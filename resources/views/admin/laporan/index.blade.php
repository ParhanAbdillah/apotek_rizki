@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Keuangan & Stok</h4>
            <p class="text-muted mb-0">Monitor arus kas masuk dan keluar apotek</p>
        </div>
    </div>

    <!-- Filter Periode -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="row align-items-end g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="ti ti-filter me-1"></i> Terapkan Periode
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ringkasan Singkat -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Total Penjualan Kasir</p>
                            <h3 class="fw-bold mb-0 text-white">Rp {{ number_format($total_penjualan, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="ti ti-cash text-white fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Total Pengeluaran (Pembelian Obat)</p>
                            <h3 class="fw-bold mb-0 text-white">Rp {{ number_format($total_pembelian, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="ti ti-shopping-cart text-white fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Laporan Penjualan -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center p-5">
                    <div class="mb-3">
                        <i class="ti ti-report-money fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Laporan Penjualan Kasir</h5>
                    <p class="text-muted small">Cetak atau unduh detail semua transaksi penjualan yang terjadi dalam rentang tanggal yang dipilih.</p>
                    <div class="mt-auto d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.laporan.cetak-penjualan', ['start_date' => $start_date, 'end_date' => $end_date, 'format' => 'pdf']) }}" target="_blank" class="btn btn-outline-danger">
                            <i class="ti ti-file-type-pdf me-1"></i> Cetak PDF
                        </a>
                        <a href="{{ route('admin.laporan.cetak-penjualan', ['start_date' => $start_date, 'end_date' => $end_date, 'format' => 'csv']) }}" class="btn btn-outline-success">
                            <i class="ti ti-file-spreadsheet me-1"></i> Export Excel/CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Pembelian -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center p-5">
                    <div class="mb-3">
                        <i class="ti ti-report-medical fs-1 text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Laporan Stok Masuk / Pembelian</h5>
                    <p class="text-muted small">Cetak atau unduh riwayat semua penerimaan barang dari supplier (kulakan) beserta biayanya.</p>
                    <div class="mt-auto d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.laporan.cetak-pembelian', ['start_date' => $start_date, 'end_date' => $end_date, 'format' => 'pdf']) }}" target="_blank" class="btn btn-outline-danger">
                            <i class="ti ti-file-type-pdf me-1"></i> Cetak PDF
                        </a>
                        <a href="{{ route('admin.laporan.cetak-pembelian', ['start_date' => $start_date, 'end_date' => $end_date, 'format' => 'csv']) }}" class="btn btn-outline-success">
                            <i class="ti ti-file-spreadsheet me-1"></i> Export Excel/CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
