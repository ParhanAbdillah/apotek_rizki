@extends('layouts.app')
@section('title', 'Pengaturan Sistem')

@push('style')
<style>
    .settings-nav .nav-link {
        color: #4b5563;
        font-weight: 500;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 0.5rem;
    }
    .settings-nav .nav-link.active {
        background-color: #e5f2f0;
        color: #198074;
    }
    .settings-nav .nav-link i {
        margin-right: 0.75rem;
        font-size: 1.25rem;
        vertical-align: middle;
    }
    .logo-preview-box {
        width: 150px;
        height: 150px;
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-color: #f9fafb;
    }
    .logo-preview-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Admin /</span> Pengaturan Sistem
    </h4>

    

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div class="nav flex-column nav-pills settings-nav" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="true">
                            <i class="ti ti-building-store"></i> Profil Apotek
                        </button>
                        <button class="nav-link text-start" id="v-pills-receipt-tab" data-bs-toggle="pill" data-bs-target="#v-pills-receipt" type="button" role="tab" aria-controls="v-pills-receipt" aria-selected="false">
                            <i class="ti ti-receipt"></i> Struk & Laporan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card border-0 shadow-sm">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body p-4">
                        <div class="tab-content p-0" id="v-pills-tabContent">
                            
                            <!-- Profil Apotek Tab -->
                            <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                <h5 class="mb-4 fw-bold">Informasi Dasar Apotek</h5>
                                
                                <div class="row mb-4">
                                    <div class="col-md-3 text-center">
                                        <label class="form-label d-block text-start">Logo Apotek</label>
                                        <div class="logo-preview-box mb-2 mx-auto ms-md-0">
                                            @if(isset($settings['logo_apotek']))
                                                <img src="{{ $settings['logo_apotek'] }}" alt="Logo">
                                            @else
                                                <i class="ti ti-photo text-muted" style="font-size: 3rem;"></i>
                                            @endif
                                        </div>
                                        <input type="file" name="logo" class="form-control form-control-sm" accept="image/*">
                                        <small class="text-muted d-block mt-1">Maks 2MB (JPG/PNG)</small>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Apotek <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_apotek" class="form-control" value="{{ $settings['nama_apotek'] ?? 'Apotek Rizki' }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nomor Telepon</label>
                                            <input type="text" name="telepon_apotek" class="form-control" value="{{ $settings['telepon_apotek'] ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email_apotek" class="form-control" value="{{ $settings['email_apotek'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="alamat_apotek" class="form-control" rows="3">{{ $settings['alamat_apotek'] ?? '' }}</textarea>
                                </div>
                            </div>

                            <!-- Struk & Laporan Tab -->
                            <div class="tab-pane fade" id="v-pills-receipt" role="tabpanel" aria-labelledby="v-pills-receipt-tab">
                                <h5 class="mb-4 fw-bold">Pengaturan Struk Kasir & Laporan</h5>
                                
                                <div class="mb-4">
                                    <label class="form-label">Catatan Kaki (Footer) Struk Kasir</label>
                                    <textarea name="footer_struk" class="form-control" rows="2" placeholder="Cth: Terima kasih, semoga lekas sembuh!">{{ $settings['footer_struk'] ?? 'Terima kasih atas kunjungan Anda, semoga lekas sembuh.' }}</textarea>
                                    <small class="text-muted">Teks ini akan dicetak di bagian paling bawah struk belanja pasien.</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Pajak (PPN) %</label>
                                    <div class="input-group" style="max-width: 150px;">
                                        <input type="number" name="ppn" class="form-control" value="{{ $settings['ppn'] ?? '0' }}" min="0" max="100">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <small class="text-muted">Biarkan 0 jika harga obat sudah termasuk PPN.</small>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-top text-end p-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="ti ti-device-floppy me-2"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
