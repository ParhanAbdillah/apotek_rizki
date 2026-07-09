@extends('layouts.app')
@section('title', 'Dashboard & Analitik')

@push('style')
<style>
    .card-stat {
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.03);
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        position: relative;
        overflow: hidden;
    }
    .card-stat::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 4px;
        opacity: 0.8;
    }
    .card-stat.c-primary::before { background: linear-gradient(90deg, #198074, #2dc4b4); }
    .card-stat.c-success::before { background: linear-gradient(90deg, #16a34a, #4ade80); }
    .card-stat.c-warning::before { background: linear-gradient(90deg, #d97706, #fbbf24); }
    .card-stat.c-info::before { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    
    .card-stat:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.08);
    }
    .stat-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .stat-icon.primary { background: linear-gradient(135deg, #e5f2f0 0%, #b2e8df 100%); color: #115e55; }
    .stat-icon.success { background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); color: #16a34a; }
    .stat-icon.warning { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #d97706; }
    .stat-icon.info { background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); color: #0284c7; }
    
    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Laporan & Analitik
    </h4>

    <!-- Statistik Baris Atas -->
    <div class="row mb-4">
        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card card-stat c-primary">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted fw-semibold">Omset Hari Ini</span>
                        <h4 class="mb-0 fw-bold mt-2 text-primary">Rp {{ number_format($omsetHariIni,0,',','.') }}</h4>
                    </div>
                    <div class="stat-icon primary"><i class="ti ti-cash"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card card-stat c-success">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted fw-semibold">Profit Hari Ini</span>
                        <h4 class="mb-0 fw-bold mt-2 text-success">Rp {{ number_format($profitHariIni,0,',','.') }}</h4>
                    </div>
                    <div class="stat-icon success"><i class="ti ti-chart-arrows-vertical"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card card-stat c-warning">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted fw-semibold">Omset Bulan Ini</span>
                        <h4 class="mb-0 fw-bold mt-2 text-warning">Rp {{ number_format($omsetBulanIni,0,',','.') }}</h4>
                    </div>
                    <div class="stat-icon warning"><i class="ti ti-calendar"></i></div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 mb-4">
            <div class="card card-stat c-info">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted fw-semibold">Trx Bulan Ini</span>
                        <h4 class="mb-0 fw-bold mt-2 text-info">{{ number_format($transaksiBulanIni,0,',','.') }}</h4>
                    </div>
                    <div class="stat-icon info"><i class="ti ti-receipt"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan & Obat Terlaris -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header border-bottom-0 pb-0">
                    <h5 class="card-title mb-0">Tren Omset Penjualan (7 Hari Terakhir)</h5>
                </div>
                <div class="card-body">
                    <div id="salesChart" style="min-height: 300px;"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom-0 pb-2">
                    <h5 class="card-title m-0 text-primary"><i class="ti ti-star me-1"></i> Obat Terlaris Bulan Ini</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($obatTerlaris as $idx => $obat)
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-3 bg-label-primary rounded-circle d-flex align-items-center justify-content-center">
                                    <span class="fw-bold">{{ $idx + 1 }}</span>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $obat->nama_obat }}</h6>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="fw-semibold text-success">{{ $obat->total_terjual }} Terjual</span>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item border-0 text-center text-muted py-4">Belum ada data penjualan bulan ini.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Sistem -->
    <div class="row">
        <!-- Stok Menipis -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2 text-warning"><i class="ti ti-alert-triangle me-1"></i> Peringatan Stok Menipis</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-borderless">
                        <thead class="bg-light">
                            <tr>
                                <th>Obat</th>
                                <th>Stok Tersisa</th>
                                <th>Batas Min.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($obatMenipis as $obat)
                            <tr>
                                <td><strong>{{ $obat->nama_obat }}</strong></td>
                                <td>
                                    <span class="text-danger fw-semibold">{{ $obat->stok }} {{ $obat->satuan_kemasan }}</span>
                                </td>
                                <td class="text-muted">{{ $obat->batas_stok_minimum }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Semua stok obat dalam kondisi aman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Stok Expired -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2 text-danger"><i class="ti ti-clock me-1"></i> Hampir Kadaluwarsa (< 3 Bulan)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-borderless">
                        <thead class="bg-light">
                            <tr>
                                <th>Obat</th>
                                <th>Sisa Stok</th>
                                <th>Tanggal Expired</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($obatHampirExpired as $stok)
                            <tr>
                                <td><strong>{{ $stok->obat->nama_obat }}</strong></td>
                                <td>{{ $stok->sisa_stok }} {{ $stok->obat->satuan_kemasan }}</td>
                                <td>
                                    <span class="text-danger fw-semibold">{{ \Carbon\Carbon::parse($stok->tanggal_kadaluwarsa)->format('d M Y') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Tidak ada obat yang hampir kadaluwarsa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Data dari Controller
        const rawChartData = {!! json_encode($salesChartData) !!};
        
        // Memisahkan labels (tanggal) dan series (omset)
        const labels = rawChartData.map(item => item.date).reverse();
        const data = rawChartData.map(item => item.omset).reverse();

        // Opsi ApexCharts
        var options = {
            series: [{
                name: 'Omset',
                data: data
            }],
            chart: {
                height: 350,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif'
            },
            colors: ['#198074'],
            dataLabels: { enabled: false },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: labels,
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "Rp " + (value/1000) + "K";
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "Rp " + new Intl.NumberFormat('id-ID').format(val);
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#salesChart"), options);
        chart.render();
    });
</script>
@endpush
