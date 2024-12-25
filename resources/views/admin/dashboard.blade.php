@extends('admin.layouts.app')
@section('content')
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">{{ Auth::user()->userRole->role }} Dashboard</h3>
                <h6 class="op-7 mb-2">Benue State ePensions Portal</h6>
            </div>
        </div>
        <div class="row">
            @foreach ($workgroups as $wg)
                <div class="col-sm-6 col-md-5">
                    <a href="{{ route("wg.dashboard", [$wg->id]) }}">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                                            <i class="fab fa-algolia"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ms-3 ms-sm-0">
                                        <div class="numbers">
                                            <h4 class="card-title" style="font-size:18px">{{ $wg->workgroup }}</h4>
                                            <p class="card-category text-dark"><strong>Work Group</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>

    </div>

    <script type="text/javascript">
        document.getElementById("dashboard").classList.add('active');
    </script>
@endsection
