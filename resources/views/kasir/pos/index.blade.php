@extends('layouts.pos')
@section('title', 'Kasir')

@push('style')
<style>
    /* Styling khusus POS Redesign */
    :root {
        --teal-primary: #198074;
        --teal-light: #e5f2f0;
        --teal-hover: #146b60;
        --gray-light: #f5f6f8;
    }
    
    .pos-layout {
        display: flex;
        flex-direction: row;
        gap: 1.5rem;
    }
    .pos-left {
        flex: 1 1 65%;
    }
    .pos-right {
        flex: 1 1 35%;
    }
    
    .custom-card {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        border: 1px solid rgba(0,0,0,0.05);
        background: #fff;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .custom-card-header {
        padding: 1.25rem 1.5rem 0.5rem;
        font-weight: 700;
        font-size: 1.1rem;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .custom-card-body {
        padding: 1.5rem;
    }

    /* Input Scanner & Search */
    .input-scanner, .input-search {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }
    /* Fix Input Group Focus */
    .input-group:focus-within {
        box-shadow: 0 0 0 0.2rem rgba(25, 128, 116, 0.25);
        border-radius: 8px;
    }
    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control {
        border-color: var(--teal-primary) !important;
    }
    .input-group .form-control:focus {
        box-shadow: none !important;
    }
    .btn-scanner {
        background-color: var(--teal-primary);
        color: white;
        font-weight: 600;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
    }
    .btn-scanner:hover {
        background-color: var(--teal-hover);
        color: white;
    }

    /* Product Grid */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }
    .product-card {
        border: 1px solid #eaebec;
        border-radius: 10px;
        padding: 1rem;
        background: white;
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
    }
    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        border-color: var(--teal-light);
    }
    .badge-kategori {
        font-size: 0.65rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-weight: 700;
        width: fit-content;
        margin-bottom: 0.75rem;
    }
    .badge-keras { background: #fee2e2; color: #dc2626; }
    .badge-bebas { background: #dcfce7; color: #16a34a; }
    
    .product-title {
        font-weight: 700;
        font-size: 1rem;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    .product-subtitle {
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
        min-height: 2.25em; /* 2 lines max roughly */
    }
    .product-stock {
        font-size: 0.75rem;
        color: var(--teal-primary);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .product-price {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--teal-primary);
        margin-bottom: 1rem;
    }
    .btn-add-product {
        background: var(--teal-light);
        color: var(--teal-primary);
        font-weight: 700;
        border: none;
        border-radius: 6px;
        padding: 0.5rem;
        width: 100%;
        margin-top: auto;
        transition: all 0.2s;
    }
    .btn-add-product:hover {
        background: var(--teal-primary);
        color: white;
    }

    /* Mode Harga Toggle */
    .mode-harga-container {
        display: flex;
        gap: 1rem;
    }
    .mode-btn {
        flex: 1;
        border: 2px solid #eaebec;
        background: var(--gray-light);
        border-radius: 10px;
        padding: 1.25rem 0.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 700;
        color: #4b5563;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }
    .mode-btn i { font-size: 1.75rem; }
    .mode-btn.active {
        background: var(--teal-primary);
        border-color: var(--teal-primary);
        color: white;
        box-shadow: 0 4px 10px rgba(25, 128, 116, 0.3);
    }

    /* Keranjang */
    .empty-cart {
        background: var(--gray-light);
        border-radius: 8px;
        padding: 3rem 1.5rem;
        text-align: center;
        color: #6b7280;
    }
    .empty-cart i {
        font-size: 2.5rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }
    
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px dashed #e5e7eb;
    }
    .cart-item-info { flex: 1; }
    .cart-item-title { font-weight: 600; font-size: 0.9rem; color: #374151; }
    .cart-item-price { font-size: 0.8rem; color: var(--teal-primary); font-weight: 600; }
    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .cart-qty {
        width: 50px;
        text-align: center;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 0.25rem;
    }
    .btn-remove {
        color: #ef4444;
        background: #fee2e2;
        border: none;
        border-radius: 4px;
        padding: 0.25rem 0.5rem;
        cursor: pointer;
    }

    .payment-summary {
        background: var(--gray-light);
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }
    .total-display-sm {
        font-size: 2rem;
        font-weight: 800;
        color: var(--teal-primary);
        text-align: right;
    }
    
    @media (max-width: 991.98px) {
        .pos-layout { flex-direction: column; }
    }
</style>
@endpush

@section('content')

@if(session('cetak_struk'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let strukUrl = "{{ route('kasir.pos.struk', session('cetak_struk')) }}";
            let printWindow = window.open(strukUrl, '_blank', 'width=400,height=600');
            if (printWindow) {
                printWindow.focus();
            } else {
                alert('Tolong izinkan pop-up blocker untuk mencetak struk.');
            }
        });
    </script>
@endif

<div class="pos-layout">
    
    <!-- Sisi Kiri: Pemindai & Pencarian -->
    <div class="pos-left">
        <!-- 1. Pemindai Barcode -->
        <div class="custom-card">
            <div class="custom-card-header">
                <i class="ti ti-barcode" style="color: var(--teal-primary); font-size: 1.5rem;"></i> Pemindai Barcode
            </div>
            <div class="custom-card-body pt-3">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0"><i class="ti ti-barcode text-muted"></i></span>
                    <input type="text" id="barcodeScanner" class="form-control input-scanner border-start-0" placeholder="Pindai atau ketik barcode obat..." autocomplete="off" autofocus>
                    <button class="btn btn-scanner" type="button" id="btnScan"><i class="ti ti-search me-1"></i> Pindai</button>
                    <button class="btn btn-outline-primary ms-2" type="button" data-bs-toggle="modal" data-bs-target="#cameraModal" style="border-radius: 8px;" title="Scan Barcode via Kamera"><i class="ti ti-camera"></i></button>
                </div>
            </div>
        </div>

        <!-- 2. Cari Produk Obat -->
        <div class="custom-card">
            <div class="custom-card-header">
                <i class="ti ti-search" style="color: var(--teal-primary); font-size: 1.5rem;"></i> Cari Produk Obat
            </div>
            <div class="custom-card-body pt-3">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" id="searchObat" class="form-control input-search border-start-0" placeholder="Ketik nama obat, nama generik, atau kategori..." autocomplete="off">
                </div>

                <!-- Grid Hasil -->
                <div class="product-grid" id="productGrid">
                    <!-- Produk muncul disini -->
                </div>
                <div id="searchLoading" class="text-center py-4 text-muted" style="display:none;">
                    <div class="spinner-border text-primary spinner-border-sm mb-2" role="status"></div><br>Mencari produk...
                </div>
                <div id="searchEmpty" class="text-center py-4 text-muted" style="display:none;">
                    Tidak ada produk yang cocok atau stok habis.
                </div>
            </div>
        </div>
    </div>

    <!-- Sisi Kanan: Mode Harga & Keranjang -->
    <div class="pos-right">
        <!-- Mode Harga -->
        <div class="custom-card">
            <div class="custom-card-header">
                <i class="ti ti-cash" style="color: #f59e0b; font-size: 1.5rem;"></i> Mode Harga
            </div>
            <div class="custom-card-body pt-3">
                <div class="mode-harga-container">
                    <div class="mode-btn active" id="modeUmum" data-mode="Umum">
                        <i class="ti ti-users"></i>
                        Pelanggan Umum
                    </div>
                    <div class="mode-btn" id="modeMedis" data-mode="Medis">
                        <i class="ti ti-building-hospital"></i>
                        Instansi Medis
                    </div>
                </div>
            </div>
        </div>

        <!-- Keranjang Belanja -->
        <div class="custom-card">
            <div class="custom-card-header">
                <i class="ti ti-shopping-cart" style="color: #64748b; font-size: 1.5rem;"></i> Keranjang Belanja (<span id="cartCount">0</span> item)
            </div>
            <div class="custom-card-body pt-3">
                
                <!-- State Kosong -->
                <div class="empty-cart" id="emptyCart">
                    <i class="ti ti-shopping-cart"></i>
                    <h5 class="text-muted fw-bold mb-1">Keranjang Kosong</h5>
                    <small>Scan barcode atau cari obat untuk mulai transaksi</small>
                </div>

                <!-- Isi Keranjang -->
                <div id="filledCart" style="display:none;">
                    <div id="cartItemsList" style="max-height: 250px; overflow-y: auto; padding-right: 5px; margin-bottom: 1rem;">
                        <!-- Items -->
                    </div>

                    <!-- Formulir Pembayaran Utama (Hidden) -->
                    <form action="{{ route('kasir.pos.checkout') }}" method="POST" id="checkoutForm" style="display:none;">
                        @csrf
                        <input type="hidden" name="cart" id="cartData">
                        <input type="hidden" name="tipe_pasien" id="tipe_pasien_input" value="Umum">
                        <input type="hidden" name="metode_pembayaran" id="metode_pembayaran_input" value="Cash">
                        <input type="hidden" name="total_harga" id="total_harga" value="0">
                        <input type="hidden" name="nominal_bayar" id="nominal_bayar" value="0">
                        <input type="hidden" name="kembalian" id="kembalian" value="0">
                        <input type="hidden" name="nama_pasien" id="input_hidden_nama_pasien" value="">
                        <input type="hidden" name="nama_dokter" id="input_hidden_nama_dokter" value="">
                    </form>

                    <div class="payment-summary">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Total Belanja</span>
                        </div>
                        <div class="total-display-sm mb-2" id="displayTotal">Rp 0</div>
                        
                        <div class="mb-2 mt-3 p-2 border rounded" style="background: white;">
                            <label class="form-label small fw-bold text-muted mb-1"><i class="ti ti-stethoscope me-1"></i>Informasi Resep (Opsional)</label>
                            <input type="text" id="ui_nama_pasien" class="form-control form-control-sm mb-2" placeholder="Nama Pasien">
                            <input type="text" id="ui_nama_dokter" class="form-control form-control-sm" placeholder="Nama Dokter">
                        </div>
                        
                        <div class="row g-2 mt-3">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-success w-100 py-3 fw-bold" style="border-width: 2px;" data-bs-toggle="modal" data-bs-target="#modalTunai">
                                    <i class="ti ti-cash fs-4 d-block mb-1"></i> TUNAI
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-primary w-100 py-3 fw-bold" style="border-width: 2px;" data-bs-toggle="modal" data-bs-target="#modalQRIS">
                                    <i class="ti ti-qrcode fs-4 d-block mb-1"></i> QRIS
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Kamera Scanner -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Scan Barcode (Kamera)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnCloseCamera"></button>
            </div>
            <div class="modal-body text-center p-0">
                <div id="reader" style="width: 100%; min-height: 300px;"></div>
            </div>
            <div class="modal-footer justify-content-center">
                <span class="text-muted small">Arahkan barcode obat ke kamera Anda.</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tunai -->
<div class="modal fade" id="modalTunai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Pembayaran Tunai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h6 class="text-muted mb-1">Total Tagihan</h6>
                <h3 class="text-success fw-bold mb-4" id="tunaiTotalTagihan">Rp 0</h3>
                
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Uang Diterima (Rp)</label>
                    <input type="number" id="inputUangTunai" class="form-control form-control-lg text-center fw-bold" min="0" placeholder="0">
                </div>
                
                <!-- Quick Money Buttons -->
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-quick-money" data-amount="pas">Uang Pas</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-quick-money" data-amount="20000">20k</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-quick-money" data-amount="50000">50k</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-quick-money" data-amount="100000">100k</button>
                </div>
                
                <div class="bg-light p-3 rounded mb-4 text-start">
                    <span class="text-muted d-block mb-1">Kembalian:</span>
                    <h4 class="text-danger fw-bold mb-0" id="tunaiKembalian">Rp 0</h4>
                </div>
                
                <button type="button" class="btn btn-success w-100 py-2 fw-bold" id="btnProsesTunai">
                    SELESAIKAN TRANSAKSI
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal QRIS -->
<div class="modal fade" id="modalQRIS" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Pembayaran QRIS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h6 class="text-muted mb-1">Total Tagihan</h6>
                <h3 class="text-primary fw-bold mb-3" id="qrisTotalTagihan">Rp 0</h3>
                
                <div class="p-3 bg-white border rounded mb-4 d-inline-block shadow-sm">
                    <!-- Dummy QRIS Icon -->
                    <i class="ti ti-qrcode text-dark" style="font-size: 8rem;"></i>
                </div>
                
                <p class="text-muted small mb-4">Silakan minta pelanggan memindai kode QR di atas menggunakan aplikasi e-Wallet atau m-Banking.</p>
                
                <button type="button" class="btn btn-primary w-100 py-2 fw-bold" id="btnProsesQRIS">
                    SAYA SUDAH TERIMA DANA
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Retur Penjualan -->
<div class="modal fade" id="modalReturPenjualan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Retur Penjualan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 fw-bold">Cari Invoice Penjualan</h6>
                    </div>
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" id="nomor_invoice_retur" class="form-control" placeholder="Masukkan Nomor Invoice (misal: INV-20231010-0001)">
                            <button class="btn btn-primary" type="button" id="btnCariRetur"><i class="ti ti-search me-1"></i> Cari Invoice</button>
                        </div>
                        <small class="text-muted mt-2 d-block">Pastikan nomor invoice sesuai dengan struk pembelian pelanggan.</small>
                    </div>
                </div>

                <div class="card shadow-sm border-0" id="returFormCard" style="display: none;">
                    <div class="card-header bg-label-primary">
                        <h6 class="mb-0 text-primary fw-bold">Form Retur Penjualan</h6>
                    </div>
                    <div class="card-body pt-3">
                        <form action="{{ route('kasir.retur-penjualan.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="penjualan_id" id="retur_penjualan_id">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Detail Penjualan:</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center table-sm">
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
                                        <tbody id="tbodyDetailRetur">
                                            <!-- Injected via AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="keterangan_retur">Keterangan Tambahan</label>
                                <textarea id="keterangan_retur" name="keterangan" class="form-control" rows="2" placeholder="Catatan opsional mengenai retur ini"></textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary" id="btnProsesRetur">Proses Retur & Hitung Refund</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('myscript')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    // Audio BEEP Scanner Base64
    const beepSound = new Audio("data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YU"+Array(200).join("a")+"..."); // Fallback beep
    // Note: Using a short oscillator for beep is better in JS to avoid long base64. 
    function playBeep() {
        try {
            let ctx = new (window.AudioContext || window.webkitAudioContext)();
            let osc = ctx.createOscillator();
            let gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type = "sine";
            osc.frequency.value = 800;
            gain.gain.setValueAtTime(0.1, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.00001, ctx.currentTime + 0.1);
            osc.start();
            osc.stop(ctx.currentTime + 0.1);
        } catch(e) { console.log("Audio not supported"); }
    }
    let cart = [];
    let currentTipePasien = 'Umum';

    $(document).ready(function() {
        
    

        // ==========================================
        // 1. TOGGLE MODE HARGA
        // ==========================================
        $('.mode-btn').click(function() {
            $('.mode-btn').removeClass('active');
            $(this).addClass('active');
            currentTipePasien = $(this).data('mode');
            $('#tipe_pasien_input').val(currentTipePasien);
            
            // Re-render pencarian & keranjang agar harga menyesuaikan
            let query = $('#searchObat').val();
            if(query.trim() !== '') {
                loadProducts(query, false);
            }
            renderCart();
        });

        // ==========================================
        // 2. PENCARIAN OBAT & BARCODE
        // ==========================================
        function loadProducts(query, isBarcode = false) {
            let $grid = $('#productGrid');
            $grid.empty();
            $('#searchLoading').show();
            $('#searchEmpty').hide();

            $.ajax({
                url: "{{ route('kasir.pos.search') }}",
                data: { q: query },
                success: function(res) {
                    $('#searchLoading').hide();
                    
                    if(res.length === 0) {
                        $('#searchEmpty').show();
                        if(isBarcode) {
                            Swal.fire({toast:true, position: 'top-end', icon: 'error', title: 'Barcode tidak ditemukan!', showConfirmButton: false, timer: 1500});
                        }
                    } else {
                        // Jika dari barcode dan hasil cuma 1, langsung add to cart
                        if (isBarcode && res.length === 1) {
                            addToCart(res[0]);
                            $('#barcodeScanner').val('').focus();
                            return;
                        }

                        res.forEach(item => {
                            let harga = currentTipePasien === 'Umum' ? item.harga_jual_umum : item.harga_jual_medis;
                            
                            // Tentukan warna badge kasar (asumsi kata 'bebas' hijau, lainnya merah)
                            let badgeClass = item.kategori.toLowerCase().includes('bebas') ? 'badge-bebas' : 'badge-keras';

                            $grid.append(`
                                <div class="product-card">
                                    <div class="badge-kategori ${badgeClass}">${item.kategori}</div>
                                    <div class="product-title">${item.nama_obat}</div>
                                    <div class="product-subtitle">${item.nama_generik || '-'}</div>
                                    <div class="product-stock">Stok: ${item.stok} unit</div>
                                    <div class="product-price">Rp ${formatRupiah(harga)}</div>
                                    <button class="btn-add-product" data-item='${JSON.stringify(item)}'>
                                        + Tambah
                                    </button>
                                </div>
                            `);
                        });
                    }
                },
                error: function() {
                    $('#searchLoading').hide();
                }
            });
        }

        // Live Search Input
        let searchTimer;
        $('#searchObat').on('keyup', function() {
            clearTimeout(searchTimer);
            let query = $(this).val();
            
            searchTimer = setTimeout(function() {
                loadProducts(query, false);
            }, 300);
        });

        // Barcode Scanner Input (Enter key)
        $('#barcodeScanner').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                let query = $(this).val();
                if(query) loadProducts(query, true);
            }
        });
        $('#btnScan').click(function() {
            let query = $('#barcodeScanner').val();
            if(query) loadProducts(query, true);
        });

        // ==========================================
        // 2.5. KAMERA SCANNER (HTML5-QRCode)
        // ==========================================
        let html5QrcodeScanner = null;

        $('#cameraModal').on('shown.bs.modal', function () {
            if (!html5QrcodeScanner) {
                html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader",
                    { fps: 10, qrbox: {width: 250, height: 150} },
                    false
                );
            }
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        });

        $('#cameraModal').on('hidden.bs.modal', function () {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear().catch(error => {
                    console.error("Failed to clear scanner. ", error);
                });
            }
        });

        function onScanSuccess(decodedText, decodedResult) {
            // Tutup Modal
            $('#cameraModal').modal('hide');
            // Isi input dan trigger loadProducts
            $('#barcodeScanner').val(decodedText);
            loadProducts(decodedText, true);
        }

        function onScanFailure(error) {
            // Abaikan error saat sedang mencari frame
        }

        // ==========================================
        // 3. TAMBAH KE KERANJANG
        // ==========================================
        $(document).on('click', '.btn-add-product', function(e) {
            e.preventDefault();
            let item = $(this).data('item');
            addToCart(item);
        });

        function addToCart(item) {
            playBeep(); // Bunyikan BEEP
            
            let existingItem = cart.find(i => i.id === item.id && i.satuan_id === "");
            if (existingItem) {
                if (existingItem.qty < item.stok) {
                    existingItem.qty++;
                } else {
                    Swal.fire({toast:true, position: 'top-end', icon: 'warning', title: 'Stok tidak mencukupi!', showConfirmButton: false, timer: 1500});
                }
            } else {
                cart.push({
                    id: item.id,
                    nama: item.nama_obat,
                    harga_umum: item.harga_jual_umum,
                    harga_medis: item.harga_jual_medis,
                    qty: 1,
                    max_stok_base: item.stok,
                    satuan_dasar: item.satuan_kemasan,
                    satuan_obats: item.satuan_obats,
                    satuan_id: "",
                    konversi: 1,
                    nama_satuan_jual: item.satuan_kemasan
                });
            }
            renderCart();
        }

        // ==========================================
        // 4. RENDER KERANJANG & KALKULASI
        // ==========================================
        function renderCart() {
            let $list = $('#cartItemsList');
            $list.empty();
            let total = 0;
            let totalQty = 0;
            
            if (cart.length === 0) {
                $('#emptyCart').show();
                $('#filledCart').hide();
                $('#cartCount').text('0');
                return;
            }
            
            $('#emptyCart').hide();
            $('#filledCart').show();
            
            cart.forEach((item, index) => {
                let hargaBase = currentTipePasien === 'Umum' ? item.harga_umum : item.harga_medis;
                let hargaAktif = hargaBase * item.konversi;
                
                // Jika pakai satuan konversi dan ada harga_jual khusus, gunakan itu
                if (item.satuan_id !== "") {
                    let selectedUnit = item.satuan_obats.find(s => s.id == item.satuan_id);
                    if (selectedUnit && selectedUnit.harga_jual && selectedUnit.harga_jual > 0) {
                        // Karena harga grosir mungkin berbeda untuk tipe umum/medis, 
                        // kita asumsikan harga_jual adalah default untuk satuan ini, 
                        // tapi karena requirement hanya minta 'dinamis dari harga_jual':
                        hargaAktif = parseInt(selectedUnit.harga_jual);
                    }
                }
                
                item.price = hargaAktif; 
                let subtotal = hargaAktif * item.qty;
                total += subtotal;
                totalQty += item.qty;
                
                let maxQtyInUnit = Math.floor(item.max_stok_base / item.konversi);

                // Build select options
                let selectHtml = `<select class="form-select form-select-sm cart-unit" data-index="${index}" style="width: auto; display: inline-block;">`;
                selectHtml += `<option value="" ${item.satuan_id === "" ? "selected" : ""}>${item.satuan_dasar} (Satuan Dasar)</option>`;
                if (item.satuan_obats && item.satuan_obats.length > 0) {
                    item.satuan_obats.forEach(s => {
                        let isSelected = item.satuan_id == s.id ? "selected" : "";
                        selectHtml += `<option value="${s.id}" data-konversi="${s.nilai_konversi}" data-name="${s.nama_satuan}" ${isSelected}>${s.nama_satuan} (Isi ${s.nilai_konversi})</option>`;
                    });
                }
                selectHtml += `</select>`;
                
                $list.append(`
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-title">${item.nama}</div>
                            <div class="cart-item-price">Rp ${formatRupiah(hargaAktif)} <span class="text-muted fw-normal">/ unit</span></div>
                            <div class="mt-1">${selectHtml}</div>
                        </div>
                        <div class="cart-item-actions">
                            <input type="number" class="cart-qty qty-change" data-index="${index}" value="${item.qty}" min="1" max="${maxQtyInUnit}">
                            <button class="btn-remove" data-index="${index}"><i class="ti ti-x"></i></button>
                        </div>
                    </div>
                `);
            });
            
            $('#cartCount').text(totalQty);
            updateTotal(total);
        }

        function updateTotal(total) {
            $('#total_harga').val(total);
            $('#displayTotal').text('Rp ' + formatRupiah(total));
            // Update modal displays
            $('#tunaiTotalTagihan').text('Rp ' + formatRupiah(total));
            $('#qrisTotalTagihan').text('Rp ' + formatRupiah(total));
            
            $('#inputUangTunai').val('');
            $('#tunaiKembalian').text('Rp 0');
        }

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        // ==========================================
        // 5. EVENT LISTENER KERANJANG & MODAL BAYAR
        // ==========================================
        
        // Ubah Satuan
        $(document).on('change', '.cart-unit', function() {
            let index = $(this).data('index');
            let option = $(this).find('option:selected');
            
            cart[index].satuan_id = $(this).val();
            cart[index].konversi = $(this).val() ? parseInt(option.data('konversi')) : 1;
            cart[index].nama_satuan_jual = $(this).val() ? option.data('name') : cart[index].satuan_dasar;
            
            let maxQtyInUnit = Math.floor(cart[index].max_stok_base / cart[index].konversi);
            if(cart[index].qty > maxQtyInUnit) {
                cart[index].qty = maxQtyInUnit;
                if(maxQtyInUnit == 0) {
                    Swal.fire({toast:true, position: 'top-end', icon: 'error', title: 'Sisa stok tidak mencukupi untuk 1 satuan ini!', showConfirmButton: false, timer: 2000});
                    cart.splice(index, 1);
                }
            }
            renderCart();
        });

        // Ubah Qty langsung dari input
        $(document).on('change keyup', '.qty-change', function() {
            let index = $(this).data('index');
            let newQty = parseInt($(this).val()) || 1;
            let maxStok = Math.floor(cart[index].max_stok_base / cart[index].konversi);
            
            if (newQty > maxStok) {
                Swal.fire({toast:true, position: 'top-end', icon: 'warning', title: 'Melebihi stok!', showConfirmButton: false, timer: 1500});
                newQty = maxStok;
            } else if (newQty < 1) {
                newQty = 1;
            }
            
            cart[index].qty = newQty;
            renderCart();
        });

        // Hapus item dari keranjang
        $(document).on('click', '.btn-remove', function(e) {
            e.preventDefault();
            let index = $(this).data('index');
            cart.splice(index, 1);
            renderCart();
        });

        // ==========================================
        // 6. LOGIKA PEMBAYARAN TUNAI
        // ==========================================
        
        // Modal Tunai Shown (Autofocus input)
        $('#modalTunai').on('shown.bs.modal', function () {
            $('#inputUangTunai').focus();
        });

        // Hitung Kembalian Live
        $('#inputUangTunai').on('keyup change', function() {
            let bayar = parseInt($(this).val()) || 0;
            let total = parseInt($('#total_harga').val()) || 0;
            let kembalian = bayar - total;
            
            if (kembalian < 0) kembalian = 0;
            
            $('#tunaiKembalian').text('Rp ' + formatRupiah(kembalian));
        });

        // Quick Money Buttons
        $('.btn-quick-money').click(function() {
            let val = $(this).data('amount');
            let total = parseInt($('#total_harga').val()) || 0;
            
            if (val === 'pas') {
                $('#inputUangTunai').val(total).trigger('change');
            } else {
                $('#inputUangTunai').val(val).trigger('change');
            }
        });

        // Proses Tunai
        $('#btnProsesTunai').click(function() {
            let total = parseInt($('#total_harga').val()) || 0;
            let bayar = parseInt($('#inputUangTunai').val()) || 0;
            
            if (bayar < total) {
                Swal.fire('Uang Kurang!', 'Nominal uang tunai kurang dari tagihan.', 'warning');
                return;
            }
            
            let kembalian = bayar - total;
            
            $('#nominal_bayar').val(bayar);
            $('#kembalian').val(kembalian);
            $('#metode_pembayaran_input').val('Cash');
            $('#cartData').val(JSON.stringify(cart));
            $('#input_hidden_nama_pasien').val($('#ui_nama_pasien').val());
            $('#input_hidden_nama_dokter').val($('#ui_nama_dokter').val());
            
            $('#checkoutForm').submit();
        });

        // ==========================================
        // 7. LOGIKA PEMBAYARAN QRIS
        // ==========================================
        $('#btnProsesQRIS').click(function() {
            $('#metode_pembayaran_input').val('QRIS');
            $('#cartData').val(JSON.stringify(cart));
            $('#input_hidden_nama_pasien').val($('#ui_nama_pasien').val());
            $('#input_hidden_nama_dokter').val($('#ui_nama_dokter').val());
            $('#checkoutForm').submit();
        });

        // ==========================================
        // 8. LOGIKA RETUR PENJUALAN
        // ==========================================
        $('#btnCariRetur').click(function(){
            let noInv = $('#nomor_invoice_retur').val();
            if(!noInv) return;

            // Reset UI
            $('#btnCariRetur').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mencari...');
            $('#btnCariRetur').prop('disabled', true);

            $.ajax({
                url: "{{ route('kasir.retur-penjualan.search') }}",
                data: { nomor_invoice: noInv },
                success: function(res) {
                    $('#btnCariRetur').html('<i class="ti ti-search me-1"></i> Cari Invoice');
                    $('#btnCariRetur').prop('disabled', false);

                    if(res.status == 'success') {
                        let data = res.data;
                        $('#retur_penjualan_id').val(data.id);
                        let tbody = $('#tbodyDetailRetur');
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
                    $('#btnCariRetur').html('<i class="ti ti-search me-1"></i> Cari Invoice');
                    $('#btnCariRetur').prop('disabled', false);
                    Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
                }
            });
        });

        // Reset modal on close
        $('#modalReturPenjualan').on('hidden.bs.modal', function () {
            $('#nomor_invoice_retur').val('');
            $('#returFormCard').hide();
            $('#tbodyDetailRetur').empty();
            $('#keterangan_retur').val('');
        });

        // Tampilkan 20 produk pertama saat halaman dimuat
        loadProducts('', false);
    });
</script>
@endpush
