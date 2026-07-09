@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="mb-0">Detail Stock Opname</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('gudang.stock-opname.index') }}">Stock Opname</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $opname->no_opname }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <h6 class="text-muted mb-1">Nomor Opname</h6>
                    <p class="mb-0 fw-bold fs-5">{{ $opname->no_opname }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="text-muted mb-1">Tanggal</h6>
                    <p class="mb-0">{{ \Carbon\Carbon::parse($opname->tanggal)->translatedFormat('d F Y') }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="text-muted mb-1">Petugas</h6>
                    <p class="mb-0">{{ $opname->user->name ?? '-' }}</p>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="text-muted mb-1">Keterangan</h6>
                    <p class="mb-0">{{ $opname->keterangan ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white pb-0">
            <h5 class="card-title">Daftar Penyesuaian Obat</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tableDetail">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Obat</th>
                            <th class="text-center">Stok Komputer (Lama)</th>
                            <th class="text-center">Stok Fisik (Baru)</th>
                            <th class="text-center">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($opname->detail_opnames as $dp)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $dp->obat->nama_obat ?? 'Obat Terhapus' }}</strong><br>
                                <small class="text-muted">SKU: {{ $dp->obat->barcode_sku ?? '-' }}</small>
                            </td>
                            <td class="text-center">{{ $dp->stok_komputer }}</td>
                            <td class="text-center">{{ $dp->stok_fisik }}</td>
                            <td class="text-center">
                                @if($dp->selisih > 0)
                                    <span class="badge bg-success">+{{ $dp->selisih }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $dp->selisih }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada penyesuaian stok yang dicatat (semua stok fisik sama dengan komputer).</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('gudang.stock-opname.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
