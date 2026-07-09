@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="mb-0">Lakukan Stock Opname</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('gudang.stock-opname.index') }}">Stock Opname</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat Baru</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('gudang.stock-opname.store') }}" method="POST" id="opnameForm">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Opname</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label">Keterangan Umum (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Opname rutin akhir bulan Juli 2026">
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3">Daftar Obat</h5>
                <div class="alert alert-info">
                    <i class="ti ti-info-circle me-1"></i> Sesuaikan stok fisik. Jika stok fisik sama dengan stok sistem, biarkan saja. Sistem hanya akan menyimpan obat yang memiliki selisih.
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="tableOpnameInput">
                        <thead class="table-light">
                            <tr>
                                <th>Obat & Kategori</th>
                                <th class="text-center">Stok Sistem (Unit Dasar)</th>
                                <th class="text-center" style="width: 200px;">Stok Fisik Aktual</th>
                                <th class="text-center">Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($obats as $obat)
                            <tr>
                                <td>
                                    <strong>{{ $obat->nama_obat }}</strong><br>
                                    <small class="text-muted">{{ $obat->category->name ?? 'Umum' }} | SKU: {{ $obat->barcode_sku }}</small>
                                    <input type="hidden" name="obat_id[]" value="{{ $obat->id }}">
                                </td>
                                <td class="text-center align-middle stok-sistem">
                                    <span class="fs-5">{{ $obat->stok }}</span>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="input-group">
                                        <input type="number" name="stok_fisik[]" class="form-control input-stok-fisik text-center" value="{{ $obat->stok }}" min="0" data-sistem="{{ $obat->stok }}" required>
                                    </div>
                                </td>
                                <td class="text-center align-middle selisih-col">
                                    <span class="badge bg-secondary">0</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('gudang.stock-opname.index') }}" class="btn btn-light me-2">Batal</a>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <i class="ti ti-device-floppy"></i> Simpan Hasil Opname
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Hitung selisih real-time
        $(document).on('input change keyup', '.input-stok-fisik', function() {
            let tr = $(this).closest('tr');
            let stokSistem = parseInt($(this).data('sistem')) || 0;
            let stokFisik = parseInt($(this).val());
            if(isNaN(stokFisik)) stokFisik = 0;
            let selisih = stokFisik - stokSistem;

            let badgeClass = 'bg-secondary';
            if (selisih > 0) {
                badgeClass = 'bg-success';
                selisih = '+' + selisih;
            } else if (selisih < 0) {
                badgeClass = 'bg-danger';
            }

            tr.find('.selisih-col').html(`<span class="badge ${badgeClass}">${selisih}</span>`);
        });

        try {
            let table = $('#tableOpnameInput').DataTable({
                paging: false,
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json' }
            });
        } catch(e) {
            console.log("DataTables not loaded, skipping table formatting.");
        }

        $('#opnameForm').on('submit', function(e) {
            let hasChanges = false;
            $('.input-stok-fisik').each(function() {
                let sistem = parseInt($(this).data('sistem')) || 0;
                let fisik = parseInt($(this).val()) || 0;
                if (sistem !== fisik) {
                    hasChanges = true;
                }
            });

            if (!hasChanges) {
                e.preventDefault();
                Swal.fire('Info', 'Tidak ada selisih stok fisik dengan sistem. Tidak ada data yang perlu disimpan.', 'info');
            }
        });
    });
</script>
@endpush
