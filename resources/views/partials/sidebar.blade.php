<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="../index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img
                src="{{ asset('images/kemnaker-logo.png') }}"
                {{-- alt="AdminLTE Logo" --}}
                class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">{{ config('app.name', 'APP_NAME') }}</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false"
            >
                {{-- <li class="nav-header">Overview</li>

                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li> --}}
                
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">
                        <i class="nav-icon bi bi-house"></i>
                        <p>Kalender Kegiatan</p>
                    </a>              
                </li>
                
                {{-- <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>              
                </li> --}}

                <li class="nav-header">PKPT</li>

                <li class="nav-item">
                    <a href="{{ url('/sched') }}" class="nav-link">
                        <i class="nav-icon bi bi-calendar-week"></i>
                        <p>Rencana PKPT</p>
                    </a>              
                </li>

                <li class="nav-item">
                    <a href="{{ url('/sched/report') }}" class="nav-link">
                        <i class="nav-icon bi bi-person-walking"></i>
                        <p>Laporan</p>
                    </a>
                </li>

                <li class="nav-header">Admin</li>

                <li class="nav-item">
                    <a href="{{ url('/admin/user') }}" class="nav-link">
                        <i class="nav-icon bi bi-person-lines-fill"></i>
                        <p>Manajemen User</p>
                    </a>              
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>