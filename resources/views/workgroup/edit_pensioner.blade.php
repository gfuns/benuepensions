@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title" style="font-size: 16px">Edit Pensioner Personal Details</div>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('wg.updatePersonalDetails') }}">
                                @csrf

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="fileNumber"><strong>File Number</strong></label>
                                            <input type="text" name="file_number" class="form-control" id="fileNumber"
                                                placeholder="File Number" value="{{ $persData->file_number }}" required />

                                            @error('file_number')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="surname"><strong>Surname</strong></label>
                                            <input type="text" name="surname" class="form-control" id="newPassword"
                                                placeholder="Surname" value="{{ $persData->surname }}" required />

                                            @error('surname')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="firstName"><strong>First Name</strong></label>
                                            <input type="text" name="first_name" class="form-control" id="firstName"
                                                placeholder="First Name" value="{{ $persData->first_name }}" required />

                                            @error('first_name')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="otherNames"><strong>Other Names</strong></label>
                                            <input type="text" name="other_names" class="form-control" id="otherNames"
                                                placeholder="Other Names" value="{{ $persData->other_names }}" />

                                            @error('other_names')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="otherNames"><strong>Gender</strong></label>
                                            <select id="gender" name="gender" class="form-select" data-width="100%"
                                                required>
                                                <option value="">Select Gender</option>
                                                <option value="male" @if ($persData->gender == 'male') selected @endif>
                                                    Male</option>
                                                <option value="female" @if ($persData->gender == 'female') selected @endif>
                                                    Female</option>
                                            </select>

                                            @error('gender')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="dob"><strong>Date Of Birth</strong></label>
                                            <input type="date" name="date_of_birth" class="form-control" id="dob"
                                                placeholder="Date Of Birth" value="{{ $persData->dob }}" required />

                                            @error('date_of_birth')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="phoneNumber"><strong>Phone Number</strong></label>
                                            <input type="text" name="phone_number" class="form-control" id="phoneNumber"
                                                placeholder="Phone Number" value="{{ $persData->phone_number }}"
                                                required />

                                            @error('phone_number')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pensionerCategory"><strong>Pensioner Category</strong></label>
                                            <select id="pensionerCategory" name="pensioner_category" class="form-select"
                                                data-width="100%" required>
                                                <option value="">Select Category</option>
                                                <option value="life pensioner"
                                                    @if ($persData->category == 'life pensioner') selected @endif>
                                                    Life Pensioner</option>
                                                <option value="deceased" @if ($persData->category == 'deceased') selected @endif>
                                                    Deceased</option>
                                            </select>

                                            @error('pensioner_category')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="payrollStatus"><strong>Payroll Status</strong></label>
                                            <select id="payrollStatus" name="payroll_status" class="form-select"
                                                data-width="100%" required>
                                                <option value="">Select Payroll Status</option>
                                                <option value="not on payroll"
                                                    @if ($persData->payroll_status == 'not on payroll') selected @endif>
                                                    On Payroll</option>
                                                <option value="on payroll"
                                                    @if ($persData->payroll_status == 'on payroll') selected @endif>
                                                    Not On Payroll</option>
                                            </select>

                                            @error('payroll_status')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="address"><strong>Permanent Address</strong></label>
                                            <input type="text" name="permanent_address" class="form-control"
                                                id="address" placeholder="Permanent Address"
                                                value="{{ $persData->permanent_address }}" required />

                                            @error('permanent_address')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="lgao"><strong>LGA Of Origin</strong></label>
                                            <select id="lgao" name="lga" class="form-select" data-width="100%"
                                                required>
                                                <option value="">Select LGA Of Origin</option>
                                                @foreach ($lgas as $lg)
                                                    <option value="{{ $lg->lga }}"
                                                        @if ($lg->lga == $persData->lga) selected @endif>
                                                        {{ $lg->lga }}</option>
                                                @endforeach
                                            </select>

                                            @error('lga')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="bank"><strong>Bank</strong></label>
                                            <select id="bank" name="bank" class="form-select" data-width="100%"
                                                required>
                                                <option value="">Select Bank</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->bank_name }}"
                                                        @if ($bank->bank_name == $persData->bank) selected @endif>
                                                        {{ $bank->bank_name }}</option>
                                                @endforeach
                                            </select>

                                            @error('bank')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="accountNumber"><strong>Account Number</strong></label>
                                            <input type="text" name="account_number" class="form-control"
                                                id="accountNumber" placeholder="Account Number"
                                                value="{{ $persData->account_number }}" required />

                                            @error('account_number')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="bvn"><strong>Bank Verification Number (BVN)</strong></label>
                                            <input type="text" name="bvn" class="form-control" id="bvn"
                                                placeholder="Bank Verification Number (BVN)" value="{{ $persData->bvn }}"
                                                required />

                                            @error('bvn')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <input id="" type="hidden" name="pensioner_id" value="{{ $persData->id }}"
                                    class="form-control" required>

                                <div class="card-action text-center">
                                    <button type="submit" class="btn btn-primary w-75">Update Pensioner Personal
                                        Information</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mt-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title" style="font-size: 16px">Edit Pensioner Employment Details</div>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('wg.updateEmploymentInfo') }}">
                                @csrf

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="appointmentDate"><strong>Date Of First Appointment</strong></label>
                                            <input type="date" name="appointment_date" class="form-control"
                                                id="appointmentDate" placeholder="Date Of First Appointment"
                                                value="{{ $employmentData->appointment_date }}" required />

                                            @error('appointment_date')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="gradeLevel"><strong>Last Grade Level</strong></label>
                                            <input type="text" name="grade_level" class="form-control"
                                                id="gradeLevel" placeholder="Last Grade Level"
                                                value="{{ $employmentData->grade_level }}" required />

                                            @error('grade_level')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="lastStep"><strong>Last Step</strong></label>
                                            <input type="text" name="last_step" class="form-control" id="lastStep"
                                                placeholder="Last Step" value="{{ $employmentData->step }}" required />

                                            @error('last_step')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="promotionDate"><strong>Date Of Last Promotion</strong></label>
                                            <input type="date" name="promotion_date" class="form-control"
                                                id="promotionDate" placeholder="Date Of Last Promotion"
                                                value="{{ $employmentData->promotion_date }}" />

                                            @error('promotion_date')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="retirementDate"><strong>Date Of Retirement</strong></label>
                                            <input type="date" name="retirement_date" class="form-control"
                                                id="retirementDate" placeholder="Date Of Retirement"
                                                value="{{ $employmentData->retirement_date }}" />

                                            @error('retirement_date')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="dob"><strong>LGA Of Retirement</strong></label>
                                            <select id="lgar" name="lga_retired" class="form-select"
                                                data-width="100%" required>
                                                <option value="">Select LGA Of Retirement</option>
                                                @foreach ($lgas as $lg)
                                                    <option value="{{ $lg->lga }}"
                                                        @if ($lg->lga == $employmentData->lga_retired) selected @endif>
                                                        {{ $lg->lga }}</option>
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
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="rank"><strong>Rank</strong></label>
                                            <input type="text" name="rank" class="form-control" id="rank"
                                                placeholder="Rank" value="{{ $employmentData->rank }}" required />

                                            @error('rank')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="basic-url"><strong>Number Of Years Served</strong></label>
                                            <div class="input-group mb-3">
                                                <input type="text" name="years_served" class="form-control"
                                                    id="yearServed" placeholder="Number Of Years Served"
                                                    value="{{ $employmentData->years_served }} Years" required />
                                                <input type="text" name="months_served" class="form-control"
                                                    id="yearServed" placeholder="Number Of Months Served"
                                                    value="{{ $employmentData->months_served }} Months" />
                                            </div>

                                            @error('years_served')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="classification"><strong>Classification</strong></label>
                                            <select id="classification" name="classification" class="form-select"
                                                data-width="100%" required>
                                                <option value="">Select Classification</option>
                                                <option value="Local Government Staff"
                                                    @if ($employmentData->classification == 'Local Government Staff') selected @endif>
                                                    Local Government Staff</option>
                                                <option value="Primary School Teacher"
                                                    @if ($employmentData->classification == 'Primary School Teacher') selected @endif>
                                                    Primary School Teacher</option>
                                            </select>

                                            @error('classification')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <input id="" type="hidden" name="pensioner_id" value="{{ $persData->id }}"
                                    class="form-control" required>

                                <div class="card-action text-center">
                                    <button type="submit" class="btn btn-primary w-75">Update Pensioner Employment
                                        Information</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mt-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title" style="font-size: 16px">Edit Pensioner Monthly Pension Details</div>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('wg.updateMonthlyPension') }}">
                                @csrf

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="annualPension"><strong>Annual Pension</strong></label>
                                            <input type="text" name="annual_pension" class="form-control"
                                                id="annualPension" placeholder="Annual Pension"
                                                value="{{ $pensionData->annual_pension }}" oninput="validateInput(event)"
                                                required />

                                            @error('annual_pension')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="initialPension"><strong>Initial Monthly Pension</strong></label>
                                            <input type="text" name="initial_monthly_pension" class="form-control"
                                                id="initialPension" placeholder="Initial Monthly Pension"
                                                value="{{ $pensionData->initial_monthly_pension }}"
                                                oninput="validateInput(event)" required />

                                            @error('initial_monthly_pension')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="currentPension"><strong>Current Monthly Pension</strong></label>
                                            <input type="text" name="current_monthly_pension" class="form-control"
                                                id="currentPension" placeholder="Current Monthly Pension"
                                                value="{{ $pensionData->current_monthly_pension }}"
                                                oninput="validateInput(event)" required />

                                            @error('current_monthly_pension')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <input id="" type="hidden" name="pensioner_id" value="{{ $persData->id }}"
                                    class="form-control" required>

                                <div class="card-action text-center">
                                    <button type="submit" class="btn btn-primary w-75">Update Pensioner Monthly Pension
                                        Information</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mt-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title" style="font-size: 16px">Edit Pensioner Gratuity Details</div>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('wg.updateGratuityDetails') }}">
                                @csrf

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="totalGratuity"><strong>Total Gratuity</strong></label>
                                            <input type="text" name="total_gratuity" class="form-control"
                                                id="totalGratuity" placeholder="Total Gratuity"
                                                value="{{ $gratuityData->total_gratuity }}"
                                                onchange="getTotalGratuity(this.value)" oninput="validateInput(event)"
                                                required />

                                            @error('total_gratuity')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pensionArrears"><strong>Pension Arrears</strong></label>
                                            <input type="text" name="pension_arrears" class="form-control"
                                                id="pensionArrears" placeholder="Pension Arrears"
                                                value="{{ $gratuityData->pension_arrears }}"
                                                onchange="getTotalGratuity(this.value)" oninput="validateInput(event)"
                                                required />

                                            @error('pension_arrears')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="deathArrears"><strong>5 Years Death Pension
                                                    Arrears</strong></label>
                                            <input type="text" name="death_arrears" class="form-control"
                                                id="deathArrears" placeholder="5 Years Death Pension Arrears"
                                                value="{{ $gratuityData->pa_5years }}" oninput="validateInput(event)"
                                                onchange="getTotalGratuity(this.value)" required />

                                            @error('death_arrears')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pensionArrears30"><strong>Total 30% Pension
                                                    Arrears</strong></label>
                                            <input type="text" name="pension_arrears_30" class="form-control"
                                                id="pensionArrears30" placeholder="Total 30% Pension Arrears"
                                                value="{{ $gratuityData->pa_30percent }}" oninput="validateInput(event)"
                                                onchange="getTotalGratuity(this.value)" required />

                                            @error('pension_arrears_30')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pensionArrears142"><strong>Total 142% Pension
                                                    Arrears</strong></label>
                                            <input type="text" name="pension_arrears_142" class="form-control"
                                                id="pensionArrears142" placeholder="Total 142% Pension Arrears"
                                                value="{{ $gratuityData->pa_142percent }}" oninput="validateInput(event)"
                                                onchange="getTotalGratuity(this.value)" required />

                                            @error('pension_arrears_142')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pensionArrears150"><strong>Total 150% Pension
                                                    Arrears</strong></label>
                                            <input type="text" name="pension_arrears_150" class="form-control"
                                                id="pensionArrears150" placeholder="Total 150% Pension Arrears"
                                                value="{{ $gratuityData->pa_150percent }}" oninput="validateInput(event)"
                                                onchange="getTotalGratuity(this.value)" required />

                                            @error('pension_arrears_150')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="federalShare"><strong>Federal Share</strong></label>
                                            <input type="text" name="federal_share" class="form-control"
                                                id="federalShare" placeholder="Federal Share"
                                                value="{{ $gratuityData->federal_share }}" oninput="validateInput(event)"
                                                onchange="getTotalGratuity(this.value)" required />

                                            @error('federal_share')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="incrementArrears"><strong>Total Of Any Other Increment
                                                    Arrears</strong></label>
                                            <input type="text" name="increment_arrears" class="form-control"
                                                id="incrementArrears" placeholder="Total Of Any Other Increment Arrears"
                                                value="{{ $gratuityData->increment_arrears }}"
                                                oninput="validateInput(event)" onchange="getTotalGratuity(this.value)"
                                                required />

                                            @error('increment_arrears')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="grandTotal"><strong>Grand Total</strong></label>
                                            <input type="text" name="grand_total" class="form-control"
                                                id="grandTotal" placeholder="Grand Total"
                                                value="{{ $gratuityData->grand_total }}" oninput="validateInput(event)"
                                                onchange="getTotalGratuity(this.value)" required readonly />

                                            @error('grand_total')
                                                <span class="" role="alert">
                                                    <strong
                                                        style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <input id="" type="hidden" name="pensioner_id" value="{{ $persData->id }}"
                                    class="form-control" required>

                                <div class="card-action text-center">
                                    <button type="submit" class="btn btn-primary w-75">Update Pensioner Gratuity
                                        Information</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("pwdchange").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script>
        function getTotalGratuity(a) {

            var tag, dpa, pa, pa150, pa30, fes, pa142, tia;

            tag = document.getElementById("totalGratuity").value;
            tag = tag.replace(/\,/g, '');
            tag = Number(tag);

            dpa = document.getElementById("deathArrears").value;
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

            tia = document.getElementById("incrementArrears").value;
            tia = tia.replace(/\,/g, '');
            tia = Number(tia);


            var sum = tag + dpa + pa + pa150 + pa30 + fes + pa142 + tia;
            var fact = Math.pow(10, 2);
            var gt = Math.floor(sum * fact) / fact;
            // gt = gt.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            // document.getElementById('gt').readOnly = true;
            document.getElementById("grandTotal").value = gt;
        }

        function validateInput(event) {
            const input = event.target;
            let value = input.value;

            // Remove commas from the input value
            value = value.replace(/,/g, '');

            // Regular expression to match non-numeric and non-decimal characters
            const nonNumericDecimalRegex = /[^0-9.]/g;

            if (nonNumericDecimalRegex.test(value)) {
                // If non-numeric or non-decimal characters are found, remove them from the input value
                value = value.replace(nonNumericDecimalRegex, '');
            }

            // Ensure there is only one decimal point in the value
            const decimalCount = value.split('.').length - 1;
            if (decimalCount > 1) {
                value = value.replace(/\./g, '');
            }

            // Assign the cleaned value back to the input field
            input.value = value;
        }
    </script>
@endsection
