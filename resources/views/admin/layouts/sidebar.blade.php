<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <img src="{{ asset('backend/assets/img/kaiadmin/logo_light.png') }}" alt="navbar brand"
                    class="navbar-brand" height="60" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li id="dashboard" class="nav-item mb-3">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li id="pwdchange" class="nav-item mb-3">
                    <a href="{{ route('admin.changePassword') }}">
                        <i class="fas fa-lock"></i>
                        <p>Change Password</p>
                    </a>
                </li>

                <li id="features" class="nav-item mb-3">
                    <a href="{{ route('admin.platformFeatures') }}">
                        <i class="fas fa-clipboard-list"></i>
                        <p>Platform Features</p>
                    </a>
                </li>

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 1) == true)
                    <li id="groups" class="nav-item mb-3">
                        <a href="{{ route('admin.workGroups') }}">
                            <i class="fas fa-cubes"></i>
                            <p>Work Groups</p>
                        </a>
                    </li>

                    <li id="paychart" class="nav-item mb-3">
                        <a href="{{ route('admin.paychartConfig') }}">
                            <i class="fas fa-network-wired"></i>
                            <p>Paychart Configuration</p>
                        </a>
                    </li>

                    <li id="roles" class="nav-item mb-3">
                        <a href="{{ route('admin.manageRoles') }}">
                            <i class="fas fa-key"></i>
                            <p>Roles and Permissions</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 2) == true)
                    <li id="admins" class="nav-item mb-3">
                        <a href="{{ route('admin.administrators') }}">
                            <i class="fas fa-user-shield"></i>
                            <p>User Management</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 11) == true)
                    <li id="fee" class="nav-item mb-3">
                        <a href="{{ route('admin.trxFee') }}">
                            <i class="fas fa-funnel-dollar"></i>
                            <p>Payroll Transaction Fees</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 12) == true)
                    <li id="pwdchange" class="nav-item mb-3">
                        <a href="{{ route('admin.databaseBackup') }}">
                            <i class="fas fa-database"></i>
                            <p>Database Backup</p>
                        </a>
                    </li>
                @endif

                <li id="logout" class="nav-item">
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
