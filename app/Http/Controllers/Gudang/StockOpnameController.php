<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\StockOpname;
use App\Models\DetailStockOpname;
use App\Models\Obat;
use App\Models\KartuStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with('user')->latest()->get();
        return view('gudang.stock_opname.index', compact('opnames'));
    }

    public function create()
    {
        $obats = Obat::with('satuan_obats')->get();
        return view('gudang.stock_opname.create', compact('obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'obat_id' => 'required|array',
            'obat_id.*' => 'required|exists:obats,id',
            'stok_fisik' => 'required|array',
            'stok_fisik.*' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $opname = StockOpname::create([
                'no_opname' => 'SO-' . time(),
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
                'created_by' => Auth::id()
            ]);

            foreach ($request->obat_id as $key => $obat_id) {
                $obat = Obat::lockForUpdate()->find($obat_id);
                $stok_komputer = $obat->stok;
                $stok_fisik = $request->stok_fisik[$key];
                $selisih = $stok_fisik - $stok_komputer;

                if ($selisih != 0) {
                    DetailStockOpname::create([
                        'stock_opname_id' => $opname->id,
                        'obat_id' => $obat_id,
                        'stok_komputer' => $stok_komputer,
                        'stok_fisik' => $stok_fisik,
                        'selisih' => $selisih,
                    ]);

                    $obat->stok = $stok_fisik;
                    $obat->save();

                    // Catat ke kartu stok
                    KartuStok::create([
                        'obat_id' => $obat->id,
                        'tanggal' => $request->tanggal,
                        'jenis_transaksi' => 'Penyesuaian',
                        'referensi' => 'Stock Opname: ' . $opname->no_opname,
                        'jumlah_masuk' => $selisih > 0 ? $selisih : 0,
                        'jumlah_keluar' => $selisih < 0 ? abs($selisih) : 0,
                        'sisa_stok' => $obat->stok,
                        'keterangan' => 'Penyesuaian stok opname'
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('gudang.stock-opname.index')->with('success', 'Stock Opname berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $opname = StockOpname::with('detail_opnames.obat', 'user')->findOrFail($id);
        return view('gudang.stock_opname.show', compact('opname'));
    }
}
