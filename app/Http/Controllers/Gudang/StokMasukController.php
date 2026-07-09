<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\StokMasuk;
use App\Models\Obat;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $stok_masuks = StokMasuk::with(['obat', 'supplier'])->latest()->get();
        return view('gudang.stok_masuk.index', compact('stok_masuks'));
    }

    public function create()
    {
        $obats = Obat::with('satuan_obats')->get();
        $suppliers = Supplier::all();
        return view('gudang.stok_masuk.create', compact('obats', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'batch_number' => 'nullable|string|max:255',
            'jumlah_masuk' => 'required|integer|min:1',
            'satuan_id' => 'nullable|exists:satuan_obats,id',
            'harga_beli' => 'required|integer|min:0',
            'tanggal_kadaluwarsa' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $konversi = 1;
            if ($request->satuan_id) {
                $satuan = \App\Models\SatuanObat::find($request->satuan_id);
                if ($satuan) {
                    $konversi = $satuan->nilai_konversi;
                }
            }
            
            $jumlah_base_unit = $request->jumlah_masuk * $konversi;

            $stokMasuk = StokMasuk::create([
                'obat_id' => $request->obat_id,
                'supplier_id' => $request->supplier_id,
                'batch_number' => $request->batch_number,
                'jumlah_masuk' => $jumlah_base_unit,
                'sisa_stok' => $jumlah_base_unit,
                'harga_beli' => $request->harga_beli,
                'tanggal_kadaluwarsa' => $request->tanggal_kadaluwarsa,
            ]);

            // Update stok di tabel obats
            $obat = Obat::find($request->obat_id);
            $obat->stok += $jumlah_base_unit;
            $obat->save();

            \App\Models\KartuStok::create([
                'obat_id' => $obat->id,
                'tanggal' => date('Y-m-d'),
                'jenis_transaksi' => 'Masuk',
                'referensi' => 'Batch: ' . $stokMasuk->batch_number,
                'jumlah_masuk' => $jumlah_base_unit,
                'jumlah_keluar' => 0,
                'sisa_stok' => $obat->stok,
                'keterangan' => 'Stok masuk dari supplier',
            ]);

            DB::commit();
            return redirect()->route('gudang.stok-masuk.index')->with('success', 'Data stok masuk berhasil ditambahkan dan stok obat bertambah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(StokMasuk $stok_masuk)
    {
        $obats = Obat::with('satuan_obats')->get();
        $suppliers = Supplier::all();
        return view('gudang.stok_masuk.edit', compact('stok_masuk', 'obats', 'suppliers'));
    }

    public function update(Request $request, StokMasuk $stok_masuk)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'batch_number' => 'nullable|string|max:255',
            'jumlah_masuk' => 'required|integer|min:1',
            'satuan_id' => 'nullable|exists:satuan_obats,id',
            'harga_beli' => 'required|integer|min:0',
            'tanggal_kadaluwarsa' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $konversi = 1;
            if ($request->satuan_id) {
                $satuan = \App\Models\SatuanObat::find($request->satuan_id);
                if ($satuan) {
                    $konversi = $satuan->nilai_konversi;
                }
            }
            
            $jumlah_base_unit = $request->jumlah_masuk * $konversi;
            $selisih = $jumlah_base_unit - $stok_masuk->jumlah_masuk;

            if ($stok_masuk->obat_id != $request->obat_id) {
                $obatLama = Obat::find($stok_masuk->obat_id);
                if($obatLama) {
                    $obatLama->stok -= $stok_masuk->jumlah_masuk;
                    $obatLama->save();
                }

                $obatBaru = Obat::find($request->obat_id);
                $obatBaru->stok += $jumlah_base_unit;
                $obatBaru->save();

                $sisaStokBaru = $jumlah_base_unit; 
            } else {
                $obat = Obat::find($stok_masuk->obat_id);
                $obat->stok += $selisih;
                $obat->save();

                $sisaStokBaru = $stok_masuk->sisa_stok + $selisih;
                if ($sisaStokBaru < 0) {
                    $sisaStokBaru = 0;
                }
            }

            $stok_masuk->update([
                'obat_id' => $request->obat_id,
                'supplier_id' => $request->supplier_id,
                'batch_number' => $request->batch_number,
                'jumlah_masuk' => $jumlah_base_unit,
                'sisa_stok' => $sisaStokBaru,
                'harga_beli' => $request->harga_beli,
                'tanggal_kadaluwarsa' => $request->tanggal_kadaluwarsa,
            ]);

            DB::commit();
            return redirect()->route('gudang.stok-masuk.index')->with('success', 'Data stok masuk berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(StokMasuk $stok_masuk)
    {
        DB::beginTransaction();
        try {
            $obat = Obat::find($stok_masuk->obat_id);
            if ($obat) {
                $obat->stok -= $stok_masuk->jumlah_masuk;
                if ($obat->stok < 0) {
                    $obat->stok = 0;
                }
                $obat->save();
            }

            $stok_masuk->delete();
            DB::commit();
            
            return redirect()->route('gudang.stok-masuk.index')->with('success', 'Data stok masuk berhasil dihapus dan stok obat disesuaikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
