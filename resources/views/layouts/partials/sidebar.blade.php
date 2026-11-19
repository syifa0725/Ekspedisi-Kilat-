
<aside class="sidebar">

    <div class="sidebar-brand">
        <h4>Priangan Kilat</h4>
        <p>Express</p>
    </div>

    <div class="sidebar-menu">
        <small>MENU ADMIN</small>

        <a href="/admin/dashboard"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="/admin/paket/tambah">
            Input Paket
        </a>

        <a href="/admin/paket">
            Data Pengiriman
        </a>

        <a href="{{ route('admin.riwayat.index') }}"
           class="{{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
            Riwayat Pengiriman
        </a>

        <a href="/admin/pelanggan">
            Data Pelanggan
        </a>

        <a href="/admin/kurir">
            Data Kurir
        </a>

        <a href="{{ route('admin.tarif.index') }}"
           class="{{ request()->routeIs('admin.tarif.*') ? 'active' : '' }}">
            Zona dan Tarif
        </a>

        <a href="/admin/penugasan">
            Penugasan Kurir
        </a>
        <a href="{{ route('admin.retur.index') }}"
            class="{{ request()->routeIs('admin.retur.*') ? 'active' : '' }}">
                Retur Paket
            </a>

        <a href="/admin/setoran-cod">
            Setoran COD
        </a>
    </div>

    <div class="sidebar-account">
        <small>AKUN</small>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>

</aside>
