@extends('layouts.app')
@section('title', 'Buat Retur Pembelian')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Retur Pembelian</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('gudang.retur-pembelian.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="supplier_id">Supplier <span class="text-danger">*</span></label>
                    <select id="supplier_id" name="supplier_id" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="tanggal_retur">Tanggal Retur <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal_retur" name="tanggal_retur" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="keterangan">Keterangan Tambahan</label>
                    <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="Contoh: Barang rusak saat diterima">
                </div>
            </div>

            <hr class="my-4">
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Daftar Barang Diretur</h6>
                <button type="button" class="btn btn-sm btn-primary" id="btnTambahBarang">
                    <i class="ti ti-plus me-1"></i> Tambah Barang
                </button>
            </div>

            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="tableBarangRetur">
                    <thead class="bg-light">
                        <tr>
                            <th>Pilih Batch Stok Masuk</th>
                            <th style="width: 150px;">Jumlah Retur</th>
                            <th>Alasan</th>
                            <th style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyBarangRetur">
                        <!-- Baris barang ditambahkan via JS -->
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <a href="{{ route('gudang.retur-pembelian.index') }}" class="btn btn-label-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan Retur</button>
            </div>
        </form>
    </div>
</div>

<!-- Template Row (Hidden) -->
<table style="display: none;">
    <tbody id="rowTemplate">
        <tr class="item-row">
            <td>
                <select name="stok_masuk_id[]" class="form-select select-stok-masuk" required>
                    <option value="">-- Pilih Batch Stok --</option>
                    @foreach ($stok_masuks as $sm)
                        <option value="{{ $sm->id }}" data-supplier="{{ $sm->supplier_id }}" data-max="{{ $sm->sisa_stok }}" style="display:none;">
                            {{ $sm->batch_number }} - {{ $sm->obat ? $sm->obat->nama_obat : 'Obat Terhapus' }} (Sisa: {{ $sm->sisa_stok }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="jumlah_retur[]" class="form-control input-qty" min="1" required placeholder="0">
                <small class="text-danger error-qty" style="display:none;">Melebihi sisa!</small>
            </td>
            <td>
                <input type="text" name="alasan_retur[]" class="form-control" required placeholder="Alasan...">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-icon btn-danger btn-remove-row"><i class="ti ti-trash"></i></button>
            </td>
        </tr>
    </tbody>
</table>

@endsection

@push('myscript')
<script>
    $(function(){
        function filterStokMasuk() {
            let supplier_id = $('#supplier_id').val();
            
            // Tampilkan opsi stok_masuk yang sesuai supplier, sembunyikan yang lain
            $('.select-stok-masuk option').each(function() {
                if ($(this).val() === "") {
                    $(this).show(); // Opsi kosong selalu tampil
                } else if ($(this).data('supplier') == supplier_id) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            
            // Reset dropdown yang sedang terpilih jika suppliernya beda
            $('.select-stok-masuk').each(function() {
                let selectedOption = $(this).find('option:selected');
                if (selectedOption.val() !== "" && selectedOption.data('supplier') != supplier_id) {
                    $(this).val("");
                }
            });
        }

        $('#supplier_id').on('change', function() {
            filterStokMasuk();
        });

        $('#btnTambahBarang').on('click', function(){
            let newRow = $('#rowTemplate').html();
            $('#tbodyBarangRetur').append(newRow);
            filterStokMasuk();
        });

        // Hapus baris
        $(document).on('click', '.btn-remove-row', function(){
            $(this).closest('tr').remove();
        });

        // Validasi max qty
        $(document).on('input', '.input-qty', function(){
            let row = $(this).closest('tr');
            let select = row.find('.select-stok-masuk');
            let max = parseInt(select.find('option:selected').data('max'));
            let val = parseInt($(this).val());
            let err = row.find('.error-qty');

            if (val > max) {
                err.show();
                $('#btnSimpan').prop('disabled', true);
            } else {
                err.hide();
                // Cek semua qty
                let anyError = false;
                $('.input-qty').each(function(){
                    let r = $(this).closest('tr');
                    let m = parseInt(r.find('.select-stok-masuk option:selected').data('max'));
                    let v = parseInt($(this).val());
                    if (v > m) {
                        anyError = true;
                    }
                });
                $('#btnSimpan').prop('disabled', anyError);
            }
        });

        $(document).on('change', '.select-stok-masuk', function(){
            $(this).closest('tr').find('.input-qty').trigger('input');
        });

        $('#btnTambahBarang').trigger('click');
    });
</script>
@endpush
