@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Finalize Payroll Preparation</h4>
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


                                        </thead>

                                    </table>
                                </div>

                                <div class="mt-4">
                                    <form action="{{ route('wg.submitPayroll') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="payroll_id" value="{{ $payroll->id }}" />
                                        <input type="hidden" name="workgroup" value="{{ $payroll->workgroup_id }}" />

                                        <button class="btn btn-primary" type="button"
                                            onClick="this.disabled=true; this.innerHTML='Submiting request, please wait...';this.form.submit();">
                                            Submit Payroll For Review</button>
                                    </form>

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


    </div>



    <script type="text/javascript">
        document.getElementById("payroll").classList.add('show');
        document.getElementById("preparation").classList.add('active');
    </script>
@endsection
