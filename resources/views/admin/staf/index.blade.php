@extends('layouts.app')

@push('style')
<style>
    .staff-card {
        border: 1px solid #eaebec;
        border-radius: 12px;
        background: #fff;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .staff-stat-card {
        border: 1px solid #eaebec;
        border-radius: 12px;
        background: #fff;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .staff-stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #2c3e50;
        line-height: 1;
        margin-bottom: 0.25rem;
    }
    .staff-stat-label {
        font-size: 0.85rem;
        color: #6b7280;
        font-weight: 500;
    }
    .staff-stat-card.active-stat .staff-stat-value { color: #10b981; }
    .staff-list-container {
        border: 1px solid #eaebec;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        padding: 1.5rem;
    }
    .staff-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    .staff-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .staff-item:last-child {
        border-bottom: none;
    }
    .staff-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        margin-right: 1rem;
    }
    .avatar-blue { background-color: #dbeafe; color: #1e40af; }
    .avatar-green { background-color: #d1fae5; color: #065f46; }
    .avatar-purple { background-color: #e0e7ff; color: #3730a3; }
    
    .staff-info { flex: 2; }
    .staff-name { font-weight: 600; color: #1f2937; margin-bottom: 0.1rem; }
    .staff-contact { font-size: 0.8rem; color: #6b7280; }
    
    .staff-role { 
        flex: 1; 
        font-weight: 600; 
        color: #4f46e5; 
        display: flex; 
        align-items: center; 
        font-size: 0.9rem;
    }
    .staff-role i { margin-right: 0.5rem; font-size: 1.1rem; }
    
    .staff-login { 
        flex: 1; 
        text-align: right; 
        font-size: 0.8rem; 
        color: #9ca3af;
        margin-right: 1.5rem;
    }
    .staff-login-label { display: block; margin-bottom: 0.1rem; }
    .staff-login-time { color: #6b7280; }
    
    .staff-status { 
        margin-right: 1rem; 
    }
    .badge-aktif {
        background-color: #d1fae5;
        color: #059669;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    .badge-nonaktif {
        background-color: #f3f4f6;
        color: #6b7280;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #1e293b;">Manajemen Staf</h3>
        <p class="text-muted mb-0">Kelola akun dan akses karyawan</p>
    </div>

    
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $total = $stafs->count();
        $aktif = $stafs->where('is_active', true)->count();
        $nonaktif = $stafs->where('is_active', false)->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="staff-stat-card">
                <div class="staff-stat-value">{{ $total }}</div>
                <div class="staff-stat-label">Total Staf</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="staff-stat-card active-stat">
                <div class="staff-stat-value">{{ $aktif }}</div>
                <div class="staff-stat-label">Aktif</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="staff-stat-card">
                <div class="staff-stat-value text-muted">{{ $nonaktif }}</div>
                <div class="staff-stat-label">Tidak Aktif</div>
            </div>
        </div>
    </div>

    <div class="staff-list-container">
        <div class="staff-list-header">
            <div>
                <h5 class="fw-bold mb-0">Daftar Karyawan</h5>
                <small class="text-muted">Seluruh staf yang terdaftar di sistem</small>
            </div>
            <div class="d-flex gap-3">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahStaf">
                    <i class="ti ti-plus me-1"></i> Tambah Staf
                </button>
            </div>
        </div>

        <div class="staff-list">
            @foreach($stafs as $staf)
                @php
                    $roleName = $staf->roles->first() ? $staf->roles->first()->name : 'User';
                    $roleIcon = 'ti-user';
                    $roleColor = '#6b7280';
                    $avatarClass = 'avatar-blue';
                    
                    if($roleName == 'kasir') {
                        $roleIcon = 'ti-shopping-cart';
                        $roleColor = '#059669'; // green-600
                        $avatarClass = 'avatar-green';
                    } elseif($roleName == 'gudang') {
                        $roleIcon = 'ti-box';
                        $roleColor = '#4f46e5'; // indigo-600
                        $avatarClass = 'avatar-purple';
                    } elseif($roleName == 'admin') {
                        $roleIcon = 'ti-shield-check';
                        $roleColor = '#dc2626'; // red-600
                    }
                @endphp
                <div class="staff-item opacity-{{ $staf->is_active ? '100' : '50' }}">
                    <div class="staff-avatar {{ $avatarClass }}">
                        {{ strtoupper(substr($staf->name, 0, 1)) }}
                    </div>
                    <div class="staff-info">
                        <div class="staff-name">{{ $staf->name }}</div>
                        <div class="staff-contact">{{ $staf->email }} &bull; {{ $staf->phone ?? '-' }}</div>
                    </div>
                    <div class="staff-role" style="color: {{ $roleColor }};">
                        <i class="ti {{ $roleIcon }}"></i> {{ ucfirst($roleName == 'gudang' ? 'Staf Gudang' : $roleName) }}
                    </div>
                    <div class="staff-status">
                        @if($staf->is_active)
                            <span class="badge-aktif"><i class="ti ti-user-check"></i> Aktif</span>
                        @else
                            <span class="badge-nonaktif"><i class="ti ti-user-x"></i> Tidak Aktif</span>
                        @endif
                    </div>
                    <div class="staff-action">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-icon text-muted" type="button" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalEditStaf{{ $staf->id }}">
                                        <i class="ti ti-edit me-2"></i> Edit Data
                                    </a>
                                </li>
                                @if(auth()->id() !== $staf->id)
                                <li>
                                    <form action="{{ route('admin.staf.toggle-status', $staf->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="dropdown-item">
                                            @if($staf->is_active)
                                                <i class="ti ti-power me-2 text-warning"></i> Nonaktifkan
                                            @else
                                                <i class="ti ti-power me-2 text-success"></i> Aktifkan
                                            @endif
                                        </button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('admin.staf.destroy', $staf->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus staf ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ti ti-trash me-2"></i> Hapus Staf
                                        </button>
                                    </form>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Staf -->
                <div class="modal fade" id="modalEditStaf{{ $staf->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.staf.update', $staf->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Data Staf</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="name" class="form-control" value="{{ $staf->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $staf->email }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Telepon</label>
                                        <input type="text" name="phone" class="form-control" value="{{ $staf->phone }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Role Akses</label>
                                        <select name="role" class="form-select" required>
                                            <option value="kasir" {{ $roleName == 'kasir' ? 'selected' : '' }}>Kasir</option>
                                            <option value="gudang" {{ $roleName == 'gudang' ? 'selected' : '' }}>Staf Gudang</option>
                                            <option value="admin" {{ $roleName == 'admin' ? 'selected' : '' }}>Admin (Pemilik)</option>
                                        </select>
                                    </div>
                                    <hr>
                                    <div class="mb-3">
                                        <label class="form-label text-danger">Ubah Password (opsional)</label>
                                        <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin diubah">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Modal Tambah Staf -->
<div class="modal fade" id="modalTambahStaf" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.staf.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Staf Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Budi Santoso">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="budi@apotek.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="08123456789">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role Akses <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="kasir">Kasir</option>
                            <option value="gudang">Staf Gudang</option>
                            <option value="admin">Admin (Pemilik)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter" minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Staf</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
