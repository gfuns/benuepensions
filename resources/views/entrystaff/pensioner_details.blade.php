@extends('entrystaff.layouts.app')
@section('content')
    <style style="text/css">
        .table>tbody>tr>td,
        .table>tbody>tr>th {
            padding: 10px 12px !important;
        }
    </style>

    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Pensioner Details</h4>

                                <button class="btn btn-primary ms-auto btn-sm">
                                    <a
                                        href="{{ route('de.printPensionerSlip', [$pensioner->workgroup_id, $pensioner->id]) }}" style="text-decoration: none; color:white">
                                        <i class="fa fa-print"></i>
                                        Print Slip
                                    </a>
                                </button>

                            </div>
                        </div>

                        <div class="card-body">
                            <div class="">
                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="betty" colspan="34" style="background: #2A3F54; color: white">
                                                    PERSONAL INFORMATION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th width="30%">File Number</th>
                                                <td width="50%">{{ $pensioner->file_number }} </td>
                                                <td rowspan="12" style="vertical-align: top"><img
                                                        src="{{ $pensioner->face_capture == 0 ? asset('images/user.png') : $pensioner->passport }}" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Full Name</th>
                                                <td> {{ $pensioner->surname . ', ' . $pensioner->first_name . ' ' . $pensioner->other_names }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Date Of Birth</th>
                                                <td>{{ date_format(new DateTime($pensioner->dob), 'jS F, Y') }} </td>
                                            </tr>
                                            <tr>
                                                <th>Phone Number</th>
                                                <td> {{ $pensioner->phone_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Gender</th>
                                                <td>{{ ucwords($pensioner->gender) }} </td>
                                            </tr>
                                            <tr>
                                                <th>Life Status</th>
                                                <td> {{ ucwords($pensioner->category) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Is Pensioner On Pay Roll?</th>
                                                <td>{{ ucwords($pensioner->payroll_status) }} </td>
                                            </tr>
                                            <tr>
                                                <th>Permanent Address</th>
                                                <td> {{ $pensioner->permanent_address }}</td>
                                            </tr>
                                            <tr>
                                                <th>Next Of Kin's Name</th>
                                                <td>{{ $pensioner->nok->surname . ', ' . $pensioner->nok->first_name . ' ' . $pensioner->nok->other_names }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Next Of Kin's Phone Number</th>
                                                <td> {{ $pensioner->nok->phone_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Relationship With Next Of Kin's</th>
                                                <td>{{ $pensioner->nok->relationship }} </td>
                                            </tr>
                                            <tr>
                                                <th>Next Of Kin's Address</th>
                                                <td> {{ $pensioner->nok->contact_address }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>

                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="betty" colspan="34" style="background: #2A3F54; color: white">
                                                    EMPLOYMENT INFORMATION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th width="30%">Date Of First Appointment</th>
                                                <td>{{ date_format(new DateTime($pensioner->employment->appointment_date), 'jS F, Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Retirement Date</th>
                                                <td>{{ date_format(new DateTime($pensioner->employment->retirement_date), 'jS F, Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Number Of Years Served</th>
                                                <td>{{ $pensioner->employment->years_served }}
                                                    Years / {{ $pensioner->employment->months_served }} Months</th>
                                            </tr>
                                            <tr>
                                                <th>Classification</th>
                                                <td> {{ $pensioner->employment->classification }}</td>
                                            </tr>
                                            <tr>
                                                <th>Rank</th>
                                                <td>{{ $pensioner->employment->rank }} </td>
                                            </tr>
                                            <tr>
                                                <th>Grade Level/Step</th>
                                                <td> {{ $pensioner->employment->grade_level }} /
                                                    {{ $pensioner->employment->step }}</td>
                                            </tr>
                                            <tr>
                                                <th>Date Of Last Promotion</th>
                                                <td>{{ date_format(new DateTime($pensioner->employment->promotion_date), 'jS F, Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>L.G.A Of Retirement</th>
                                                <td> {{ $pensioner->employment->lga_retired }}</td>
                                            </tr>
                                            <tr>
                                                <th>L.G.A Of Origin</th>
                                                <td> {{ $pensioner->employment->lga_origin }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>

                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="betty" colspan="34" style="background: #2A3F54; color: white">
                                                    PENSION INFORMATION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th width="30%">Pension Per Annum</th>
                                                <td>&#8358;{{ number_format($pensioner->pension->annual_pension, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Initial Monthly Pension</th>
                                                <td>&#8358;{{ number_format($pensioner->pension->initial_monthly_pension, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Current Monthly Pension</th>
                                                <td>&#8358;{{ number_format($pensioner->pension->current_monthly_pension, 2) }}
                                                    </th>
                                            </tr>
                                            <tr>
                                                <th>Bank</th>
                                                <td> {{ $pensioner->bank }}</td>
                                            </tr>
                                            <tr>
                                                <th>Account Number</th>
                                                <td>{{ $pensioner->account_number }} </td>
                                            </tr>
                                            <tr>
                                                <th>Bank Verification Number (BVN)</th>
                                                <td> {{ $pensioner->bvn }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>

                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="betty" colspan="34" style="background: #2A3F54; color: white">
                                                    GRATUITY INFORMATION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th width="30%">Total Amount Of Gratuity</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->total_gratuity, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>5 Years Death Pension Arrears</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->pa_5years, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Pension Arrears If Any</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->pension_arrears, 2) }}
                                                    </th>
                                            </tr>
                                            <tr>
                                                <th>Total 150% Pension Arrears</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->pa_150percent, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total 30% Pension Arrears</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->pa_30percent, 2) }} </td>
                                            </tr>
                                            <tr>
                                                <th>Federal Share If Any</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->federal_share, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total 142% Pension Arrears</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->pa_142percent, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Total Of Any Other Increment Arrears</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->increment_arrears, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Grand Total</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->grand_total, 2) }} </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>

                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered"
                                        style="margin-bottom: 100px">
                                        <thead>
                                            <tr>
                                                <th class="betty" colspan="34" style="background: #2A3F54; color: white">
                                                    UPLOADED DOCUMENTS</th>
                                            </tr>
                                        </thead>
                                        <tr>
                                            <th>S/No.</th>
                                            <th>Document Title</th>
                                            <th>Uploaded By</th>
                                            <th>Date Uploaded</th>
                                            <th>Action</th>
                                        </tr>
                                        <tbody>
                                            @foreach ($documents as $doc)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $doc->document_title }}</td>
                                                    <td>{{ $doc->user->surname . ' ' . $doc->user->first_name }}</td>
                                                    <td>{{ date_format($doc->created_at, 'jS, M, Y') }}</td>
                                                    <td class="align-middle">
                                                        <button class="btn  btn-xs" type="button" data-bs-toggle="modal"
                                                            data-bs-target="#viewDocument" data-backdrop="static"
                                                            data-myid="{{ $doc->id }}"
                                                            data-document="{{ $doc->document }}"
                                                            style="background: #2A3F54; color: white">
                                                            View Document
                                                        </button>

                                                    </td>

                                                </tr>
                                            @endforeach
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


    <div class="modal fade" id="viewDocument" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title mb-0" id="newCatgoryLabel">
                        View Document
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <div class="modal-body">
                    <center><img src="" id="image" class="img-fluid img-responsive" /></center>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("captured").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script type="text/javascript">
        document.getElementById("btnPrint").onclick = function() {
            printElement(document.getElementById("printThis"));
        }

        function printElement(elem) {
            var domClone = elem.cloneNode(true);

            var $printSection = document.getElementById("printSection");

            if (!$printSection) {
                var $printSection = document.createElement("div");
                $printSection.id = "printSection";
                document.body.appendChild($printSection);
            }

            $printSection.innerHTML = "";
            $printSection.appendChild(domClone);
            window.print();
        }
    </script>
@endsection
