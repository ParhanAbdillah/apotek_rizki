<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\ReturPembelian;
use App\Models\DetailReturPembelian;
use App\Models\Supplier;
use App\Models\StokMasuk;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturPembelianController extends Controller
{
    public function index()
    {
        $returs = ReturPembelian::with('supplier')->latest()->get();
        return view('gudang.retur_pembelian.index', compact('returs'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $stok_masuks = StokMasuk::with(['obat', 'supplier'])->where('sisa_stok', '>', 0)->get();
        return view('gudang.retur_pembelian.create', compact('suppliers', 'stok_masuks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal_retur' => 'required|date',
            'keterangan' => 'nullable|string',
            'stok_masuk_id' => 'required|array',
            'stok_masuk_id.*' => 'required|exists:stok_masuks,id',
            'jumlah_retur' => 'required|array',
            'jumlah_retur.*' => 'required|integer|min:1',
            'alasan_retur' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $retur = ReturPembelian::create([
                'no_retur' => 'RTR-' . time(),
                'supplier_id' => $request->supplier_id,
                'tanggal_retur' => $request->tanggal_retur,
                'keterangan' => $request->keterangan,
            ]);

            foreach ($request->stok_masuk_id as $key => $stok_masuk_id) {
                $jumlah = $request->jumlah_retur[$key];
                $alasan = $request->alasan_retur[$key] ?? '';

                $stok_masuk = StokMasuk::find($stok_masuk_id);

                if ($jumlah > $stok_masuk->sisa_stok) {
                    throw new \Exception("Jumlah retur melebihi sisa stok pada batch " . $stok_masuk->batch_number);
                }

                DetailReturPembelian::create([
                    'retur_pembelian_id' => $retur->id,
                    'stok_masuk_id' => $stok_masuk_id,
                    'jumlah_retur' => $jumlah,
                    'alasan_retur' => $alasan,
                ]);

                $stok_masuk->sisa_stok -= $jumlah;
                // $stok_masuk->jumlah_masuk -= $jumlah; // Opsional: apakah jumlah_masuk dikurangi, atau biarkan sebagai history, sisa_stok saja yang dikurangi. Sebaiknya kurangi sisa_stok saja.
                $stok_masuk->save();

                $obat = Obat::find($stok_masuk->obat_id);
                if ($obat) {
                    $obat->stok -= $jumlah;
                    if ($obat->stok < 0) $obat->stok = 0;
                    $obat->save();

                    \App\Models\KartuStok::create([
                        'obat_id' => $obat->id,
                        'tanggal' => $request->tanggal_retur,
                        'jenis_transaksi' => 'Retur Beli',
                        'referensi' => 'Retur Beli: ' . $retur->no_retur,
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => $jumlah,
                        'sisa_stok' => $obat->stok,
                        'keterangan' => 'Retur ke Supplier'
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('gudang.retur-pembelian.index')->with('success', 'Retur pembelian berhasil disimpan dan stok disesuaikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(ReturPembelian $retur_pembelian)
    {
        $retur_pembelian->load('supplier', 'detail_returs.stok_masuk.obat');
        return view('gudang.retur_pembelian.show', compact('retur_pembelian'));
    }

    public function cetak($id)
    {
        $retur_pembelian = ReturPembelian::with('supplier', 'detail_returs.stok_masuk.obat')->findOrFail($id);
        return view('gudang.retur_pembelian.cetak', compact('retur_pembelian'));
    }
}
