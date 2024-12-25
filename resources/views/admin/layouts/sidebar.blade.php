<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <img src="{{ asset('backend/assets/img/kaiadmin/logo_light.png') }}" alt="navbar brand"
                    class="navbar-brand" height="20" />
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

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 1) == true)
                    <li class="nav-item mb-3">
                        <a data-bs-toggle="collapse" href="#config" class="collapsed" aria-expanded="false">
                            <i class="fas fa-cog"></i>
                            <p>Platform Configuration</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="config" style="">
                            <ul class="nav nav-collapse">

                                <li id="features">
                                    <a href="{{ route('admin.platformFeatures') }}">
                                        <span class="sub-item">Platform Features</span>
                                    </a>
                                </li>
                                @if(Auth::user()->role_id == 1)
                                <li id="workgroup">
                                    <a href="{{ route('admin.workGroups') }}">
                                        <span class="sub-item">Work Groups</span>
                                    </a>
                                </li>
                                @endif
                                <li id="roles">
                                    <a href="{{ route('admin.manageRoles') }}">
                                        <span class="sub-item">Roles and Permissions</span>
                                    </a>
                                </li>

                                <li id="screening">
                                    <a href="">
                                        <span class="sub-item">Screening Configuration</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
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

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 3) == true)
                    @if (Auth::user()->role_id == 1)
                        <li class="nav-item mb-3">
                            <a data-bs-toggle="collapse" href="#penMgt" class="collapsed" aria-expanded="false">
                                <i class="far fa-address-card"></i>
                                <p>Pensioner Management</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="penMgt" style="">
                                <ul class="nav nav-collapse">
                                    <li id="upload">
                                        <a href="{{ route("admin.uncapturedPensioners") }}">
                                            <span class="sub-item">Upload For Capture</span>
                                        </a>
                                    </li>
                                    <li id="find">
                                        <a href="{{ route("admin.findPensioner") }}">
                                            <span class="sub-item">Find Pensioner</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @else
                        <li id="findPens" class="nav-item mb-3">
                            <a href="">
                                <i class="fas fa-graduation-cap"></i>
                                <p>Find Pensioner</p>
                            </a>
                        </li>
                    @endif
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 4) == true)
                    <li id="incoming" class="nav-item mb-3">
                        <a href="{{ route('admin.incomingPensioners') }}">
                            <i class="fas fa-angle-double-down"></i>
                            <p>Incoming Pensioners</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 5) == true)
                    <li id="captured" class="nav-item mb-3">
                        <a href="">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Captured Pensioners</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 6) == true)
                    <li id="payments" class="nav-item mb-3">
                        <a href="">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <p>Pensioner Payments</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 7) == true)
                    <li id="payroll" class="nav-item mb-3">
                        <a href="{{ route('admin.payroll') }}">
                            <i class="fas fa-fax"></i>
                            <p>Payroll</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 8) == true)
                    <li id="reports" class="nav-item mb-3">
                        <a href="{{ route('admin.reports') }}">
                            <i class="fas fa-file"></i>
                            <p>Administrative Reports</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 11) == true)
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
