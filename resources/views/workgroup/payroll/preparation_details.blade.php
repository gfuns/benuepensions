@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Payroll Details</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            @if (Auth::user()->payroll_rights == 'authorization' && $payroll->approval_flow == 'awaiting authorization')
                                <div class="mb-4">
                                    <p style="color:black"><strong>ACCOUNT BALANCE:
                                            &#8358;{{ number_format($accountBalance, 2) }}</strong></p>
                                    @if ($payroll->net_pay > $accountBalance)
                                        <span style="color:red"><u>Please Note:</u> The above account balance cannot satisfy
                                            this payroll run.</span>
                                    @endif
                                </div>
                            @endif
                            <div class="col-lg-8 mb-5">
                                <div class="table-responsive">
                                    <table class="table mb-0 text-nowrap table-bordered"
                                        style="border: 1px solid #e2e8f0; font-size:13px">
                                        <thead>
                                            <tr>
                                                <td class=""><strong>Period</strong></td>
                                                <td class="">
                                                    {{ $payroll->period }}</td>
                                            </tr>

                                            <tr>
                                                <td class=""><strong>Head Count</strong>
                                                </td>
                                                <td class="">{{ number_format($payroll->head_count, 0) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class=""><strong>Gross Pay</strong></td>
                                                <td class="">
                                                    &#8358;{{ number_format($payroll->gross_pay, 2) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class=""><strong>Total Deductions</strong></td>
                                                <td class="">
                                                    &#8358;{{ number_format($payroll->total_deductions, 2) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class=""><strong>Net Pay</strong></td>
                                                <td class="">
                                                    &#8358;{{ number_format($payroll->net_pay, 2) }}
                                                </td>
                                            </tr>

                                            @if (isset($payroll->creator))
                                                <tr>
                                                    <td class=""><strong>Prepared By</strong></td>
                                                    <td class="">
                                                        {{ $payroll->creator->first_name . ' ' . $payroll->creator->surname }}
                                                        >
                                                        {{ date_format($payroll->created_at, 'jS F, Y g:i:s a') }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (isset($payroll->reviewer))
                                                <tr>
                                                    <td class=""><strong>Reviewing Officer</strong></td>
                                                    <td class="">
                                                        {{ $payroll->reviewer->first_name . ' ' . $payroll->reviewer->surname }}
                                                        >
                                                        {{ date_format(new DateTime($payroll->inspection_date), 'jS F, Y g:i:s a') }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (isset($payroll->approver))
                                                <tr>
                                                    <td class=""><strong>Approving Officer</strong></td>
                                                    <td class="">
                                                        {{ $payroll->approver->first_name . ' ' . $payroll->approver->surname }}
                                                        >
                                                        {{ date_format(new DateTime($payroll->review_date), 'jS F, Y g:i:s a') }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (isset($payroll->authorizer))
                                                <tr>
                                                    <td class=""><strong>Authorizing Officer</strong></td>
                                                    <td class="">
                                                        {{ $payroll->authorizer->first_name . ' ' . $payroll->authorizer->surname }}
                                                        >
                                                        {{ date_format(new DateTime($payroll->authorization_date), 'jS F, Y g:i:s a') }}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <td class=""><strong>Status</strong></td>
                                                <td class="">
                                                    {{ ucwords($payroll->approval_flow) }}
                                                </td>
                                            </tr>

                                            @if ($payroll->approval_flow == 'rejected during review')
                                                <tr>
                                                    <td class=""><strong>Reason For Rejection</strong></td>
                                                    <td class="">
                                                        {{ $payroll->inspRej()->reason }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class=""><strong>Comment</strong></td>
                                                    <td class="">
                                                        {{ $payroll->inspRej()->comment }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if ($payroll->approval_flow == 'rejected during approval')
                                                <tr>
                                                    <td class=""><strong>Reason For Rejection</strong></td>
                                                    <td class="">
                                                        {{ $payroll->revRej()->reason }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class=""><strong>Comment</strong></td>
                                                    <td class="">
                                                        {{ $payroll->revRej()->comment }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if ($payroll->approval_flow == 'authorization denied')
                                                <tr>
                                                    <td class=""><strong>Reason For Rejection</strong></td>
                                                    <td class="">
                                                        {{ $payroll->authRej()->reason }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class=""><strong>Comment</strong></td>
                                                    <td class="">
                                                        {{ $payroll->authRej()->comment }}
                                                    </td>
                                                </tr>
                                            @endif

                                        </thead>

                                    </table>
                                </div>

                                <div class="mt-4">
                                    @if (Auth::user()->payroll_rights == 'review' && $payroll->approval_flow == 'awaiting review')
                                        <div class="row">
                                            <div class="col-6">
                                                <form action="{{ route('wg.reviewerApprovePayroll') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="payroll_id" value="{{ $payroll->id }}" />

                                                    <button class="btn btn-primary" type="button"
                                                        onClick="this.disabled=true; this.innerHTML='Submiting request, please wait...';this.form.submit();">
                                                        Accept Payroll And Submit For Approval</button>
                                                </form>
                                            </div>

                                            <div class="col-6 text-end">
                                                <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#reviewerRejectPayroll" data-backdrop="static"
                                                    data-myid="{{ $payroll->id }}">
                                                    Reject Payroll</button>
                                            </div>
                                        </div>
                                    @endif

                                    @if (Auth::user()->payroll_rights == 'approval' && $payroll->approval_flow == 'awaiting approval')
                                        <div class="row">
                                            <div class="col-6">
                                                <form action="{{ route('wg.approverApprovePayroll') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="payroll_id" value="{{ $payroll->id }}" />

                                                    <button class="btn btn-primary" type="button"
                                                        onClick="this.disabled=true; this.innerHTML='Submiting request, please wait...';this.form.submit();">
                                                        Accept Payroll And Submit For Authorization</button>
                                                </form>
                                            </div>

                                            <div class="col-6 text-end">
                                                <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#approverRejectPayroll" data-backdrop="static"
                                                    data-myid="{{ $payroll->id }}">
                                                    Reject Payroll</button>
                                            </div>
                                        </div>
                                    @endif

                                    @if (Auth::user()->payroll_rights == 'authorization' && $payroll->approval_flow == 'awaiting authorization')
                                        <div class="row">
                                            <div class="col-6">
                                                <form action="{{ route('wg.authorizePayroll') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="payroll_id" value="{{ $payroll->id }}" />
                                                    <input type="hidden" name="workgroup_id" value="{{ $payroll->workgroup_id }}" />

                                                    <button class="btn btn-primary" type="button"
                                                        onClick="this.disabled=true; this.innerHTML='Submiting request, please wait...';this.form.submit();">
                                                        Authorize Payroll And Submit For Payment</button>
                                                </form>
                                            </div>

                                            <div class="col-6 text-end">
                                                <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#authorizerRejectPayroll" data-backdrop="static"
                                                    data-myid="{{ $payroll->id }}">
                                                    Reject Payroll</button>
                                            </div>
                                        </div>
                                    @endif


                                </div>
                            </div>

                            <div class="col-lg-12">
                                <hr />
                                <h6 class="mt-4 mb-4">List Of Beneficiaries</h6>
                                <div class="table-responsive">
                                    <table id="example2" class="table mb-0 text-nowrap table-hover table-centered">
                                        <thead>
                                            <tr>
                                                <td class="th">S/No.</td>
                                                <td class="th">File Number</td>
                                                <td class="th">Pensioner Name</td>
                                                <td class="th">Account Number</td>
                                                <td class="th">Bank</td>
                                                <td class="th">Amount To Be Paid</td>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($beneficiaries as $ben)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $ben->unique_id }}</td>
                                                    <td>{{ $ben->account_name }}</td>
                                                    <td>{{ $ben->account_number }}</td>
                                                    <td>{{ $ben->bank_name }}</td>
                                                    <td>&#8358; {{ number_format($ben->amount, 2) }}</td>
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

        @if (Auth::user()->payroll_rights == 'review' && $payroll->approval_flow == 'awaiting review')
            <div class="modal fade" id="reviewerRejectPayroll" tabindex="-1" role="dialog"
                aria-labelledby="newCatgoryLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title mb-0" id="newCatgoryLabel">
                                Reject Payroll
                            </h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                            </button>
                        </div>
                        <form action="{{ route('wg.reviewerDenyApproval') }}" method="POST"
                            class="adduser-form validate-modern" autocomplete="false">
                            @csrf
                            <div class="modal-body">

                                <div class="mb-4 col-12">
                                    <label class="form-label"><strong>Reason For Rejection</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="rejecreason" name="reason" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Reason</option>
                                        <option value="Suspected Fraud">Suspected Fraud</option>
                                        <option value="Pension Padding">Pension Padding</option>
                                        <option value="Garnishees">Garnishees</option>
                                        <option value="PNDs">PNDs</option>
                                        <option value="Executive orders not to pay">Executive orders not to pay
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Administrative Comment:</strong> <span
                                            class="text-danger">*</span></label>

                                    <textarea class="form-control" name="comment" id="message-text" style="resize: none" rows="5" required></textarea>
                                </div>

                                <input id="myid" type="hidden" name="payroll_id" value="" />
                                <input type="hidden" name="workgroup_id" value="{{ $payroll->workgroup_id }}" />
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-md btn-primary" type="submit">Reject Payroll</button>
                                <button type="button" class="btn btn-outline-primary ms-2"
                                    data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        @if (Auth::user()->payroll_rights == 'approval' && $payroll->approval_flow == 'awaiting approval')
            <div class="modal fade" id="approverRejectPayroll" tabindex="-1" role="dialog"
                aria-labelledby="newCatgoryLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title mb-0" id="newCatgoryLabel">
                                Reject Payroll
                            </h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                            </button>
                        </div>
                        <form action="{{ route('wg.approverDenyApproval') }}" method="POST"
                            class="adduser-form validate-modern" autocomplete="false">
                            @csrf
                            <div class="modal-body">

                                <div class="mb-4 col-12">
                                    <label class="form-label"><strong>Reason For Rejection</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="rejecreason" name="reason" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Reason</option>
                                        <option value="Suspected Fraud">Suspected Fraud</option>
                                        <option value="Pension Padding">Pension Padding</option>
                                        <option value="Garnishees">Garnishees</option>
                                        <option value="PNDs">PNDs</option>
                                        <option value="Executive orders not to pay">Executive orders not to pay
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Administrative Comment:</strong> <span
                                            class="text-danger">*</span></label>

                                    <textarea class="form-control" name="comment" id="message-text" style="resize: none" rows="5" required></textarea>
                                </div>

                                <input id="myid" type="hidden" name="payroll_id" value="" />
                                <input type="hidden" name="workgroup_id" value="{{ $payroll->workgroup_id }}" />
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-md btn-primary" type="submit">Reject Payroll</button>
                                <button type="button" class="btn btn-outline-primary ms-2"
                                    data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        @if (Auth::user()->payroll_rights == 'authorization' && $payroll->approval_flow == 'awaiting authorization')
            <div class="modal fade" id="authorizerRejectPayroll" tabindex="-1" role="dialog"
                aria-labelledby="newCatgoryLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title mb-0" id="newCatgoryLabel">
                                Reject Payroll
                            </h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                            </button>
                        </div>
                        <form action="{{ route('wg.denyAuthorization') }}" method="POST"
                            class="adduser-form validate-modern" autocomplete="false">
                            @csrf
                            <div class="modal-body">

                                <div class="mb-4 col-12">
                                    <label class="form-label"><strong>Reason For Rejection</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="rejecreason" name="reason" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Reason</option>
                                        <option value="Suspected Fraud">Suspected Fraud</option>
                                        <option value="Pension Padding">Pension Padding</option>
                                        <option value="Garnishees">Garnishees</option>
                                        <option value="PNDs">PNDs</option>
                                        <option value="Executive orders not to pay">Executive orders not to pay
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3 col-12">
                                    <label class="form-label"><strong>Administrative Comment:</strong> <span
                                            class="text-danger">*</span></label>

                                    <textarea class="form-control" name="comment" id="message-text" style="resize: none" rows="5" required></textarea>
                                </div>

                                <input id="myid" type="hidden" name="payroll_id" value="" />
                                <input type="hidden" name="workgroup_id" value="{{ $payroll->workgroup_id }}" />
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-md btn-primary" type="submit">Reject Payroll</button>
                                <button type="button" class="btn btn-outline-primary ms-2"
                                    data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </div>



    <script type="text/javascript">
        document.getElementById("payroll").classList.add('show');
    </script>
@endsection
