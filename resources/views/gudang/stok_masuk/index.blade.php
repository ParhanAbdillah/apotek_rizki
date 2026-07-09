@extends('layouts.app')
@section('title', 'Riwayat Stok Masuk (Gudang)')

@push('style')
<style>
    #stokMasukTable th {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        white-space: nowrap;
        vertical-align: middle;
    }
    #stokMasukTable td {
        vertical-align: middle;
        font-size: 0.875rem;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    #stokMasukTable .aksi-col {
        white-space: nowrap;
    }
</style>
@endpush

@section('content')

    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table class="table border-top" id="stokMasukTable">
                <thead>
                    <tr>
                        <th style="width: 45px;">#</th>
                        <th>Tanggal Masuk</th>
                        <th>Obat</th>
                        <th>Batch Number</th>
                        <th>Supplier</th>
                        <th class="text-center">Jumlah Masuk</th>
                        <th class="text-center">Harga Beli</th>
                        <th>Tgl Kadaluwarsa</th>
                        <th style="width: 120px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stok_masuks as $sm)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>{{ $sm->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                @if($sm->obat)
                                    <span class="fw-semibold text-heading">{{ $sm->obat->nama_obat }}</span><br>
                                    <small class="text-muted">{{ $sm->obat->barcode_sku }}</small>
                                @else
                                    <span class="text-danger">Obat Dihapus</span>
                                @endif
                            </td>
                            <td><span class="text-muted">{{ $sm->batch_number }}</span></td>
                            <td>{{ $sm->supplier ? $sm->supplier->nama_supplier : '-' }}</td>
                            <td class="text-center">
                                <span class="fw-semibold">{{ $sm->jumlah_masuk }}</span>
                            </td>
                            <td class="text-center">
                                Rp {{ number_format($sm->harga_beli, 0, ',', '.') }}
                            </td>
                            <td>
                                @php
                                    $expiredDate = \Carbon\Carbon::parse($sm->tanggal_kadaluwarsa);
                                    $isExpired = $expiredDate->isPast();
                                    $isWarning = $expiredDate->diffInDays(now()) <= 90 && !$isExpired;
                                @endphp
                                @if($isExpired)
                                    <span class="text-danger fw-semibold">{{ $expiredDate->format('d M Y') }} (Expired)</span>
                                @elseif($isWarning)
                                    <span class="text-warning fw-semibold">{{ $expiredDate->format('d M Y') }} (Hampir Expired)</span>
                                @else
                                    <span>{{ $expiredDate->format('d M Y') }}</span>
                                @endif
                            </td>
                            <td class="text-center aksi-col">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <a href="#" class="btn btn-sm btn-icon btn-label-primary btn-edit" data-url="{{ route('gudang.stok-masuk.edit', $sm->id) }}" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('gudang.stok-masuk.destroy', $sm->id) }}" method="POST" class="d-inline-block m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete" title="Hapus">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH & EDIT DATA --}}
    <div class="modal fade" id="obatmodal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="titlemodal"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="loadForm">
                    <!-- Modal body content goes here -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('myscript')
    <script>
        $(function(){
    

            // Initialize DataTable
            var dt = $('#stokMasukTable').DataTable({
                dom: '<"card-header flex-column flex-md-row p-3 d-flex justify-content-between align-items-center"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row mx-2"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [
                    {
                        text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Stok Masuk</span>',
                        className: 'create-new btn btn-primary waves-effect waves-light',
                        attr: {
                            'id': 'btnAdd'
                        }
                    }
                ],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok ditemukan',
                    paginate: {
                        next: '<i class="ti ti-chevron-right"></i>',
                        previous: '<i class="ti ti-chevron-left"></i>'
                    }
                }
            });
            
            // Set header label title
            $('div.head-label').html('<h5 class="card-title mb-0">Riwayat Stok Masuk Obat (Gudang)</h5>');

            // Handle Add 
            $(document).on('click', '#btnAdd', function(e){
                e.preventDefault();
                $('#titlemodal').text('Catat Stok Masuk');
                $('#loadForm').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#loadForm').load("{{ route('gudang.stok-masuk.create') }}");
                $('#obatmodal').modal('show');
            });

            // Handle Edit Button 
            $(document).on('click', '.btn-edit', function(e){
                e.preventDefault();
                var url = $(this).data('url');
                $('#titlemodal').text('Edit Stok Masuk');
                $('#loadForm').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#loadForm').load(url);
                $('#obatmodal').modal('show');
            });

            // Handle Delete 
            $(document).on('click', '.btn-delete', function(e){
                e.preventDefault();
                var form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Hapus Riwayat Stok?',
                    text: "Stok obat pada master data akan otomatis disesuaikan. Lanjutkan?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn btn-danger me-3',
                        cancelButton: 'btn btn-label-secondary'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
