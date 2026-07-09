@extends('layouts.app')
@section('title', 'Riwayat Retur Penjualan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Retur Penjualan</h5>
        <a href="{{ route('kasir.retur-penjualan.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Proses Retur Baru
        </a>
    </div>
    <div class="card-datatable table-responsive">
        <table class="table border-top" id="returTable">
            <thead>
                <tr>
                    <th style="width: 45px;">#</th>
                    <th>No Retur</th>
                    <th>No Invoice (Penjualan)</th>
                    <th>Tanggal</th>
                    <th>Total Refund</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($returs as $retur)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td><span class="fw-semibold">{{ $retur->no_retur }}</span></td>
                        <td>{{ $retur->penjualan ? $retur->penjualan->nomor_invoice : '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($retur->tanggal_retur)->format('d M Y') }}</td>
                        <td class="fw-bold text-danger">Rp {{ number_format($retur->total_pengembalian_dana, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('kasir.retur-penjualan.show', $retur->id) }}" class="btn btn-sm btn-icon btn-label-info" title="Detail">
                                <i class="ti ti-eye"></i>
                            </a>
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
