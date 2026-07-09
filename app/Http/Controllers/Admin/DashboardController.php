<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Obat;
use App\Models\StokMasuk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        // Omset
        $omsetHariIni = Penjualan::whereDate('created_at', $today)->sum('total_harga');
        $omsetBulanIni = Penjualan::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->sum('total_harga');
        
        // Transaksi
        $transaksiHariIni = Penjualan::whereDate('created_at', $today)->count();
        $transaksiBulanIni = Penjualan::whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear)->count();

        // Profit Hari Ini (Subtotal - Total Modal)
        $detailHariIni = DetailPenjualan::whereHas('penjualan', function($q) use($today) {
            $q->whereDate('created_at', $today);
        })->get();
        $profitHariIni = $detailHariIni->sum('subtotal') - $detailHariIni->sum('total_modal');

        // Profit Bulan Ini
        $detailBulanIni = DetailPenjualan::whereHas('penjualan', function($q) use($thisMonth, $thisYear) {
            $q->whereMonth('created_at', $thisMonth)->whereYear('created_at', $thisYear);
        })->get();
        $profitBulanIni = $detailBulanIni->sum('subtotal') - $detailBulanIni->sum('total_modal');

        // Kurangi Omset dan Profit dengan Retur
        $returHariIni = \App\Models\ReturPenjualan::whereDate('tanggal_retur', $today)->sum('total_pengembalian_dana');
        $returBulanIni = \App\Models\ReturPenjualan::whereMonth('tanggal_retur', $thisMonth)->whereYear('tanggal_retur', $thisYear)->sum('total_pengembalian_dana');
        
        $omsetHariIni -= $returHariIni;
        $omsetBulanIni -= $returBulanIni;
        $profitHariIni -= $returHariIni;
        $profitBulanIni -= $returBulanIni;

        // Chart Penjualan 7 Hari Terakhir
        $salesChartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $omset = Penjualan::whereDate('created_at', $date)->sum('total_harga');
            $salesChartData[] = [
                'date' => Carbon::parse($date)->format('d M'),
                'omset' => $omset
            ];
        }

        // Obat Hampir Habis
        $obatMenipis = Obat::whereColumn('stok', '<=', 'batas_stok_minimum')
                           ->orderBy('stok', 'asc')
                           ->take(5)
                           ->get();

        // Obat Hampir Kadaluwarsa (<= 3 Bulan)
        $expiredLimit = Carbon::now()->addMonths(3);
        $obatHampirExpired = StokMasuk::with('obat')
                                      ->where('sisa_stok', '>', 0)
                                      ->whereDate('tanggal_kadaluwarsa', '<=', $expiredLimit)
                                      ->orderBy('tanggal_kadaluwarsa', 'asc')
                                      ->take(5)
                                      ->get();

        // Obat Terlaris Bulan Ini
        $obatTerlaris = DB::table('detail_penjualans')
            ->join('penjualans', 'detail_penjualans.penjualan_id', '=', 'penjualans.id')
            ->join('obats', 'detail_penjualans.obat_id', '=', 'obats.id')
            ->whereMonth('penjualans.created_at', $thisMonth)
            ->whereYear('penjualans.created_at', $thisYear)
            ->select('obats.nama_obat', 'obats.satuan_kemasan', DB::raw('SUM(detail_penjualans.jumlah_beli) as total_terjual'))
            ->groupBy('obats.id', 'obats.nama_obat', 'obats.satuan_kemasan')
            ->orderBy('total_terjual', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'omsetHariIni', 'omsetBulanIni', 
            'transaksiHariIni', 'transaksiBulanIni', 
            'profitHariIni', 'profitBulanIni',
            'salesChartData', 'obatMenipis', 'obatHampirExpired', 'obatTerlaris'
        ));
    }
}
