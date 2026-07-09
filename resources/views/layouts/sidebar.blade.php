<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="{{ route('dashboard') }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/logo-apotek.png') }}" alt="Apotek Rizki Logo" class="h-auto rounded-circle" style="max-height: 38px; max-width: 38px; object-fit: cover;" />
              </span>
              <span class="app-brand-text demo menu-text fw-bold">Apotek Rizki</span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
              <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Home -->
            <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
              <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-layout-dashboard"></i>
                <div>Dashboard</div>
              </a>
            </li>

            @role('admin')
            <li class="menu-item {{ request()->routeIs('admin.staf.*') ? 'active' : '' }}">
              <a href="{{ route('admin.staf.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-users"></i>
                <div>Manajemen Staf</div>
              </a>
            </li>

            <!-- Inventaris -->
            <li class="menu-item {{ request()->routeIs('kartu-stok.*') ? 'active' : '' }}">
              <a href="{{ route('kartu-stok.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-box"></i>
                <div>Inventaris</div>
              </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
              <a href="{{ route('admin.laporan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-file-analytics"></i>
                <div>Laporan Keuangan</div>
              </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
              <a href="{{ route('admin.settings.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-settings"></i>
                <div>Pengaturan Sistem</div>
              </a>
            </li>
            @endrole

            @role('gudang')
            <li class="menu-item {{ request()->routeIs('categories.*') || request()->routeIs('medicines.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-database"></i>
                <div>Data Master</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                  <a href="{{ route('categories.index') }}" class="menu-link">
                    <div>Kategori</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('medicines.*') ? 'active' : '' }}">
                  <a href="{{ route('medicines.index') }}" class="menu-link">
                    <div>Obat</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Transaksi Gudang -->
            <li class="menu-item {{ (request()->routeIs('gudang.*') || request()->routeIs('kartu-stok.*')) && !request()->routeIs('categories.*') && !request()->routeIs('medicines.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-building-warehouse"></i>
                <div>Gudang</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('gudang.supplier.*') ? 'active' : '' }}">
                  <a href="{{ route('gudang.supplier.index') }}" class="menu-link">
                    <div>Supplier</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('gudang.stok-masuk.*') ? 'active' : '' }}">
                  <a href="{{ route('gudang.stok-masuk.index') }}" class="menu-link">
                    <div>Stok Masuk</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('gudang.retur-pembelian.*') ? 'active' : '' }}">
                  <a href="{{ route('gudang.retur-pembelian.index') }}" class="menu-link">
                    <div>Retur Pembelian</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('gudang.stock-opname.*') ? 'active' : '' }}">
                  <a href="{{ route('gudang.stock-opname.index') }}" class="menu-link">
                    <div>Stock Opname</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('kartu-stok.*') ? 'active' : '' }}">
                  <a href="{{ route('kartu-stok.index') }}" class="menu-link">
                    <div>Kartu Stok</div>
                  </a>
                </li>
              </ul>
            </li>
            @endrole

            @role('kasir')
            <!-- Kasir -->
            <li class="menu-item {{ request()->routeIs('kasir.pos.*') ? 'active' : '' }}">
              <a href="{{ route('kasir.pos.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                <div>Kasir / POS</div>
              </a>
            </li>
            <li class="menu-item {{ request()->routeIs('kasir.retur-penjualan.*') ? 'active' : '' }}">
              <a href="{{ route('kasir.retur-penjualan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-receipt-refund"></i>
                <div>Retur Penjualan</div>
              </a>
            </li>
            @endrole

            {{-- 
            <!-- Kategori -->
            <li class="menu-item {{ request()->routeIs('categories.index') ? 'active' : '' }}">
              <a href="{{ route('categories.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-category"></i>
                <div>Kategori</div>
              </a>
            </li>

            <!-- Inventari -->
            <li class="menu-item {{ request()->routeIs('obats.*') ? 'active' : '' }}">
              <a href="{{ route('obats.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-box"></i>
                <div>Inventari</div>
              </a>
            </li>
            --}}

            <!-- Logout -->
            <li class="menu-item mt-auto border-top pt-3 pb-3 px-3">
              <div class="d-flex align-items-center mb-3">
                  <div class="avatar avatar-sm bg-label-success rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold text-success" style="width: 32px; height: 32px; font-size: 14px;">
                      {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                  </div>
                  <div style="line-height: 1.2;">
                      <h6 class="mb-0 fw-bold" style="font-size: 13px;">{{ Auth::user()->name }}</h6>
                      <small class="text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</small>
                  </div>
              </div>
              <form id="logout-sidebar-form" action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger w-100 btn-sm fw-bold d-flex align-items-center justify-content-center" style="border-radius: 8px;">
                      <i class="ti ti-logout me-2"></i> Keluar
                  </button>
              </form>
            </li>
          </ul>
        </aside>
