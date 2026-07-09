<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StokMasuk;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stok_masuks = StokMasuk::with('obat')->latest()->get();
        return view('admin.stok_masuk.index', compact('stok_masuks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $obats = Obat::with('satuan_obats')->get();
        return view('admin.stok_masuk.create', compact('obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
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
                'jumlah_masuk' => $jumlah_base_unit,
                'sisa_stok' => $jumlah_base_unit,
                'harga_beli' => $request->harga_beli,
                'tanggal_kadaluwarsa' => $request->tanggal_kadaluwarsa,
            ]);

            // Update stok di tabel obats
            $obat = Obat::find($request->obat_id);
            $obat->stok += $jumlah_base_unit;
            $obat->save();

            DB::commit();
            return redirect()->route('admin.stok-masuk.index')->with('success', 'Data stok masuk berhasil ditambahkan dan stok obat bertambah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StokMasuk $stok_masuk)
    {
        $obats = Obat::with('satuan_obats')->get();
        return view('admin.stok_masuk.edit', compact('stok_masuk', 'obats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StokMasuk $stok_masuk)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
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

            // Hitung selisih jumlah_masuk yang lama dengan yang baru (dalam base unit)
            $selisih = $jumlah_base_unit - $stok_masuk->jumlah_masuk;

            // Jika obat diganti ke obat lain
            if ($stok_masuk->obat_id != $request->obat_id) {
                // Kurangi stok di obat lama
                $obatLama = Obat::find($stok_masuk->obat_id);
                if($obatLama) {
                    $obatLama->stok -= $stok_masuk->jumlah_masuk;
                    $obatLama->save();
                }

                // Tambahkan stok ke obat baru
                $obatBaru = Obat::find($request->obat_id);
                $obatBaru->stok += $jumlah_base_unit;
                $obatBaru->save();

                $sisaStokBaru = $jumlah_base_unit; 
            } else {
                // Obat sama, hanya update stok
                $obat = Obat::find($stok_masuk->obat_id);
                $obat->stok += $selisih;
                $obat->save();

                // Sisa stok diupdate proporsional
                $sisaStokBaru = $stok_masuk->sisa_stok + $selisih;
                if ($sisaStokBaru < 0) {
                    $sisaStokBaru = 0;
                }
            }

            $stok_masuk->update([
                'obat_id' => $request->obat_id,
                'jumlah_masuk' => $jumlah_base_unit,
                'sisa_stok' => $sisaStokBaru,
                'harga_beli' => $request->harga_beli,
                'tanggal_kadaluwarsa' => $request->tanggal_kadaluwarsa,
            ]);

            DB::commit();
            return redirect()->route('admin.stok-masuk.index')->with('success', 'Data stok masuk berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StokMasuk $stok_masuk)
    {
        DB::beginTransaction();
        try {
            // Kurangi stok obat terlebih dahulu
            $obat = Obat::find($stok_masuk->obat_id);
            if ($obat) {
                $obat->stok -= $stok_masuk->jumlah_masuk;
                
                // Pastikan stok tidak negatif, kalau negatif jadikan 0
                if ($obat->stok < 0) {
                    $obat->stok = 0;
                }
                
                $obat->save();
            }

            $stok_masuk->delete();
            DB::commit();
            
            return redirect()->route('admin.stok-masuk.index')->with('success', 'Data stok masuk berhasil dihapus dan stok obat disesuaikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
