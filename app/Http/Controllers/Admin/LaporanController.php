<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start_date = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $end_date = $request->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Ringkasan singkat
        $total_penjualan = Penjualan::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])->sum('total_harga');
        $total_pembelian = StokMasuk::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->selectRaw('SUM(jumlah_masuk * harga_beli) as total')
            ->value('total') ?? 0;

        return view('admin.laporan.index', compact('start_date', 'end_date', 'total_penjualan', 'total_pembelian'));
    }

    public function cetakPenjualan(Request $request)
    {
        $start_date = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $end_date = $request->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $format = $request->query('format', 'pdf');

        $penjualans = Penjualan::with(['user', 'detail_penjualans.obat'])
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($format === 'csv') {
            $xlsFileName = 'laporan_penjualan_' . $start_date . '_to_' . $end_date . '.xls';
            return response(view('admin.laporan.excel_penjualan', compact('penjualans', 'start_date', 'end_date')))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $xlsFileName . '"');
        }

        return view('admin.laporan.cetak_penjualan', compact('penjualans', 'start_date', 'end_date'));
    }

    public function cetakPembelian(Request $request)
    {
        $start_date = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $end_date = $request->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $format = $request->query('format', 'pdf');

        $pembelians = StokMasuk::with(['obat', 'supplier'])
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($format === 'csv') {
            $xlsFileName = 'laporan_pembelian_' . $start_date . '_to_' . $end_date . '.xls';
            return response(view('admin.laporan.excel_pembelian', compact('pembelians', 'start_date', 'end_date')))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $xlsFileName . '"');
        }

        return view('admin.laporan.cetak_pembelian', compact('pembelians', 'start_date', 'end_date'));
    }
}
