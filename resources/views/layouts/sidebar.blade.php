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
                                @if (Auth::user()->role_id == 1)
                                    <li id="features">
                                        <a href="{{ route('admin.platformFeatures') }}">
                                            <span class="sub-item">Platform Features</span>
                                        </a>
                                    </li>
                                    <li id="roles">
                                        <a href="{{ route('admin.manageRoles') }}">
                                            <span class="sub-item">Roles and Permissions</span>
                                        </a>
                                    </li>
                                @endif
                                <li id="etConfig">
                                    <a href="{{ route('admin.examTypeConfig') }}">
                                        <span class="sub-item">Exam Type Configuration</span>
                                    </a>
                                </li>
                                <li id="examConfig">
                                    <a href="{{ route('admin.examYearConfig') }}">
                                        <span class="sub-item">Exam Year Configuration</span>
                                    </a>
                                </li>
                                <li id="subjects">
                                    <a href="{{ route('admin.subjectManagement') }}">
                                        <span class="sub-item">Subject Management</span>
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
                            <p>Administrators</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 3) == true)
                    <li id="schools" class="nav-item mb-3">
                        <a href="{{ route('admin.schools') }}">
                            <i class="fas fa-graduation-cap"></i>
                            <p>School Management</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 4) == true)
                    <li id="eReg" class="nav-item mb-3">
                        <a href="{{ route('admin.examRegistrations') }}">
                            <i class="fas fa-clipboard-list"></i>
                            <p>Exam Registrations</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 8) == true)
                    <li id="moderation" class="nav-item mb-3">
                        <a href="{{ route("admin.examModeration") }}">
                            <i class="fas fa-diagnoses"></i>
                            <p>Exam Moderation</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 5) == true)
                    <li id="adhoc" class="nav-item mb-3">
                        <a href="{{ route('admin.adhocStaff') }}">
                            <i class="fas fa-users"></i>
                            <p>Adhoc Staff</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 6) == true)
                    <li id="concierge" class="nav-item mb-3">
                        <a href="{{ route('concierge.dashboard') }}">
                            <i class="fas fa-wrench"></i>
                            <p>Concierge Services</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 7) == true)
                    <li id="reports" class="nav-item mb-3">
                        <a href="{{ route('admin.reports') }}">
                            <i class="fas fa-file"></i>
                            <p>Administrative Reports</p>
                        </a>
                    </li>
                @endif

                {{-- @if (app('Menu')->allowAccess(Auth::user()->role_id, 8) == true)
                    <li id="resources" class="nav-item mb-3">
                        <a href="{{ route('admin.downloadableResources') }}">
                            <i class="fas fa-download"></i>
                            <p>Downloadable Resources</p>
                        </a>
                    </li>
                @endif --}}

                {{-- @if (app('Menu')->allowAccess(Auth::user()->role_id, 10) == true)
                    <li id="auidiT" class="nav-item mb-3">
                        <a href="#">
                            <i class="fas fa-binoculars"></i>
                            <p>Audit Trails</p>
                        </a>
                    </li>
                @endif --}}

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 11) == true)
                    <li id="pwdchange" class="nav-item mb-3">
                        <a href="{{ route('admin.databaseBackup') }}">
                            <i class="fas fa-database"></i>
                            <p>Database Backup</p>
                        </a>
                    </li>
                @endif

                <li id="logout" class="nav-item">
                    <a href="{{ route('admin.logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>

                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
