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
                                                <td class="th">Amount Paid</td>
                                                <td class="th">Status</td>
                                                <td class="th">Comment</td>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($beneficiaries as $ben)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}.</td>
                                                    <td>{{ $ben->unique_id }}</td>
                                                    <td>{{ $ben->account_name }}</td>
                                                    <td>{{ $ben->account_number }}</td>
                                                    <td>{{ $ben->bank_name }}</td>
                                                    <td>&#8358; {{ number_format($ben->amount, 2) }}</td>
                                                    <td>{{ ucwords($ben->paystack_status) }}</td>
                                                    <td>{{ $ben->comment }}</td>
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



    <script type="text/javascript">
         document.getElementById("payroll").classList.add('show');
        document.getElementById("summary").classList.add('active');
    </script>
@endsection
