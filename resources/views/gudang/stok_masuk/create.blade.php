<form action="{{ route('gudang.stok-masuk.store') }}" method="POST">
    @csrf
    <div class="row">
        <!-- Obat -->
        <div class="col-md-6 mb-3">
            <label class="form-label" for="obat_id">Obat <span class="text-danger">*</span></label>
            <select id="obat_id" name="obat_id" class="form-select select2" required>
                <option value="">-- Pilih Obat --</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->id }}">{{ $obat->nama_obat }} ({{ $obat->barcode_sku }})</option>
                @endforeach
            </select>
        </div>
        <!-- Supplier -->
        <div class="col-md-6 mb-3">
            <label class="form-label" for="supplier_id">Supplier</label>
            <select id="supplier_id" name="supplier_id" class="form-select select2">
                <option value="">-- Pilih Supplier --</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <style>
        .form-control:focus, .form-select:focus {
            border-color: #0c8a8a !important;
            box-shadow: 0 0 0 0.25rem rgba(12, 138, 138, 0.25) !important;
        }
    </style>
    <div class="row">
        <!-- Batch Number -->
        <div class="col-md-6 mb-3">
            <label class="form-label" for="batch_number">No. Batch (Opsional)</label>
            <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="ti ti-barcode"></i></span>
                <input type="text" id="batch_number" name="batch_number" class="form-control" placeholder="Contoh: BCH-XXXXX" />
            </div>
        </div>
        
        <!-- Tanggal Kadaluwarsa -->
        <div class="col-md-6 mb-3">
            <label class="form-label" for="tanggal_kadaluwarsa">Tanggal Kadaluwarsa (Expired) <span class="text-danger">*</span></label>
            <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                <input type="date" id="tanggal_kadaluwarsa" name="tanggal_kadaluwarsa" class="form-control" required />
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Jumlah Masuk -->
        <div class="col-md-6 mb-3">
            <label class="form-label" for="jumlah_masuk">Jumlah Masuk <span class="text-danger">*</span></label>
            <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="ti ti-box"></i></span>
                <input type="number" id="jumlah_masuk" name="jumlah_masuk" class="form-control" placeholder="0" min="1" required style="flex: 2;"/>
                <select id="satuan_id" name="satuan_id" class="form-select" style="flex: 1;">
                    <option value="">(Satuan Dasar)</option>
                </select>
            </div>
            <small class="text-muted">Pilih satuan (misal Box). Jumlah otomatis terkonversi.</small>
        </div>

        <!-- Harga Beli / Modal -->
        <div class="col-md-6 mb-3">
            <label class="form-label" for="harga_beli">Harga Beli (Per Satuan Dasar) <span class="text-danger">*</span></label>
            <div class="input-group input-group-merge">
                <span class="input-group-text">Rp</span>
                <input type="number" id="harga_beli" name="harga_beli" class="form-control" placeholder="0" min="0" required />
            </div>
            <small class="text-muted">Masukkan harga modal per satuan dasar obat.</small>
        </div>
    </div>

    <div class="text-end pt-3">
        <button type="button" class="btn btn-label-secondary me-2" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Stok Masuk</button>
    </div>
</form>

<script>
    window.obatDataStok = {!! json_encode($obats->mapWithKeys(function($o) {
        return [$o->id => [
            'satuan_dasar' => $o->satuan_kemasan,
            'satuan_alternatif' => $o->satuan_obats
        ]];
    })) !!};

    $(function() {
        if ($('.select2').length) {
            $('.select2').select2({
                dropdownParent: $('#obatmodal')
            });
        }

        $('#obat_id').off('change').on('change', function() {
            const val = $(this).val();
            const selectSatuan = $('#satuan_id');
            selectSatuan.empty();
            
            if (val && window.obatDataStok[val]) {
                const data = window.obatDataStok[val];
                selectSatuan.append(new Option(data.satuan_dasar + ' (Satuan Dasar)', ''));
                
                if (data.satuan_alternatif && data.satuan_alternatif.length > 0) {
                    data.satuan_alternatif.forEach(function(satuan) {
                        selectSatuan.append(new Option(satuan.nama_satuan + ' (Isi ' + satuan.nilai_konversi + ')', satuan.id));
                    });
                }
            } else {
                selectSatuan.append(new Option('(Satuan Dasar)', ''));
            }
        });
        
        $('#obat_id').trigger('change');
    });
</script>
