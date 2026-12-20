<aside class="sidebar">
    <div class="sidebar-brand">Project PBD</div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Tabel Master</div>
        <a href="{{ route('barang') }}"
           class="sidebar-link {{ request()->routeIs('barang') ? 'active' : '' }}">
            Barang
        </a>
        <a href="{{ route('role') }}"
           class="sidebar-link {{ request()->routeIs('role') ? 'active' : '' }}">
            Role
        </a>
        <a href="{{ route('user') }}"
           class="sidebar-link {{ request()->routeIs('user') ? 'active' : '' }}">
            User
        </a>
        <a href="{{ route('satuan') }}"
           class="sidebar-link {{ request()->routeIs('satuan') ? 'active' : '' }}">
            Satuan
        </a>
        <a href="{{ route('vendor') }}"
           class="sidebar-link {{ request()->routeIs('vendor') ? 'active' : '' }}">
            Vendor
        </a>
        <a href="{{ route('kartustok') }}"
           class="sidebar-link {{ request()->routeIs('kartustok') ? 'active' : '' }}">
            Kartu Stok
        </a>
        <div class="sidebar-label">Tabel Transaksi</div>
        <a href="{{ route('pengadaan') }}"
           class="sidebar-link {{ request()->routeIs('pengadaan') ? 'active' : '' }}">
            Pengadaan
        </a>
        <a href="{{ route('penerimaan') }}"
           class="sidebar-link {{ request()->routeIs('penerimaan') ? 'active' : '' }}">
            Penerimaan
        </a>
        <a href="{{ route('penjualan') }}"
           class="sidebar-link {{ request()->routeIs('penjualan') ? 'active' : '' }}">
            Penjualan
        </a>
        <a href="{{ route('marginpenjualan') }}"
           class="sidebar-link {{ request()->routeIs('marginpenjualan') ? 'active' : '' }}">
            Margin Penjualan
        </a>
        <a href="{{ route('retur') }}"
           class="sidebar-link {{ request()->routeIs('retur') ? 'active' : '' }}">
            Retur
        </a>
    </nav>
</aside>
