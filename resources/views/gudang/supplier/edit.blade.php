<form action="{{ route('gudang.supplier.update', $supplier->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-12 mb-3">
            <label for="nama_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
            <input type="text" id="nama_supplier" name="nama_supplier" class="form-control" value="{{ $supplier->nama_supplier }}" required>
        </div>
        <div class="col-12 mb-3">
            <label for="no_telepon" class="form-label">No. Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" class="form-control" value="{{ $supplier->no_telepon }}">
        </div>
        <div class="col-12 mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ $supplier->email }}">
        </div>
        <div class="col-12 mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="3">{{ $supplier->alamat }}</textarea>
        </div>
    </div>
    <div class="mt-3 text-end">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
