@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h4 class="mb-0">Daftar Stock Opname</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Stock Opname</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('gudang.stock-opname.create') }}" class="btn btn-primary">
                <i class="ti ti-plus"></i> Lakukan Stock Opname
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped w-100" id="tableOpname">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Opname</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opnames as $op)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="fw-bold">{{ $op->no_opname }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($op->tanggal)->translatedFormat('d F Y') }}</td>
                                <td>{{ $op->user->name ?? '-' }}</td>
                                <td>{{ Str::limit($op->keterangan, 30) }}</td>
                                <td>
                                    <a href="{{ route('gudang.stock-opname.show', $op->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="ti ti-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableOpname').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
            }
        });
    });
</script>
@endpush
