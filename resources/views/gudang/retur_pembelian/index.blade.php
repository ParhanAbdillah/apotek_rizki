@extends('layouts.app')
@section('title', 'Retur Pembelian (Gudang)')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Retur Pembelian ke Supplier</h5>
        <a href="{{ route('gudang.retur-pembelian.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Buat Retur Baru
        </a>
    </div>
    <div class="card-datatable table-responsive">
        <table class="table border-top" id="returTable">
            <thead>
                <tr>
                    <th style="width: 45px;">#</th>
                    <th>No Retur</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Keterangan</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($returs as $retur)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td><span class="fw-semibold">{{ $retur->no_retur }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($retur->tanggal_retur)->format('d M Y') }}</td>
                        <td><span class="fw-semibold">{{ $retur->supplier ? $retur->supplier->nama_supplier : '-' }}</span></td>
                        <td>{{ Str::limit($retur->keterangan ?? '-', 30) }}</td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <a href="{{ route('gudang.retur-pembelian.show', $retur->id) }}" class="btn btn-sm btn-icon btn-label-info" title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('gudang.retur-pembelian.cetak', $retur->id) }}" target="_blank" class="btn btn-sm btn-icon btn-label-danger" title="Cetak Surat Retur">
                                    <i class="ti ti-printer"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function(){
        $('#returTable').DataTable();
    });
</script>
@endpush
