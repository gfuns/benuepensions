@extends('entrystaff.layouts.app')
@section('content')
    <style style="text/css">
        .stepper .step {
            width: 33%;
            text-align: center;
            position: relative;
        }

        .stepper .step::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            transform: translateY(-50%);
            z-index: 1;
        }

        .stepper .step:first-child::before {
            width: 50%;
            left: 50%;
        }

        .stepper .step:last-child::before {
            width: 50%;
        }

        .stepper .step .circle {
            position: relative;
            z-index: 2;
            width: 30px;
            height: 30px;
            line-height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #6c757d;
            margin: 0 auto 10px;
        }

        .stepper .step.active .circle,
        .stepper .step.completed .circle {
            background: #007bff;
            color: white;
        }

        .stepper .step.active .text,
        .stepper .step.completed .text {
            color: #007bff;
            font-weight: bold;
        }

        .text {
            font-size: 12px;
        }
    </style>

    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Pensioner Data Capture</div>
                        </div>

                        <div class="card-body">

                            <div class="stepper d-flex justify-content-between align-items-center">
                                <div class="step completed">
                                    <div class="circle">1</div>
                                    <div class="text">Step 1</div>
                                    <div class="text">Personal Information</div>
                                </div>
                                <div class="step completed">
                                    <div class="circle">2</div>
                                    <div class="text">Step 2</div>
                                    <div class="text">Employment Information</div>
                                </div>
                                <div class="step completed">
                                    <div class="circle">3</div>
                                    <div class="text">Step 3</div>
                                    <div class="text">Pension Information</div>
                                </div>
                                <div class="step completed">
                                    <div class="circle">4</div>
                                    <div class="text">Step 4</div>
                                    <div class="text">Gratuity Information</div>
                                </div>
                                <div class="step active">
                                    <div class="circle">5</div>
                                    <div class="text">Step 5</div>
                                    <div class="text">Document Upload</div>
                                </div>
                                <div class="step">
                                    <div class="circle">6</div>
                                    <div class="text">Step 6</div>
                                    <div class="text">Preview Data Captured</div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <p class="ms-2"><strong>Please Note: All Fields Marked ( <span style="color:red">*</span>
                                        ) are Compulsory.</strong></p>
                                <div class="ms-4 col-12">
                                    <form method="post" action="{{ route('de.storeDocument') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div>

                                            <div class="mb-3 col-12 col-md-4">
                                                <label class="form-label"><strong>Document Title <span
                                                            style="color: red">*</span></strong></label>
                                                <select id="documentTitle" name="document_title" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select Document Title</option>
                                                    <option value="Identity Card">Identity Card</option>
                                                    <option value="First Appointment Letter">First Appointment Letter
                                                    </option>
                                                    <option value="Last Promotion Letter">Last Promotion Letter</option>
                                                    <option value="Retirement Letter">Retirement Letter</option>
                                                    <option value="Screening Form">Screening Form</option>
                                                    <option value="Computation Form (Auditor General)">Computation Form
                                                        (Auditor General)</option>

                                                </select>
                                            </div>

                                            <div class="mb-3 col-12 col-md-4">
                                                <label class="form-label"><strong>Document <span
                                                            style="color: red">*</span></strong></label>
                                                <input id="cascore" type="file" name="document" class="form-control"
                                                    placeholder="Upload Document" required>
                                            </div>

                                            <input type="hidden" name="pensioner_id" value="{{ $pensioner->id }}" />

                                            <div class="mb-3 col-12 col-md-6">
                                                <button class="btn btn-primary btn-sm">Upload Document</button>
                                            </div>

                                        </div>

                                    </form>
                                </div>

                                <hr />


                                <div class="mt-5 table-responsive">
                                    <table class="table table-hover table-centered" style="margin-bottom: 100px">
                                        <thead>
                                            <tr>
                                                <th>S/No.</th>
                                                <th>Document Title</th>
                                                <th>Uploaded By</th>
                                                <th>Date Uploaded</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($documents as $doc)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $doc->document_title }}</td>
                                                    <td>{{ $doc->user->surname . ' ' . $doc->user->first_name }}</td>
                                                    <td>{{ date_format($doc->created_at, 'jS, M, Y') }}</td>


                                                    <td class="align-middle">
                                                        <div class="btn-group dropdown">
                                                            <button class="btn btn-primary btn-sm dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu" style="">
                                                                <a class="dropdown-item mb-2" href="#"
                                                                    data-bs-toggle="modal" data-bs-target="#viewDocument"
                                                                    data-backdrop="static" data-myid="{{ $doc->id }}"
                                                                    data-document="{{ $doc->document }}"></i>View
                                                                    Document</a>
                                                            </ul>
                                                        </div>

                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <form method="post" action="{{ route('de.initiatePreview') }}">
                                    @csrf

                                    <input type="hidden" name="pensioner_id" value="{{ $pensioner->id }}" />
                                    <div class="card-action">
                                        <button type="submit" class="btn btn-primary pull-right">Submit And
                                            Proceed</button>
                                    </div>
                                </form>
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
        document.getElementById("capture").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script type="text/javascript">
        // Usage on an input field
        document.getElementById("totalGratuity").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears5").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears150").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears30").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("federalShare").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears142").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("otherIncrenentArrears").addEventListener("keydown", allowOnlyNumbersAndDecimal);
    </script>


    <script type="text/javascript">
        function getTotalGratuity(a) {
            var tag, dpa, pa, pa150, pa30, fes, pa142, tia;

            tag = document.getElementById("totalGratuity").value;
            tag = tag.replace(/\,/g, '');
            tag = Number(tag);

            dpa = document.getElementById("pensionArrears5").value;
            dpa = dpa.replace(/\,/g, '');
            dpa = Number(dpa);

            pa = document.getElementById("pensionArrears").value;
            pa = pa.replace(/\,/g, '');
            pa = Number(pa);

            pa150 = document.getElementById("pensionArrears150").value;
            pa150 = pa150.replace(/\,/g, '');
            pa150 = Number(pa150);

            pa30 = document.getElementById("pensionArrears30").value;
            pa30 = pa30.replace(/\,/g, '');
            pa30 = Number(pa30);

            fes = document.getElementById("federalShare").value;
            fes = fes.replace(/\,/g, '');
            fes = Number(fes);

            pa142 = document.getElementById("pensionArrears142").value;
            pa142 = pa142.replace(/\,/g, '');
            pa142 = Number(pa142);

            tia = document.getElementById("otherIncrenentArrears").value;
            tia = tia.replace(/\,/g, '');
            tia = Number(tia);


            var sum = tag + dpa + pa + pa150 + pa30 + fes + pa142 + tia;
            var fact = Math.pow(10, 2);
            var gt = Math.floor(sum * fact) / fact;
            gt = gt.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            // document.getElementById('gt').readOnly = true;
            document.getElementById("grandTotal").value = gt;
        }
    </script>
@endsection
