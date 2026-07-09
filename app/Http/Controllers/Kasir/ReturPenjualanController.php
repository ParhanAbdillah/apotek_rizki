<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ReturPenjualan;
use App\Models\DetailReturPenjualan;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturPenjualanController extends Controller
{
    public function index()
    {
        $returs = ReturPenjualan::with('penjualan')->latest()->get();
        return view('kasir.retur_penjualan.index', compact('returs'));
    }

    public function create()
    {
        return view('kasir.retur_penjualan.create');
    }

    public function searchPenjualan(Request $request)
    {
        $nomor = $request->nomor_invoice;
        $penjualan = Penjualan::with('detail_penjualans.obat')->where('nomor_invoice', $nomor)->first();
        
        if(!$penjualan) {
            return response()->json(['status' => 'error', 'message' => 'Invoice tidak ditemukan']);
        }
        return response()->json(['status' => 'success', 'data' => $penjualan]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'detail_penjualan_id' => 'required|array',
            'detail_penjualan_id.*' => 'required|exists:detail_penjualans,id',
            'jumlah_retur' => 'required|array',
            'status_barang' => 'required|array',
            'alasan_retur' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $penjualan = Penjualan::findOrFail($request->penjualan_id);
            $totalDana = 0;

            $retur = ReturPenjualan::create([
                'no_retur' => 'RTR-P-' . time(),
                'penjualan_id' => $penjualan->id,
                'tanggal_retur' => date('Y-m-d'),
                'keterangan' => $request->keterangan,
                'total_pengembalian_dana' => 0
            ]);

            foreach ($request->detail_penjualan_id as $key => $dp_id) {
                $qty = $request->jumlah_retur[$key];
                if ($qty <= 0) continue;

                $dp = DetailPenjualan::findOrFail($dp_id);
                // Harga per base unit
                $hargaPerBase = $dp->subtotal / $dp->jumlah_beli;
                $dana = $qty * $hargaPerBase;
                $totalDana += $dana;

                DetailReturPenjualan::create([
                    'retur_penjualan_id' => $retur->id,
                    'detail_penjualan_id' => $dp->id,
                    'jumlah_retur' => $qty,
                    'status_barang' => $request->status_barang[$key],
                    'alasan_retur' => $request->alasan_retur[$key],
                ]);

                // Jika siap jual, kembalikan ke stok
                if ($request->status_barang[$key] == 'siap_jual') {
                    $obat = Obat::find($dp->obat_id);
                    if ($obat) {
                        $obat->stok += $qty;
                        $obat->save();

                        \App\Models\KartuStok::create([
                            'obat_id' => $obat->id,
                            'tanggal' => date('Y-m-d'),
                            'jenis_transaksi' => 'Retur Jual',
                            'referensi' => 'Retur Jual: ' . $retur->no_retur,
                            'jumlah_masuk' => $qty,
                            'jumlah_keluar' => 0,
                            'sisa_stok' => $obat->stok,
                            'keterangan' => 'Retur layak jual dari pelanggan'
                        ]);
                    }
                }
            }

            if ($totalDana <= 0) {
                throw new \Exception("Tidak ada barang yang diretur.");
            }

            $retur->total_pengembalian_dana = $totalDana;
            $retur->save();

            DB::commit();
            return back()->with('success', 'Retur penjualan berhasil diproses. Dana kembalian: Rp ' . number_format($totalDana, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(ReturPenjualan $retur_penjualan)
    {
        $retur_penjualan->load('penjualan', 'detail_returs.detail_penjualan.obat');
        return view('kasir.retur_penjualan.show', compact('retur_penjualan'));
    }
}
