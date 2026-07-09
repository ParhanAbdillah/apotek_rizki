@extends('layouts.app')
@section('title', 'Inventory Obat')

@push('style')
<style>
    /* Tabel inventori: compact, bersih, tidak overflow */
    #obatsTable th {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        white-space: nowrap;
        vertical-align: middle;
    }
    #obatsTable td {
        vertical-align: middle;
        font-size: 0.875rem;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    /* Badge stok yang lebih ramping */
    #obatsTable .stok-badge {
        font-size: 0.78rem;
        padding: 0.3rem 0.65rem;
        border-radius: 20px;
        font-weight: 600;
        white-space: nowrap;
    }
    /* Harga tidak melipat */
    #obatsTable .harga-col {
        white-space: nowrap;
        font-weight: 500;
    }
    /* Aksi tombol horizontal */
    #obatsTable .aksi-col {
        white-space: nowrap;
    }
</style>
@endpush

@section('content')

    <div class="card">
        <div class="card-datatable table-responsive pt-0">
            <table class="table border-top" id="obatsTable">
                <thead>
                    <tr>
                        <th style="width: 45px;">#</th>
                        <th style="min-width: 130px;">Barcode/SKU</th>
                        <th style="min-width: 150px;">Nama Obat</th>
                        <th style="min-width: 110px;">Kategori</th>
                        <th style="min-width: 120px; text-align: center;">Total Stok</th>
                        <th style="min-width: 110px;">Harga Jual</th>
                        <th style="width: 120px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obats as $m)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <span class="text-muted" style="font-size:0.875rem;">
                                    {{ $m->barcode_sku }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold text-heading" style="font-size:0.875rem;">{{ $m->nama_obat }}</span>
                                @if($m->nama_generik)
                                    <br><small class="text-muted">{{ $m->nama_generik }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($m->category)
                                    <span>{{ $m->category->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($m->stok <= 0)
                                    <span class="text-danger fw-semibold">Habis</span>
                                @elseif ($m->stok <= $m->batas_stok_minimum)
                                    <span class="text-warning fw-semibold">{{ $m->stok }} {{ $m->satuan_kemasan }}</span>
                                @else
                                    <span>{{ $m->stok }} {{ $m->satuan_kemasan }}</span>
                                @endif
                            </td>
                            <td class="harga-col">
                                Rp {{ number_format($m->harga_jual_umum, 0, ',', '.') }} <small class="text-muted">/{{ $m->satuan_kemasan }}</small>
                            </td>
                            <td class="text-center aksi-col">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <a href="#" class="btn btn-sm btn-icon btn-label-primary btn-edit" data-url="{{ route('medicines.edit', $m->id, false) }}" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('medicines.destroy', $m->id) }}" method="POST" class="d-inline-block m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete" title="Hapus">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data obat.</td>
                        </tr>
                    @endforelse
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
            var dt = $('#obatsTable').DataTable({
                dom: '<"card-header flex-column flex-md-row p-3 d-flex justify-content-between align-items-center"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row mx-2"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [
                    {
                        text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Obat</span>',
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
            $('div.head-label').html('<h5 class="card-title mb-0">Daftar Stok & Inventory Obat</h5>');

            // Handle Add 
            $(document).on('click', '#btnAdd', function(e){
                e.preventDefault();
                $('#titlemodal').text('Tambah Obat Baru');
                $('#loadForm').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#loadForm').load("{{ route('medicines.create', [], false) }}");
                $('#obatmodal').modal('show');
            });

            // Handle Edit Button 
            $(document).on('click', '.btn-edit', function(e){
                e.preventDefault();
                var url = $(this).data('url');
                $('#titlemodal').text('Edit Data Obat');
                $('#loadForm').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                $('#loadForm').load(url);
                $('#obatmodal').modal('show');
            });

            // Handle Delete 
            $(document).on('click', '.btn-delete', function(e){
                e.preventDefault();
                var form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data obat yang dihapus tidak dapat dikembalikan!",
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
