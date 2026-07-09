<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\StokMasuk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    /**
     * Tampilkan halaman utama Kasir POS
     */
    public function index()
    {
        return view('kasir.pos.index');
    }

    /**
     * Endpoint untuk mencari obat via Ajax (berdasarkan nama atau sku)
     */
    public function searchObat(Request $request)
    {
        $keyword = $request->q;
        if (!$keyword) {
            // Tampilkan default (contoh: 20 obat terbaru yang stoknya ada)
            $obats = Obat::with(['category', 'satuan_obats'])
                ->where('stok', '>', 0)
                ->limit(20)
                ->get();
        } else {
            // Cari obat yang stoknya > 0 berdasarkan nama / sku
            $obats = Obat::with(['category', 'satuan_obats'])
                ->where(function($q) use ($keyword) {
                    $q->where('nama_obat', 'like', "%{$keyword}%")
                      ->orWhere('barcode_sku', 'like', "%{$keyword}%");
                })
                ->where('stok', '>', 0)
                ->limit(20)
                ->get();
        }

        // Format data untuk respon JSON
        $result = $obats->map(function($obat) {
            return [
                'id' => $obat->id,
                'barcode_sku' => $obat->barcode_sku,
                'nama_obat' => $obat->nama_obat,
                'nama_generik' => $obat->nama_generik,
                'kategori' => $obat->category ? $obat->category->name : 'Umum',
                'harga_jual_umum' => $obat->harga_jual_umum,
                'harga_jual_medis' => $obat->harga_jual_medis,
                'stok' => $obat->stok,
                'satuan_obats' => $obat->satuan_obats,
            ];
        });

        return response()->json($result);
    }

    /**
     * Proses transaksi kasir / checkout
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'tipe_pasien' => 'required|in:Umum,Medis',
            'metode_pembayaran' => 'required|in:Cash,QRIS',
            'nominal_bayar' => 'required|integer|min:0',
            'total_harga' => 'required|integer|min:1',
            'kembalian' => 'required|integer|min:0',
            'cart' => 'required|string',
            'nama_pasien' => 'nullable|string|max:255',
            'nama_dokter' => 'nullable|string|max:255'
        ]);

        $cart = json_decode($request->cart, true);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong!');
        }

        // Jika QRIS, abaikan nominal kurang, otomatis set nominal = total
        $nominalBayar = $request->nominal_bayar;
        $kembalian = $request->kembalian;
        if ($request->metode_pembayaran === 'QRIS') {
            $nominalBayar = $request->total_harga;
            $kembalian = 0;
        } else {
            if ($nominalBayar < $request->total_harga) {
                return back()->with('error', 'Nominal bayar kurang dari total harga!');
            }
        }

        DB::beginTransaction();
        try {
            // 1. Buat Nomor Invoice
            $lastInvoice = Penjualan::whereDate('created_at', today())->count();
            $nomorInvoice = 'INV-' . date('Ymd') . '-' . str_pad($lastInvoice + 1, 4, '0', STR_PAD_LEFT);

            // 2. Simpan Penjualan
            $penjualan = Penjualan::create([
                'nomor_invoice' => $nomorInvoice,
                'nama_pasien' => $request->nama_pasien,
                'nama_dokter' => $request->nama_dokter,
                'tipe_pasien' => $request->tipe_pasien,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_harga' => $request->total_harga,
                'nominal_bayar' => $nominalBayar,
                'kembalian' => $kembalian,
                'user_id' => auth()->id(),
            ]);

            // Looping cart dan potong stok FIFO
            foreach ($cart as $item) {
                // Konversi jumlah beli ke satuan dasar
                $qtyBeliUnit = $item['qty'];
                $konversi = isset($item['konversi']) ? $item['konversi'] : 1;
                $qtyBeliBase = $qtyBeliUnit * $konversi;

                // 3. Potong stok FIFO di stok_masuks dan hitung total modal
                $stokTersedia = StokMasuk::where('obat_id', $item['id'])
                                        ->where('sisa_stok', '>', 0)
                                        ->orderBy('tanggal_kadaluwarsa', 'asc')
                                        ->get();
                
                $sisaBeli = $qtyBeliBase;
                $totalModal = 0;
                
                foreach ($stokTersedia as $stokMasuk) {
                    if ($sisaBeli <= 0) break;

                    if ($stokMasuk->sisa_stok >= $sisaBeli) {
                        $stokMasuk->sisa_stok -= $sisaBeli;
                        $stokMasuk->save();
                        $totalModal += ($sisaBeli * $stokMasuk->harga_beli);
                        $sisaBeli = 0;
                    } else {
                        $totalModal += ($stokMasuk->sisa_stok * $stokMasuk->harga_beli);
                        $sisaBeli -= $stokMasuk->sisa_stok;
                        $stokMasuk->sisa_stok = 0;
                        $stokMasuk->save();
                    }
                }

                // 1. Simpan detail penjualan
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'obat_id' => $item['id'],
                    'satuan_jual' => isset($item['nama_satuan_jual']) ? $item['nama_satuan_jual'] : '',
                    'jumlah_beli' => $qtyBeliBase,
                    'harga_satuan' => $item['price'], // Price per selected unit
                    'subtotal' => $item['price'] * $qtyBeliUnit,
                    'total_modal' => $totalModal
                ]);

                // 2. Potong stok master
                $obat = Obat::find($item['id']);
                if ($obat) {
                    $obat->stok -= $qtyBeliBase;
                    if ($obat->stok < 0) $obat->stok = 0;
                    $obat->save();

                    // 3. Catat ke Kartu Stok
                    \App\Models\KartuStok::create([
                        'obat_id' => $obat->id,
                        'tanggal' => date('Y-m-d'),
                        'jenis_transaksi' => 'Keluar',
                        'referensi' => 'Penjualan: ' . $nomorInvoice,
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => $qtyBeliBase,
                        'sisa_stok' => $obat->stok,
                        'keterangan' => 'Penjualan ke pelanggan (' . $request->tipe_pasien . ')'
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('kasir.pos.index')
                             ->with('success', 'Transaksi berhasil disimpan!')
                             ->with('cetak_struk', $penjualan->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint untuk mencetak struk kasir
     */
    public function printStruk($id)
    {
        $penjualan = Penjualan::with(['detail_penjualans.obat'])->findOrFail($id);
        return view('kasir.pos.struk', compact('penjualan'));
    }
}
