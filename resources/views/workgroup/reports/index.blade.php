@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Administrative Reports</h4>
                            </div>
                        </div>
                        <div class="card-body" style="min-height: 500px">
                            <div class="row">

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <fieldset>
                                        <legend>
                                            <h6 class=" fw-bold text-left">Data Capture Reports</h6>
                                        </legend>
                                        <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                            <a class="list-group-item" href="{{ route("report.allPensioners", [Auth::user()->workgroup_id]) }}">1. All Pensioners</a>
                                            <a class="list-group-item" href="{{ route("report.capturedPensioners", [Auth::user()->workgroup_id]) }}">2. Captured Pensioners</a>
                                            <a class="list-group-item" href="{{ route("report.uncapturedPensioners", [Auth::user()->workgroup_id]) }}">3. Yet To Be Captured</a>

                                        </div>
                                    </fieldset>

                                </div>

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Payment Reports</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="#">1. Pensioner Payments</a>
                                                <a class="list-group-item" href="#">2. Overpaid Pensioners</a>
                                            </div>
                                        </fieldset>
                                    </div>

                                </div>

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Verification Reports</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="{{ route("report.verifiedPensioners", [Auth::user()->workgroup_id]) }}">1. Verified Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.unverifiedPensioners", [Auth::user()->workgroup_id]) }}">2. Unverified Pensioners</a>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Pensioner Distribution</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="{{ route("report.pensionerByCategory", [Auth::user()->workgroup_id, 1]) }}">1. Life Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByCategory", [Auth::user()->workgroup_id, 0]) }}">2. Deceased Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByClassification", [Auth::user()->workgroup_id, 1]) }}">3. Local Government Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByClassification", [Auth::user()->workgroup_id, 0]) }}">4. Primary School Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByPayroll", [Auth::user()->workgroup_id, 1, 1]) }}">5. Life Pensioners On Payroll</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByPayroll", [Auth::user()->workgroup_id, 1, 0]) }}">6. Life Pensioners Not On Payroll</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByCatClass", [Auth::user()->workgroup_id, 1, 1]) }}">7. Life Local Government Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByCatClass", [Auth::user()->workgroup_id, 1, 0]) }}">8. Life Primary School Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByCatClass", [Auth::user()->workgroup_id, 0, 1]) }}">9. Deceased Local Government Pensioners</a>
                                                <a class="list-group-item" href="{{ route("report.pensionerByCatClass", [Auth::user()->workgroup_id, 0, 0]) }}">10. Deceased Primary School Pensioners</a>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Authentication & Audit Trail Reports</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="#">1. Authentication Report </a>
                                                <a class="list-group-item" href="#">2. Audit Trail Report</a>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script type="text/javascript">
        document.getElementById("reports").classList.add('active');
    </script>
@endsection


