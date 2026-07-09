@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="mb-0">Rincian Kartu Stok</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kartu-stok.index') }}">Kartu Stok</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $obat->nama_obat }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase mb-2">Informasi Obat</h6>
                    <h4 class="fw-bold text-primary mb-1">{{ $obat->nama_obat }}</h4>
                    <p class="mb-0 text-muted">SKU: {{ $obat->barcode_sku ?? '-' }}</p>
                    <p class="mb-0 text-muted">Kategori: {{ $obat->category->name ?? 'Umum' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-info">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h6 class="text-muted text-uppercase mb-2">Sisa Stok Sistem Saat Ini</h6>
                    <h1 class="fw-bold text-info mb-0">{{ $obat->stok }} <span class="fs-5">{{ $obat->satuan_kemasan }}</span></h1>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <form action="{{ route('kartu-stok.show', $obat->id) }}" method="GET">
                        <h6 class="text-muted text-uppercase mb-3">Filter Periode</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small">Bulan</label>
                                <select name="month" class="form-select form-select-sm">
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $month == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Tahun</label>
                                <select name="year" class="form-select form-select-sm">
                                    @foreach(range(date('Y')-2, date('Y')+1) as $y)
                                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Terapkan Filter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Riwayat Mutasi Stok - {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}</h5>
            <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                <i class="ti ti-printer"></i> Cetak PDF
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover m-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th rowspan="2" class="align-middle">Tanggal</th>
                            <th rowspan="2" class="align-middle">No. Referensi / Bukti</th>
                            <th rowspan="2" class="align-middle">Jenis Transaksi</th>
                            <th rowspan="2" class="align-middle">Keterangan</th>
                            <th colspan="2">Mutasi ({{ $obat->satuan_kemasan }})</th>
                            <th rowspan="2" class="align-middle">Sisa Stok</th>
                        </tr>
                        <tr>
                            <th class="text-success">Masuk</th>
                            <th class="text-danger">Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kartu_stoks as $ks)
                        <tr>
                            <td class="text-center">{{ \Carbon\Carbon::parse($ks->tanggal)->format('d/m/Y') }}<br><small class="text-muted">{{ $ks->created_at->format('H:i') }}</small></td>
                            <td>{{ $ks->referensi }}</td>
                            <td class="text-center">
                                @if($ks->jenis_transaksi == 'Masuk' || $ks->jenis_transaksi == 'Retur Jual')
                                    <span class="text-success fw-semibold">{{ $ks->jenis_transaksi }}</span>
                                @elseif($ks->jenis_transaksi == 'Keluar' || $ks->jenis_transaksi == 'Retur Beli')
                                    <span class="text-danger fw-semibold">{{ $ks->jenis_transaksi }}</span>
                                @else
                                    <span class="text-warning fw-semibold">{{ $ks->jenis_transaksi }}</span>
                                @endif
                            </td>
                            <td>{{ $ks->keterangan }}</td>
                            <td class="text-center text-success fw-bold">{{ $ks->jumlah_masuk > 0 ? '+'.$ks->jumlah_masuk : '-' }}</td>
                            <td class="text-center text-danger fw-bold">{{ $ks->jumlah_keluar > 0 ? '-'.$ks->jumlah_keluar : '-' }}</td>
                            <td class="text-center fw-bold">{{ $ks->sisa_stok }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="ti ti-folder-off fs-1 d-block mb-2 text-light"></i>
                                Tidak ada mutasi stok pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body { background: #fff !important; }
        .breadcrumb, form, .btn, .card-header button { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .table { border: 1px solid #ddd !important; }
        .table th, .table td { border: 1px solid #ddd !important; padding: 4px 8px !important; font-size: 11pt !important; }
        .badge { border: 1px solid #000; color: #000 !important; background: transparent !important; }
    }
</style>
@endsection
