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
                                            <a class="list-group-item" href="#">Template 1
                                                <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                            </a>
                                            <a class="list-group-item" href="#">Template 1
                                                <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                            </a>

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
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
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
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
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
                                                <h6 class=" fw-bold text-left">Distribution Metrics</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Audit Trail Reports</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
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


