@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="mb-0">Kartu Stok Obat</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kartu Stok</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('kartu-stok.index') }}" method="GET" class="row gx-3 gy-2 align-items-center">
                <div class="col-sm-4">
                    <label class="visually-hidden" for="search">Cari Obat</label>
                    <div class="input-group">
                        <div class="input-group-text"><i class="ti ti-search"></i></div>
                        <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau SKU obat...">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('kartu-stok.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100 m-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Obat</th>
                            <th>Kategori</th>
                            <th class="text-center">Sisa Stok (Sistem)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obats as $obat)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $obat->nama_obat }}</h6>
                                        <small class="text-muted">SKU: {{ $obat->barcode_sku ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $obat->category->name ?? 'Umum' }}</td>
                            <td class="text-center">
                                <span class="{{ $obat->stok > 10 ? 'text-success fw-semibold' : 'text-danger fw-semibold' }}">
                                    {{ $obat->stok }} {{ $obat->satuan_kemasan }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('kartu-stok.show', $obat->id) }}" class="btn btn-sm btn-info">
                                    <i class="ti ti-history"></i> Lihat Kartu Stok
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Data obat tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-center">
            {{ $obats->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
