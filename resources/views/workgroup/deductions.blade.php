@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Deductions For {{ $workGroup->workgroup }}</h4>
                                @if (app('Menu')->canCreate(Auth::user()->role_id, 7) == true)
                                    <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight">
                                        <i class="fa fa-plus"></i>
                                        New Deduction
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="add-row" class="display table table-hover">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">Deduction Name</td>
                                            <td class="th">Deduction Code</td>
                                            <td class="th">Statutory?</td>
                                            <td class="th">Status</td>
                                            @if (app('Menu')->canEdit(Auth::user()->role_id, 7) == true)
                                                <td class="th">Action</td>
                                            @endif
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($deductions as $ded)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td style="white-space: nowrap">{{ $ded->deduction_name }}</td>
                                                <td>{{ $ded->deduction_code }}</td>
                                                <td>
                                                    @if ($ded->statutory == 1)
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">Yes</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">No</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($ded->status == 'active')
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($ded->status) }}</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($ded->status) }}</span>
                                                    @endif
                                                </td>
                                                @if (app('Menu')->canEdit(Auth::user()->role_id, 7) == true)
                                                    <td class="align-middle">
                                                        <div class="btn-group dropdown">
                                                            <button class="btn btn-primary btn-sm dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu" style="">
                                                                <li>
                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="offcanvas"
                                                                        data-bs-target="#updateDeduction"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $ded->id }}"
                                                                        data-deductionname="{{ $ded->deduction_name }}"
                                                                        data-deductioncode="{{ $ded->deduction_code }}"
                                                                        data-statutory="{{ $ded->statutory }}"
                                                                        data-union="{{ $ded->union }}"
                                                                        data-contributenlc="{{ $ded->contributes_nlc }}"
                                                                        data-bank="{{ $ded->bank }}"
                                                                        data-accountname="{{ $ded->account_name }}"
                                                                        data-accountnumber="{{ $ded->account_number }}"
                                                                        data-status="{{ $ded->status }}"data-configtype="{{ $ded->config_type }}"
                                                                        data-percentage="{{ $ded->percentage_computation }}"
                                                                        data-amount="{{ $ded->amount }}"><i
                                                                            class="fa fa-edit dropdown-item-icon"></i> Edit
                                                                        Deduction</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                @endif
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


    @if (app('Menu')->canCreate(Auth::user()->role_id, 7) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel">Add New Deduction</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form class="needs-validation" method="post" action="{{ route('admin.storeWorkgroupDeduction') }}">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Deduction Name</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="" type="text" name="deduction_name" class="form-control"
                                    placeholder="Enter Deduction Name" required>
                                <div class="invalid-feedback">Please provide deduction name.</div>
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Deduction Code</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="" type="text" name="deduction_code" class="form-control"
                                    placeholder="Enter Work Deduction Code" required>
                                <div class="invalid-feedback">Please provide work deduction code.</div>
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Is Deduction Statutory?</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="statutory" name="statutory" class="form-select" data-width="100%" required>
                                    <option value="">Select An Option</option>
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                                <div class="invalid-feedback">Please select a response.</div>
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Is Deduction For Union?</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="union" name="union" class="form-select" data-width="100%" required>
                                    <option value="">Select An Option</option>
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                                <div class="invalid-feedback">Please select a response.</div>
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Does Deduction Contribute For NLC?</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="nlc" name="contributes_to_nlc" class="form-select" data-width="100%"
                                    required>
                                    <option value="">Select An Option</option>
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                                <div class="invalid-feedback">Please select a response.</div>
                            </div>


                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Configuration Type</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="configType" name="config_type" class="form-select" data-width="100%"
                                    required>
                                    <option value="">Select Configuration Type</option>
                                    <option value="Fixed">Fixed</option>
                                    <option value="Percentage">Pecentage of Monthly Pension</option>
                                </select>
                                <div class="invalid-feedback">Please select configuration type.</div>
                            </div>

                            <div id="camo" class="row" style="display: none">
                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Amount</strong> <span
                                            class="text-danger">*</span></label>
                                    <input id="amount" type="text" name="amount" class="form-control"
                                        placeholder="Enter Amount" oninput="validateInput(event)">
                                    <div class="invalid-feedback">Please enter amount.</div>
                                </div>
                            </div>

                            <div id="cper" class="row" style="display: none">
                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Percentage</strong> <span
                                            class="text-danger">*</span></label>
                                    <input id="percentage" type="text" name="percentage" class="form-control"
                                        placeholder="Enter Percentage" oninput="validateInput(event)">
                                    <div class="invalid-feedback">Please enter percentage.</div>
                                </div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Bank</strong></label>
                                <select id="selBank" name="bank" class="form-select" data-width="100%">
                                    <option value="">Select Bank</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select bank.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Account Name</strong></label>
                                <input id="" type="text" name="account name" class="form-control"
                                    placeholder="Enter Account Name">
                                <div class="invalid-feedback">Please provide account name.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Account Number</strong></label>
                                <input id="" type="text" name="account number" class="form-control"
                                    placeholder="Enter Account Number">
                                <div class="invalid-feedback">Please provide account number.</div>
                            </div>

                            <input id="" type="hidden" name="workgroup_id" class="form-control"
                                value="{{ $workGroup->id }}" required>

                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Add Deduction</button>
                                <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                    aria-label="Close">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if (app('Menu')->canEdit(Auth::user()->role_id, 7) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="updateDeduction" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel"> Update Deduction Information</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form class="needs-validation" novalidate method="post"
                        action="{{ route('admin.updateWorkgroupDeduction') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Deduction Name<strong> <span
                                                class="text-danger">*</span></label>
                                <input id="deduction" type="text" name="deduction_name" class="form-control"
                                    placeholder="Enter Deduction Name" required>
                                <div class="invalid-feedback">Please provide deduction name.</div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-12 col-md-6">
                                    <label class="form-label"><strong>Deduction Code</strong> <span
                                            class="text-danger">*</span></label>
                                    <input id="code" type="text" name="deduction_code" class="form-control"
                                        placeholder="Enter Work Deduction Code" required>
                                    <div class="invalid-feedback">Please provide work deduction code.</div>
                                </div>


                                <div class="mb-3 col-12 col-md-6">
                                    <label class="form-label"><strong>Is Deduction Statutory?</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dstatutory" name="statutory" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select An Option</option>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a response.</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-12 col-md-6">
                                    <label class="form-label"><strong>Is Deduction For Union?</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dunion" name="union" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select An Option</option>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a response.</div>
                                </div>

                                <div class="mb-3 col-12 col-md-6">
                                    <label class="form-label"><strong>Does Deduction Contribute For NLC?</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dnlc" name="contributes_to_nlc" class="form-select"
                                        data-width="100%" required>
                                        <option value="">Select An Option</option>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a response.</div>
                                </div>
                            </div>


                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Configuration Type</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="uconfigType" name="config_type" class="form-select" data-width="100%"
                                    required>
                                    <option value="">Select Configuration Type</option>
                                    <option value="Fixed">Fixed</option>
                                    <option value="Percentage">Pecentage of Monthly Pension</option>
                                </select>
                                <div class="invalid-feedback">Please select configuration type.</div>
                            </div>

                            <div id="uamo" class="row" style="display: none">
                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Amount</strong> <span
                                            class="text-danger">*</span></label>
                                    <input id="uamount" type="text" name="amount" class="form-control"
                                        placeholder="Enter Amount" oninput="validateInput(event)">
                                    <div class="invalid-feedback">Please enter amount.</div>
                                </div>
                            </div>

                            <div id="uper" class="row" style="display: none">
                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Percentage</strong> <span
                                            class="text-danger">*</span></label>
                                    <input id="upercentage" type="text" name="percentage" class="form-control"
                                        placeholder="Enter Percentage" oninput="validateInput(event)">
                                    <div class="invalid-feedback">Please enter percentage.</div>
                                </div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Bank</strong></label>
                                <select id="bank" name="bank" class="form-select" data-width="100%">
                                    <option value="">Select Bank</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please provide bank.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Account Name</strong></label>
                                <input id="accountname" type="text" name="account name" class="form-control"
                                    placeholder="Enter Account Name">
                                <div class="invalid-feedback">Please provide account name.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Account Number</strong></label>
                                <input id="accountno" type="text" name="account number" class="form-control"
                                    placeholder="Enter Account Number">
                                <div class="invalid-feedback">Please provide account number.</div>
                            </div>

                            <input id="myid" type="hidden" name="deduction_id" class="form-control"
                                value="" required>

                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Save Changes</button>
                                <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                    aria-label="Close">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script type="text/javascript">
        document.getElementById("config").classList.add('show');
        document.getElementById("deductions").classList.add('active');
    </script>
@endsection
