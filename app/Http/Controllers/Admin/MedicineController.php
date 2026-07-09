<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Obat;
use App\Models\SatuanObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicineController extends Controller
{
    public function index()
    {
        $obats = Obat::with(['category', 'satuan_obats', 'stok_masuks'])->latest()->get();
        return view('admin.medicines.index', compact('obats'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.medicines.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barcode_sku' => 'required|string|unique:obats,barcode_sku',
            'nama_obat' => 'required|string',
            'nama_generik' => 'nullable|string',
            'categories_id' => 'required|exists:categories,id',
            'satuan_kemasan' => 'required|string', // Base unit
            'harga_jual_umum' => 'required|numeric|min:0',
            'harga_jual_medis' => 'required|numeric|min:0',
            'batas_stok_minimum' => 'required|integer|min:0',
            'satuan_alternatif' => 'nullable|array',
            'satuan_alternatif.*.nama_satuan' => 'required|string',
            'satuan_alternatif.*.nilai_konversi' => 'required|integer|min:2',
        ]);

        DB::beginTransaction();
        try {
            $obat = Obat::create([
                'barcode_sku' => $request->barcode_sku,
                'nama_obat' => $request->nama_obat,
                'nama_generik' => $request->nama_generik ?? '',
                'categories_id' => $request->categories_id,
                'satuan_kemasan' => $request->satuan_kemasan,
                'harga_jual_umum' => $request->harga_jual_umum,
                'harga_jual_medis' => $request->harga_jual_medis,
                'batas_stok_minimum' => $request->batas_stok_minimum,
                'stok' => 0,
            ]);

            // Insert Satuan Alternatif if any
            if ($request->has('satuan_alternatif') && is_array($request->satuan_alternatif)) {
                foreach ($request->satuan_alternatif as $satuan) {
                    SatuanObat::create([
                        'obat_id' => $obat->id,
                        'nama_satuan' => $satuan['nama_satuan'],
                        'nilai_konversi' => $satuan['nilai_konversi'],
                    ]);
                }
            }
            DB::commit();
            return redirect()->route('medicines.index')->with('success', 'Obat berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $obat = Obat::with('satuan_obats')->findOrFail($id);
        $categories = Category::all();
        return view('admin.medicines.edit', compact('obat', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barcode_sku' => 'required|string|unique:obats,barcode_sku,'.$id,
            'nama_obat' => 'required|string',
            'nama_generik' => 'nullable|string',
            'categories_id' => 'required|exists:categories,id',
            'satuan_kemasan' => 'required|string', // Base unit
            'harga_jual_umum' => 'required|numeric|min:0',
            'harga_jual_medis' => 'required|numeric|min:0',
            'batas_stok_minimum' => 'required|integer|min:0',
            'satuan_alternatif' => 'nullable|array',
            'satuan_alternatif.*.nama_satuan' => 'required|string',
            'satuan_alternatif.*.nilai_konversi' => 'required|integer|min:2',
        ]);

        DB::beginTransaction();
        try {
            $obat = Obat::findOrFail($id);
            $obat->update([
                'barcode_sku' => $request->barcode_sku,
                'nama_obat' => $request->nama_obat,
                'nama_generik' => $request->nama_generik ?? '',
                'categories_id' => $request->categories_id,
                'satuan_kemasan' => $request->satuan_kemasan,
                'harga_jual_umum' => $request->harga_jual_umum,
                'harga_jual_medis' => $request->harga_jual_medis,
                'batas_stok_minimum' => $request->batas_stok_minimum,
            ]);

            // Sync Satuan Alternatif
            SatuanObat::where('obat_id', $obat->id)->delete();
            if ($request->has('satuan_alternatif') && is_array($request->satuan_alternatif)) {
                foreach ($request->satuan_alternatif as $satuan) {
                    SatuanObat::create([
                        'obat_id' => $obat->id,
                        'nama_satuan' => $satuan['nama_satuan'],
                        'nilai_konversi' => $satuan['nilai_konversi'],
                    ]);
                }
            }
            DB::commit();
            return redirect()->route('medicines.index')->with('success', 'Obat berhasil diubah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $obat = Obat::findOrFail($id);
            $obat->delete();
            return redirect()->route('medicines.index')->with('success', 'Obat berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Obat tidak dapat dihapus karena masih terkait dengan data transaksi atau stok.');
        }
    }
}
