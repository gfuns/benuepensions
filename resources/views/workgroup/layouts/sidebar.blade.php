<div class="sidebar" data-background-color="dark">
    @php
        $navWG = app('WorkGroup')->getWorkGroup();
    @endphp
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('wg.dashboard', [$navWG->id]) }}" class="logo">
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
                    <a href="{{ route('wg.dashboard', [$navWG->id]) }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li id="pwdchange" class="nav-item mb-3">
                    <a href="{{ route('wg.changePassword') }}">
                        <i class="fas fa-lock"></i>
                        <p>Change Password</p>
                    </a>
                </li>

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 1) == true)
                    <li id="pay" class="nav-item mb-3">
                        <a data-bs-toggle="collapse" href="#config" class="collapsed" aria-expanded="false">
                            <i class="fas fa-cog"></i>
                            <p>Platform Configuration</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="config" style="">
                            <ul class="nav nav-collapse">

                                <li id="schedules">
                                    <a href="{{ route('wg.verificationConfig', [$navWG->id]) }}">
                                        <span class="sub-item">Verification Schedules</span>
                                    </a>
                                </li>

                                @if (app('Menu')->allowAccess(Auth::user()->role_id, 7) == true)
                                    <li id="allowances">
                                        <a href="{{ route('wg.allowances', [$navWG->id]) }}">
                                            <span class="sub-item">Allowances Configuration</span>
                                        </a>
                                    </li>

                                    <li id="deductions">
                                        <a href="{{ route('wg.deductions', [$navWG->id]) }}">
                                            <span class="sub-item">Deductions Configuration</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 2) == true)
                    <li id="admins" class="nav-item mb-3">
                        <a href="{{ route('wg.administrators', [$navWG->id]) }}">
                            <i class="fas fa-user-shield"></i>
                            <p>User Management</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 4) == true)
                    <li id="incoming" class="nav-item mb-3">
                        <a href="{{ route('wg.incomingPensioners', [$navWG->id]) }}">
                            <i class="fas fa-angle-double-down"></i>
                            <p>Projected Retirees</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 3) == true)
                    <li id="upload" class="nav-item mb-3">
                        <a href="{{ route('wg.uncapturedPensioners', [$navWG->id]) }}">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Upload For Capture</p>
                        </a>
                    </li>
                @endif

                <li id="search" class="nav-item mb-3">
                    <a href="{{ route('wg.findPensioner', [$navWG->id]) }}">
                        <i class="fab fa-searchengin"></i>
                        <p>Find Pensioner</p>
                    </a>
                </li>

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 5) == true)
                    <li id="captured" class="nav-item mb-3">
                        <a href="{{ route('wg.capturedPensioners', [$navWG->id]) }}">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Captured Pensioners</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 6) == true)
                    <li id="payments" class="nav-item mb-3">
                        <a href="{{ route('wg.viewPaymentRecords', [$navWG->id]) }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <p>Pensioner Payments</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 13) == true)
                    <li id="extrAll" class="nav-item mb-3">
                        <a href="{{ route('wg.listExtraAllowances', [$navWG->id]) }}">
                            <i class="fas fa-file-upload"></i>
                            <p>Pensioner Allowances</p>
                        </a>
                    </li>

                    <li id="extraDed" class="nav-item mb-3">
                        <a href="{{ route('wg.listExtraDeductions', [$navWG->id]) }}">
                            <i class="fas fa-file-upload"></i>
                            <p>Pensioner Deductions</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 7) == true)
                    <li id="payrollNav" class="nav-item mb-3">
                        <a data-bs-toggle="collapse" href="#payroll" class="collapsed" aria-expanded="false">
                            <i class="fas fa-fax"></i>
                            <p>Payroll</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="payroll" style="">
                            <ul class="nav nav-collapse">

                                @if (Auth::user()->payroll_rights == 'preparation')
                                    <li id="preparation">
                                        <a href="{{ route('wg.preparePayroll', [$navWG->id]) }}">
                                            <span class="sub-item">Payroll Preparation</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Auth::user()->payroll_rights == 'review')
                                    <li id="review">
                                        <a href="{{ route('wg.payrollReviews', [$navWG->id]) }}">
                                            <span class="sub-item">Payroll Review</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Auth::user()->payroll_rights == 'approval')
                                    <li id="approval">
                                        <a href="{{ route('wg.payrollApprovals', [$navWG->id]) }}">
                                            <span class="sub-item">Payroll Approval</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Auth::user()->payroll_rights == 'authorization')
                                    <li id="authorization">
                                        <a href="{{ route('wg.payrollAuthorization', [$navWG->id]) }}">
                                            <span class="sub-item">Payroll Authorization</span>
                                        </a>
                                    </li>
                                @endif

                                <li id="summary">
                                    <a href="{{ route('wg.payrollSummaries', [$navWG->id]) }}">
                                        <span class="sub-item">Payroll Summaries</span>
                                    </a>
                                </li>


                            </ul>
                        </div>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 8) == true)
                    <li id="reports" class="nav-item mb-3">
                        <a href="{{ route('wg.reports', [$navWG->id]) }}">
                            <i class="fas fa-file"></i>
                            <p>Administrative Reports</p>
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
