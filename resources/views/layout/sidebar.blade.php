
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        {{-- ================= DASHBOARD ================= --}}

        @if (auth()->user()->role == 'admin')
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/dashboard') }}">
                    <i class="mdi mdi-grid-large menu-icon"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
        @endif

        @if (auth()->user()->role == 'apoteker')
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/dashboard-apoteker') }}">
                    <i class="mdi mdi-grid-large menu-icon"></i>
                    <span class="menu-title">Dashboard Apoteker</span>
                </a>
            </li>
        @endif
        {{-- apotek admin
          --}}
        @if (auth()->user()->role == 'admin' || auth()->user()->role == 'apoteker')
            {{-- ================= MASTER DATA ================= --}}
            <li class="nav-item nav-category">Master Data</li>

            {{-- Data Obat --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('obat.index') }}">
                    <i class="mdi mdi-pill menu-icon"></i>
                    <span class="menu-title">Data Obat</span>
                </a>
            </li>

            <li class="nav-item nav-category">Transaksi</li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('penjualan.index') }}">
                    <i class="mdi mdi-cash-register menu-icon"></i>
                    <span class="menu-title">Penjualan</span>
                </a>
            </li>
        @endif

        @if (auth()->user()->role == 'admin')
            {{-- Data Supplier --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('supplier.index') }}">
                    <i class="mdi mdi-truck menu-icon"></i>
                    <span class="menu-title">Data Supplier</span>
                </a>
            </li>

            {{-- Data Pelanggan --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pelanggan.index') }}">
                    <i class="mdi mdi-account-group menu-icon"></i>
                    <span class="menu-title">Data Pelanggan</span>
                </a>
            </li>
        @endif


        {{-- ================= TRANSAKSI ================= --}}


        @if (auth()->user()->role == 'admin')
            {{-- ================= MANAJEMEN USER ================= --}}
            <li class="nav-item nav-category">Manajemen User</li>

            {{-- Data Apoteker --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('apoteker.index') }}">
                    <i class="mdi mdi-account-tie menu-icon"></i>
                    <span class="menu-title">Data Apoteker</span>
                </a>
            </li>

            {{-- Pembelian --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pembelian.index') }}">
                    <i class="mdi mdi-cart menu-icon"></i>
                    <span class="menu-title">Pembelian</span>
                </a>
            </li>
        @endif


        {{-- bukan admin dan user --}}
        @if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'apoteker')
            {{-- dashboard pelanggan --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard.pelanggan') }}">
                    <i class="mdi mdi-grid-large menu-icon"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">

                <a class="nav-link" href="{{ route('keranjang.index') }}">
                    <i class="mdi mdi-cart-arrow-right menu-icon"></i>
                    <span class="menu-title">Keranjang</span>
                </a>
            </li>
        @endif
    </ul>
</nav>