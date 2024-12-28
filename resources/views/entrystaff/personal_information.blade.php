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
                                <div class="step">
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
                                <form method="POST" action="{{ route('de.storePersonalInfo') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Pensioner's File
                                                        Number <span style="color: red">*</span></strong></label>
                                                <input type="text" name="file_number" class="form-control"
                                                    id="fileNumber" placeholder="Pensioner's File Number"
                                                    value="{{ $pensioner->file_number }}" readonly />

                                                @error('file_number')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Is Pensioner On
                                                        Payroll? <span style="color: red">*</span></strong></label>
                                                <select id="payrollStatus" name="payroll_status" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select Payroll Status</option>
                                                    <option value="on payroll">On Payroll</option>
                                                    <option value="not on payroll">Not On Payroll</option>
                                                </select>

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
                                                <label for="confirmPassword"><strong>Surname <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="text" name="surname" class="form-control" id="surname"
                                                    placeholder="Surname" value="{{ $pensioner->surname }}" readonly />

                                                @error('surname')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="newPassword"><strong>Permanent Address <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="text" name="permanent_address" class="form-control"
                                                    id="permanentAddress" placeholder="Permanent Address" required />

                                                @error('permanent_address')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>First Name <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="text" name="first_name" class="form-control" id="firstName"
                                                    placeholder="First Name" value="{{ $pensioner->first_name }}"
                                                    readonly />

                                                @error('first_name')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Next Of Kin's Surname <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="text" name="nok_surname" class="form-control"
                                                    id="nokSurname" placeholder="Next Of Kin's Surname" required />

                                                @error('nok_surname')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Other Names</strong></label>
                                                <input type="text" name="other_names" class="form-control"
                                                    id="otherNames" value="{{ $pensioner->other_names }}"
                                                    placeholder="Other Names" />

                                                @error('other_names')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Next Of Kin's First
                                                        Name <span style="color: red">*</span></strong></label>
                                                <input type="text" name="nok_first_name" class="form-control"
                                                    id="nokFName" placeholder="Next Of Kin's First Name" required />

                                                @error('nok_first_name')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Gender <span
                                                            style="color: red">*</span></strong></label>
                                                <select id="gender" name="gender" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select Gender</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                </select>

                                                @error('gender')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Next Of Kin's Other
                                                        Names</strong></label>
                                                <input type="text" name="nok_other_names" class="form-control"
                                                    id="nokOtherNames" placeholder="Next Of Kin's Other Names" />

                                                @error('nok_other_names')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Date Of Birth <span
                                                            style="color: red">*</span></strong></label>
                                                <input type="date" name="dob" class="form-control" id="dob"
                                                    placeholder="Date Of Birth" required />

                                                @error('dob')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Next Of Kin's Phone
                                                        Number </strong></label>
                                                <input type="text" name="nok_phone" class="form-control"
                                                    id="nokPhone" placeholder="Next Of Kin's Phone Number" />

                                                @error('nok_phone')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>



                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Phone Number </strong></label>
                                                <input type="text" name="phone_number" class="form-control"
                                                    id="phoneNumber" placeholder="Phone Number" />

                                                @error('phone_number')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>




                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Relationship With Next Of
                                                        Kin <span style="color: red">*</span></strong></label>
                                                <select id="nokRelationship" name="nok_relationship" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select Relationship Type</option>
                                                    <option value="Husband">Husband</option>
                                                    <option value="Wife">Wife</option>
                                                    <option value="Son">Son</option>
                                                    <option value="Daughter">Daughter</option>
                                                    <option value="Brother">Brother</option>
                                                    <option value="Sister">Sister</option>
                                                    <option value="Father">Father</option>
                                                    <option value="Mother">Mother</option>
                                                </select>

                                                @error('nok_relationship')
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
                                                <label for="confirmPassword"><strong>Next of Kin's Contact
                                                        Address <span style="color: red">*</span></strong></label>
                                                <input type="text" name="nok_address" class="form-control"
                                                    id="nokAddress" placeholder="Next of Kin's Contact Address"
                                                    required />

                                                @error('nok_address')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="confirmPassword"><strong>Life Status <span
                                                            style="color: red">*</span></strong></label>
                                                <select id="lifeStatus" name="life_status" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="">Select Pensioner Life Status</option>
                                                    <option value="life pensioner">Life Pensioner</option>
                                                    <option value="deceased">Deceased Pensioner</option>
                                                </select>

                                                @error('life_status')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <input type="hidden" name="upload_id" value="{{ $pensioner->id }}" />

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
