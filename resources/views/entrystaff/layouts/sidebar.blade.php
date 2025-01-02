<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('entrystaff.dashboard') }}" class="logo">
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
        @php
            $navWG = app('WorkGroup')->getWorkGroup();
        @endphp
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li id="dashboard" class="nav-item mb-3">
                    <a href="{{ route('de.dashboard', [$navWG->id]) }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li id="pwdchange" class="nav-item mb-3">
                    <a href="{{ route('de.changePassword') }}">
                        <i class="fas fa-lock"></i>
                        <p>Change Password</p>
                    </a>
                </li>


                @if (app('Menu')->allowAccess(Auth::user()->role_id, 3) == true)
                    <li id="capture" class="nav-item mb-3">
                        <a href="{{ route('de.newPensionerCapture', [$navWG->id]) }}">
                            <i class="far fa-edit"></i>
                            <p>New Pensioner Capture</p>
                        </a>
                    </li>

                    <li id="resume" class="nav-item mb-3">
                        <a href="{{ route('de.resumePensionerCapture', [$navWG->id]) }}">
                            <i class="fas fa-recycle"></i>
                            <p>&nbsp;&nbsp;&nbsp;Resume Pensioner Capture</p>
                        </a>
                    </li>
                @endif

                <li id="search" class="nav-item mb-3">
                    <a href="{{ route('de.findPensioner', [$navWG->id]) }}">
                        <i class="fab fa-searchengin"></i>
                        <p>Find Pensioner</p>
                    </a>
                </li>

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 5) == true)
                    <li id="captured" class="nav-item mb-3">
                        <a href="{{ route('de.capturedPensioners', [$navWG->id]) }}">
                            <i class="fas fa-file-alt"></i>
                            <p>Captured Pensioners</p>
                        </a>
                    </li>
                @endif

                @if (app('Menu')->allowAccess(Auth::user()->role_id, 6) == true)
                    <li id="pay" class="nav-item mb-3">
                        <a data-bs-toggle="collapse" href="#payments" class="collapsed" aria-expanded="false">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <p>Pensioner Payments</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="payments" style="">
                            <ul class="nav nav-collapse">

                                <li id="document">
                                    <a href="{{ route('de.initiatePensionerPayments', [$navWG->id]) }}">
                                        <span class="sub-item">Document Payment</span>
                                    </a>
                                </li>
                                <li id="history">
                                    <a href="{{ route('de.initiatePensionerPaymentsView', [$navWG->id]) }}">
                                        <span class="sub-item">View Payment History</span>
                                    </a>
                                </li>


                            </ul>
                        </div>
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
