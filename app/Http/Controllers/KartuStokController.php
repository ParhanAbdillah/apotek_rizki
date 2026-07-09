<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\KartuStok;
use Illuminate\Http\Request;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $obats = Obat::with('category')
            ->when($search, function($query) use ($search) {
                return $query->where('nama_obat', 'like', "%{$search}%")
                             ->orWhere('barcode_sku', 'like', "%{$search}%");
            })
            ->paginate(15);
            
        return view('kartu_stok.index', compact('obats', 'search'));
    }

    public function show($id, Request $request)
    {
        $obat = Obat::findOrFail($id);
        
        $month = $request->query('month', date('m'));
        $year = $request->query('year', date('Y'));
        
        $kartu_stoks = KartuStok::where('obat_id', $id)
            ->whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year)
            ->orderBy('tanggal', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
            
        return view('kartu_stok.show', compact('obat', 'kartu_stoks', 'month', 'year'));
    }
}
