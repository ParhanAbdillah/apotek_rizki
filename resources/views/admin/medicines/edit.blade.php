@if(!request()->ajax())
    @extends('layouts.app')
    @section('content')
    <div class="card">
        <div class="card-body">
@endif

<form action="{{ route('medicines.update', $obat->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <!-- Informasi Dasar Obat -->
    <h6 class="fw-bold mb-3">Informasi Dasar Obat</h6>
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Barcode / SKU <span class="text-danger">*</span></label>
            <input type="text" name="barcode_sku" class="form-control" placeholder="Scan Barcode atau ketik SKU" required value="{{ $obat->barcode_sku }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Kategori Obat <span class="text-danger">*</span></label>
            <select name="categories_id" class="form-select select2" required>
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}" {{ $obat->categories_id == $kategori->id ? 'selected' : '' }}>{{ $kategori->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
            <input type="text" name="nama_obat" class="form-control" placeholder="Contoh: Paracetamol 500mg" required value="{{ $obat->nama_obat }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Nama Generik / Kandungan</label>
            <input type="text" name="nama_generik" class="form-control" placeholder="Opsional" value="{{ $obat->nama_generik }}">
        </div>
    </div>

    <!-- Pengaturan Satuan & Harga Jual Dasar -->
    <hr class="mb-4">
    <h6 class="fw-bold mb-3">Pengaturan Satuan & Harga Jual Dasar</h6>
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Satuan Dasar <span class="text-danger">*</span></label>
            <input type="text" name="satuan_kemasan" class="form-control" placeholder="Contoh: Tablet, Kapsul, Botol" required value="{{ $obat->satuan_kemasan }}">
            <small class="text-muted d-block mt-1">Satuan terkecil yang dijual.</small>
        </div>
        <div class="col-md-4">
            <label class="form-label">Harga Jual Umum <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="harga_jual_umum" class="form-control" min="0" required value="{{ $obat->harga_jual_umum }}">
            </div>
            <small class="text-muted d-block mt-1">Harga jual per satuan dasar.</small>
        </div>
        <div class="col-md-4">
            <label class="form-label">Harga Jual Medis <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="harga_jual_medis" class="form-control" min="0" required value="{{ $obat->harga_jual_medis }}">
            </div>
            <small class="text-muted d-block mt-1">Harga jual khusus (misal: Dokter/Resep).</small>
        </div>
    </div>

    <!-- Multi-Satuan (Konversi) -->
    <hr class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Multi-Satuan (Konversi) Opsional</h6>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahSatuanEdit">
            <i class="ti ti-plus me-1"></i> Tambah Satuan
        </button>
    </div>
    <div class="alert alert-info py-2" role="alert" style="font-size: 0.85rem;">
        Tambahkan jika obat ini juga dijual dalam kemasan besar (misal: Strip atau Box). Sistem kasir otomatis menghitung harganya dari Harga Satuan Dasar.
    </div>

    <div id="satuanContainerEdit">
        @foreach($obat->satuan_obats as $index => $satuan)
        <div class="row align-items-center mb-2 satuan-row">
            <div class="col-md-5">
                <input type="text" name="satuan_alternatif[{{ $index }}][nama_satuan]" class="form-control form-control-sm" placeholder="Nama Satuan (Misal: Strip)" required value="{{ $satuan->nama_satuan }}">
            </div>
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Isi</span>
                    <input type="number" name="satuan_alternatif[{{ $index }}][nilai_konversi]" class="form-control" placeholder="Berapa Satuan Dasar?" min="2" required value="{{ $satuan->nilai_konversi }}">
                    <span class="input-group-text bg-light text-muted">Satuan Dasar</span>
                </div>
            </div>
            <div class="col-md-2 text-end">
                <button type="button" class="btn btn-sm btn-icon btn-outline-danger btn-hapus-satuan">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Peringatan Stok Minimum -->
    <hr class="mb-4">
    <div class="row mb-4">
        <div class="col-md-4">
            <label class="form-label">Batas Stok Minimum <span class="text-danger">*</span></label>
            <input type="number" name="batas_stok_minimum" class="form-control" value="{{ $obat->batas_stok_minimum }}" min="0" required>
            <small class="text-muted d-block mt-1">Notifikasi akan muncul jika stok di bawah batas ini.</small>
        </div>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-label-secondary me-2" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>

<script>
    $(document).ready(function() {
        if ($('.select2').length && typeof $.fn.select2 !== 'undefined') {
            $('.select2').select2({
                dropdownParent: $('#obatmodal')
            });
        }

        let counter = {{ $obat->satuan_obats->count() }};
        $('#btnTambahSatuanEdit').click(function() {
            let html = `
                <div class="row align-items-center mb-2 satuan-row">
                    <div class="col-md-5">
                        <input type="text" name="satuan_alternatif[${counter}][nama_satuan]" class="form-control form-control-sm" placeholder="Nama Satuan (Misal: Strip)" required>
                    </div>
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Isi</span>
                            <input type="number" name="satuan_alternatif[${counter}][nilai_konversi]" class="form-control" placeholder="Berapa Satuan Dasar?" min="2" required>
                            <span class="input-group-text bg-light text-muted">Satuan Dasar</span>
                        </div>
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-sm btn-icon btn-outline-danger btn-hapus-satuan">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#satuanContainerEdit').append(html);
            counter++;
        });

        $(document).on('click', '.btn-hapus-satuan', function() {
            $(this).closest('.satuan-row').remove();
        });
    });
</script>

@if(!request()->ajax())
        </div>
    </div>
    @endsection
@endif
