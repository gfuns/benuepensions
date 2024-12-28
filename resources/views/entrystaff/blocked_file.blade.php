@extends('entrystaff.layouts.app')
@section('content')
    <style style="text/css">
        .table>tbody>tr>td,
        .table>tbody>tr>th {
            padding: 5px 6px !important;
        }

        .betty {
            white-space: nowrap;
            font-size: 12px !important;
            vertical-align: top;
        }

        .record {
            font-size: 12px !important;
        }

        .table-background {
            background-image: url('/images/block.png');
            background-size: cover;
            /* Ensures the image covers the entire background */
            background-position: center;
            /* Centers the image */
            background-repeat: no-repeat;
            /* Avoids repetition of the image */
            padding: 10px;
            z-index: 200;
            /* Optional: Adds padding around the table */
            /* Optional: Adds padding around the table */
        }

        .table-background table {
            background: rgba(255, 255, 255, 0.85);
            /* Slight transparency for the table */
            border-collapse: separate;
            /* Ensures proper padding with transparency */
            border-spacing: 0;
        }
    </style>

    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Payment History</div>
                        </div>

                        <div class="card-body">
                            <div class="">
                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>File Number</th>
                                                <td>{{ $pensioner->file_number }} </td>
                                                <th>Total Gratuity Owed</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->total_gratuity, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Full Name</th>
                                                <td> {{ $pensioner->surname . ', ' . $pensioner->first_name . ' ' . $pensioner->other_names }}
                                                </td>
                                                <th>Total Pension Arrears Owed</th>
                                                <td> &#8358;{{ number_format($pensioner->gratuity->pension_arrears, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Total Amount Owed</th>
                                                <td>&#8358;{{ number_format($pensioner->config->total, 2) }} </td>
                                                <th>Amount Collected After Retirement</th>
                                                <td>&#8358;{{ number_format($pensioner->config->amount_collected, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="color:red">Comment</th>
                                                <th colspan="2" style="color:red">Overpaid Amount Collected After
                                                    Retirement by Pensioner is Yet To Be Cleared.</th>
                                                <td><button class="btn btn-primary btn-xs" data-bs-toggle="modal"
                                                        data-bs-target="#viewReport" data-backdrop="static">View
                                                        Report</button></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>

                                <div class="p-4 col-md-12">
                                    <div class="p-2" style="background: #2A3F54; color: white">
                                        PAYMENT HISTORY</div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered"
                                            style="background-image: url({{ asset('images/block.png') }}); background-size: cover; z-index: 900; background-repeat: no-repeat">

                                            <thead>
                                                <tr>
                                                    <td class="betty" rowspan="2"><strong>S/No</strong></td>
                                                    <td class="betty" rowspan="2"><strong>Date Paid</strong>
                                                    </td>
                                                    <td class="betty" rowspan="2"><strong>Beneficiary</strong>
                                                    </td>
                                                    <td class="betty" rowspan="2"><strong>Bank</strong></td>
                                                    <td class="betty" rowspan="2"><strong>Account Number</strong>
                                                    </td>
                                                    <td class="betty text-center" colspan="2"><strong>Description Of
                                                            Payment</strong></td>
                                                    <td class="betty" rowspan="2"><strong>P.V. Number</strong>
                                                    </td>
                                                    <td class="betty text-center" colspan="2"><strong>Amount
                                                            Paid</strong></td>
                                                    <td class="betty text-center" colspan="2"><strong>Balance</strong>
                                                    </td>
                                                    <td class="betty text-center" rowspan="2"><strong>Net
                                                            Balance</strong></td>
                                                </tr>
                                                <tr style="font-size: 8px">
                                                    <td class="betty text-center"><strong>Gratuity</strong></td>
                                                    <td class="betty text-center"><strong>Pension Arrears</strong></td>
                                                    <td class="betty"><strong>Gratuity</strong></td>
                                                    <td class="betty"><strong>Pension Arrears</strong></td>
                                                    <td class="betty"><strong>Gratuity</strong></td>
                                                    <td class="betty"><strong>Pension Arrears</strong></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                </tr>

                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                </tr>

                                                <tr>
                                                    <td colspan="5" style="text-align: right; font-weight: bold">TOTAL
                                                    </td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp; </td>
                                                    <td>&nbsp; </td>
                                                    <td>&nbsp; </td>
                                                    <td>&nbsp; </td>
                                                    <td>&nbsp; </td>
                                                    <td>&nbsp; </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>



                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="viewReport" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title mb-0" id="newCatgoryLabel">
                        Summary Report of Deductions For Pensioner with File Number {{ $pensioner->file_number }}
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">

                            <tr>
                                <th class="betty" colspan="3" style="background: #ccc;">Before Deductions </th>
                            </tr>

                        <tbody>
                            <tr>
                                <td class="betty" width="30%">Total Gratuity Owed</td>
                                <td class="betty">&#8358; {{ number_format($pensioner->gratuity->total_gratuity, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="betty" width="30%">Total Pension Arrears Owed</td>
                                <td class="betty">&#8358; {{ number_format($pensioner->gratuity->pension_arrears, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td class="betty" width="30%">Total Amount Owed</td>
                                <td class="betty">&#8358; {{ number_format($pensioner->config->total, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="betty" width="30%">Amount Collected After Retirement</td>
                                <td class="betty">&#8358; {{ number_format($pensioner->config->amount_collected, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="col-md-12">
                        <hr />
                    </div>
                    <table class="table table-bordered">

                            <tr>
                                <th class="betty" colspan="3" style="background: #ccc; ">After Deductions </th>
                            </tr>

                        <tbody>
                            <tr>
                                <td class="betty" width="30%">Amount Collected After Retirement Deducted</td>
                                <td class="betty">&#8358; {{ number_format($totals, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="betty" width="30%">Pensioner Indebtedness</td>
                                <td class="betty">&#8358; {{ number_format(abs($balance), 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script type="text/javascript">
        document.getElementById("pay").classList.add('active');
        document.getElementById("payments").classList.add('show');
        document.getElementById("history").classList.add('active');
    </script>
@endsection
