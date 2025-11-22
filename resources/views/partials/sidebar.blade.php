<!-- =============== SIDEBAR =============== -->

<div class="sidebar">
    <h3>Staff Panel<br>DUMAS</h3>
    <div style="display: flex; flex-direction: column">
        <a href="/admin/report" style="color: white; text-decoration: none;"
            class="menu-item {{ request()->routeIs('admin.report.index') ? 'active' : '' }}">
            Laporan
        </a>
        <a href="/admin/report/proses" style="color: white; text-decoration: none;"
            class="menu-item {{ request()->routeIs('admin.report.index-proses') ? 'active' : '' }}">
            Proses
        </a>
        <a href="/admin/manage-users" style="color: white; text-decoration: none;"
            class="menu-item {{ request()->routeIs('admin.manage-users') ? 'active' : '' }}">
            Kelola Pengguna
        </a>

    </div>

</div>

