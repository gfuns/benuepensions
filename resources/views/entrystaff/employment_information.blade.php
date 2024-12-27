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
                                <div class="step active">
                                    <div class="circle">2</div>
                                    <div class="text">Step 2</div>
                                    <div class="text">Employment Information</div>
                                </div>
                                <div class="step">
                                    <div class="circle">3</div>
                                    <div class="text">Step 3</div>
                                    <div class="text">Pension Information</div>
                                </div>
                                <div class="step">
                                    <div class="circle">4</div>
                                    <div class="text">Step 4</div>
                                    <div class="text">Gratuity Information</div>
                                </div>
                                <div class="step">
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
                                <form method="POST" action="{{ route('de.storeEmploymentInfo') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Date Of First Appointment
                                                        Number <span style="color: red">*</span></strong></label>
                                                <input type="date" name="appointment_date" class="form-control"
                                                    id="appointmentDate" placeholder="Date Of First Appointment"
                                                    value="" required />

                                                @error('appointment_date')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Number of Years Served <span
                                                            style="color: red">*</span></strong></label>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <input type="text" name="years" class="form-control"
                                                            id="years" placeholder="Years" required />
                                                    </div>

                                                    <div class="col-6">

                                                        <input type="text" name="month" class="form-control"
                                                            id="month" placeholder="Month" required />
                                                    </div>

                                                    @error('years_served')
                                                        <span class="" role="alert">
                                                            <strong
                                                                style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                @error('payroll_status')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Date of Last Promotion <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="date" name="last_promotion" class="form-control"
                                                    id="lastPromotion" placeholder="Date of Last Promotion" value=""
                                                    required />

                                                @error('last_promotion')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="newPassword"><strong>Classification <span
                                                            style="color: red">*</span></strong></label>
                                                <select id="classification" name="classification" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select Classification</option>
                                                    <option value="Local Government Staff">Local Government Staff</option>
                                                    <option value="Primary School Teacher">Primary School Teacher</option>
                                                </select>

                                                @error('classification')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Retirement Date <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="date" name="retirement_date" class="form-control"
                                                    id="retirementDate" placeholder="Retirement Date" value=""
                                                    required />

                                                @error('retirement_date')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Rank Retired With <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="text" name="rank" class="form-control" id="rank"
                                                    placeholder="Rank Retired With" required />

                                                @error('rank')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>LGA Of Retirement <span
                                                    style="color: red">*</span></strong></label>
                                                <select id="lgar" name="lga_retired" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select LGA</option>
                                                    @foreach ($lgas as $lga)
                                                        <option value="{{ $lga->lga }}">{{ $lga->lga }}</option>
                                                    @endforeach
                                                </select>

                                                @error('lga_retired')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>LGA Of Origin <span
                                                            style="color: red">*</span></strong></label>
                                                <select id="lgao" name="lga_origin" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select LGA</option>
                                                    @foreach ($lgas as $lga)
                                                        <option value="{{ $lga->lga }}">{{ $lga->lga }}</option>
                                                    @endforeach
                                                </select>

                                                @error('lga_origin')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Last Grade Level and Step <span
                                                            style="color: red">*</span></strong></label>

                                                <div class="row">
                                                    <div class="col-6">
                                                        <input type="text" name="grade_level" class="form-control"
                                                            id="grade" placeholder="Grade Level" required />
                                                    </div>

                                                    <div class="col-6">

                                                        <input type="text" name="step" class="form-control"
                                                            id="step" placeholder="Step" required />
                                                    </div>

                                                    @error('grade')
                                                        <span class="" role="alert">
                                                            <strong
                                                                style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>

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

    <script type="text/javascript">
        document.getElementById("capture").classList.add('active');
    </script>
@endsection

@section('customjs')
@endsection
