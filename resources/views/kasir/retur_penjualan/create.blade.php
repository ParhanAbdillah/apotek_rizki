@extends('layouts.app')
@section('title', 'Proses Retur Penjualan')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Cari Invoice Penjualan</h5>
    </div>
    <div class="card-body">
        <div class="input-group">
            <input type="text" id="nomor_invoice" class="form-control" placeholder="Masukkan Nomor Invoice (misal: INV-20231010-0001)">
            <button class="btn btn-primary" type="button" id="btnCari"><i class="ti ti-search me-1"></i> Cari Invoice</button>
        </div>
        <small class="text-muted mt-2 d-block">Pastikan nomor invoice sesuai dengan struk pembelian pelanggan.</small>
    </div>
</div>

<div class="card" id="returFormCard" style="display: none;">
    <div class="card-header bg-label-primary">
        <h5 class="mb-0 text-primary">Form Retur Penjualan</h5>
    </div>
    <div class="card-body pt-3">
        <form action="{{ route('kasir.retur-penjualan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="penjualan_id" id="penjualan_id">

            <div class="mb-3">
                <label class="form-label fw-bold">Detail Penjualan:</label>
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Obat</th>
                                <th>Satuan Jual</th>
                                <th>Harga/Base Unit</th>
                                <th>Qty Beli (Base)</th>
                                <th>Qty Retur (Base)</th>
                                <th>Kondisi Barang</th>
                                <th>Alasan</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyDetail">
                            <!-- Injected via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="keterangan">Keterangan Tambahan</label>
                <textarea id="keterangan" name="keterangan" class="form-control" rows="2" placeholder="Catatan opsional mengenai retur ini"></textarea>
            </div>

            <div class="text-end">
                <a href="{{ route('kasir.retur-penjualan.index') }}" class="btn btn-label-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary" id="btnProses">Proses Retur & Hitung Refund</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function(){
        $('#btnCari').click(function(){
            let noInv = $('#nomor_invoice').val();
            if(!noInv) return;

            $.ajax({
                url: "{{ route('kasir.retur-penjualan.search') }}",
                data: { nomor_invoice: noInv },
                success: function(res) {
                    if(res.status == 'success') {
                        let data = res.data;
                        $('#penjualan_id').val(data.id);
                        let tbody = $('#tbodyDetail');
                        tbody.empty();

                        data.detail_penjualans.forEach(function(dp) {
                            let hargaBase = dp.subtotal / dp.jumlah_beli;
                            tbody.append(`
                                <tr>
                                    <td class="text-start">
                                        <input type="hidden" name="detail_penjualan_id[]" value="${dp.id}">
                                        <strong>${dp.obat ? dp.obat.nama_obat : 'Obat Terhapus'}</strong>
                                    </td>
                                    <td>${dp.satuan_jual || 'Satuan Dasar'}</td>
                                    <td>Rp ${new Intl.NumberFormat('id-ID').format(hargaBase)}</td>
                                    <td>${dp.jumlah_beli}</td>
                                    <td>
                                        <input type="number" name="jumlah_retur[]" class="form-control form-control-sm text-center" value="0" min="0" max="${dp.jumlah_beli}">
                                    </td>
                                    <td>
                                        <select name="status_barang[]" class="form-select form-select-sm">
                                            <option value="rusak">Rusak / Dibuang</option>
                                            <option value="siap_jual">Bagus (Kembali ke Stok)</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="alasan_retur[]" class="form-control form-control-sm" placeholder="Alasan...">
                                    </td>
                                </tr>
                            `);
                        });

                        $('#returFormCard').slideDown();
                    } else {
                        Swal.fire('Oops!', res.message, 'error');
                        $('#returFormCard').slideUp();
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
                }
            });
        });
        $('#btnProses').click(function(e){
            let totalQty = 0;
            $('input[name="jumlah_retur[]"]').each(function(){
                totalQty += parseInt($(this).val()) || 0;
            });
            if(totalQty <= 0) {
                e.preventDefault();
                Swal.fire('Perhatian', 'Mohon isi Qty Retur minimal 1 pada salah satu barang.', 'warning');
            }
        });
    });
</script>
@endpush
