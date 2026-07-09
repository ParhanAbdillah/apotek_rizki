@extends('layouts.app')
@section('title', 'Manajemen Supplier')

@section('content')
    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table class="table border-top" id="suppliersTable">
                <thead>
                    <tr>
                        <th style="width: 45px;">#</th>
                        <th>Nama Supplier</th>
                        <th>No Telepon</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th style="width: 120px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $s)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td><span class="fw-semibold">{{ $s->nama_supplier }}</span></td>
                            <td>{{ $s->no_telepon ?? '-' }}</td>
                            <td>{{ $s->email ?? '-' }}</td>
                            <td>{{ Str::limit($s->alamat ?? '-', 30) }}</td>
                            <td class="text-center aksi-col">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <a href="#" class="btn btn-sm btn-icon btn-label-primary btn-edit" data-url="{{ route('gudang.supplier.edit', $s->id) }}" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('gudang.supplier.destroy', $s->id) }}" method="POST" class="d-inline-block m-0">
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
    <div class="modal fade" id="suppliermodal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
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
            var dt = $('#suppliersTable').DataTable({
                dom: '<"card-header flex-column flex-md-row p-3 d-flex justify-content-between align-items-center"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row mx-2"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [
                    {
                        text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Supplier</span>',
                        className: 'create-new btn btn-primary waves-effect waves-light',
                        attr: { 'id': 'btnAdd' }
                    }
                ],
                language: {
                    search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data', infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok ditemukan',
                    paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
                }
            });
            
            $('div.head-label').html('<h5 class="card-title mb-0">Daftar Supplier</h5>');

            $(document).on('click', '#btnAdd', function(e){
                e.preventDefault();
                $('#titlemodal').text('Tambah Supplier Baru');
                $('#loadForm').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#loadForm').load("{{ route('gudang.supplier.create') }}");
                $('#suppliermodal').modal('show');
            });

            $(document).on('click', '.btn-edit', function(e){
                e.preventDefault();
                var url = $(this).data('url');
                $('#titlemodal').text('Edit Data Supplier');
                $('#loadForm').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#loadForm').load(url);
                $('#suppliermodal').modal('show');
            });

            $(document).on('click', '.btn-delete', function(e){
                e.preventDefault();
                var form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data supplier yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-label-secondary' },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
@endpush
