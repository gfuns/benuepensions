@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    @if (count($pendingPayroll) < 1)
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Prepare Payroll</div>
                            </div>

                            <div class="card-body">
                                <form method="POST" action="{{ route('wg.configurePayroll') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="basic-url"><strong>Payment Period</strong></label>
                                                <div class="input-group">
                                                    <div class="col-12 col-md-5 me-3 mb-4 mb-md-0">
                                                        <select id="paymonth" name="month" class="form-select"
                                                            data-width="100%" required>
                                                            <option value="">Select Month</option>
                                                            <option value="January">January</option>
                                                            <option value="February">February</option>
                                                            <option value="March">March</option>
                                                            <option value="April">April</option>
                                                            <option value="May">May</option>
                                                            <option value="June">June</option>
                                                            <option value="July">July</option>
                                                            <option value="August">August</option>
                                                            <option value="September">September</option>
                                                            <option value="October">October</option>
                                                            <option value="November">November</option>
                                                            <option value="December">December</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <select id="payyear" name="year" class="form-select"
                                                            data-width="100%" required>
                                                            <option value="">Select Year</option>
                                                            <option value="2025">2025</option>
                                                            <option value="2026">2026</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                @error('month')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label for="paygroup"><strong>Payment Group</strong></label>
                                                <select id="paygroup" name="paygroup" class="form-select" data-width="100%"
                                                    required>
                                                    <option value="">Select Payment Group</option>
                                                    <option value="All">All Pensioners</option>
                                                </select>

                                                @error('paygroup')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <input type="hidden" name="workgroup" value="{{ $workgroupId }}" />
                                    </div>

                                    <div class="card-action">
                                        <button type="submit" class="btn btn-primary"
                                            onClick="this.disabled=true; this.innerHTML='Submiting request, please wait...';this.form.submit();">Prepare
                                            Payroll</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Payroll Preparation</h4>
                                    <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight">
                                        <i class="fa fa-plus"></i>
                                        New Payroll
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                        <thead>
                                            <tr>
                                                <td class="th">S/No.</td>
                                                <td class="th">Period</td>
                                                <td class="th">Head Count</td>
                                                <td class="th">Gross Pay (&#8358;)</td>
                                                <td class="th">Total Deduction (&#8358;)</td>
                                                <td class="th">Net Pay (&#8358;)</td>
                                                <td class="th">Status</td>
                                                <td class="th">Action</td>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($pendingPayroll as $payroll)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $payroll->period }}</td>
                                                    <td>{{ number_format($payroll->head_count, 0) }}</td>
                                                    <td>&#8358;{{ number_format($payroll->gross_pay, 2) }}</td>
                                                    <td>&#8358;{{ number_format($payroll->total_deductions, 2) }}</td>
                                                    <td>&#8358;{{ number_format($payroll->net_pay, 2) }}</td>
                                                    <td>
                                                        @if ($payroll->status == 'completed')
                                                            <span class="badge text-success bg-light-success">
                                                                {{ ucwords($payroll->status) }}</span>
                                                        @elseif($payroll->status == 'payments in progress')
                                                            <span class="badge text-white bg-warning">
                                                                {{ ucwords($payroll->status) }}</span>
                                                        @elseif($payroll->status == 'rejected')
                                                            <span class="badge text-white bg-danger">
                                                                {{ ucwords($payroll->status) }}</span>
                                                        @else
                                                            <span class="badge text-white bg-primary">
                                                                {{ ucwords($payroll->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="align-middle">
                                                        @if ($payroll->approval_flow == 'initiated')
                                                            <a
                                                                href="{{ route('wg.finalizePayrollPreparation', [$payroll->id]) }}">
                                                                <button class="btn btn-primary btn-xs " type="button">
                                                                    View Details
                                                                </button>
                                                            </a>
                                                        @else
                                                            <a
                                                                href="{{ route('wg.payrollPrepDetails', ['wg' => $workgroupId, 'id' => $payroll->id]) }}">
                                                                <button class="btn btn-primary btn-xs " type="button">
                                                                    View Details
                                                                </button>
                                                            </a>
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>


        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel">Prepare Payroll</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form method="post" action="{{ route('wg.configurePayroll') }}">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12">

                                <label class="form-label"><strong>Payment Period</strong></label>
                                <div class="input-group">
                                    <div class="col-12 col-md-6 me-3 mb-4 mb-md-0">
                                        <select id="month" name="month" class="form-select" data-width="100%"
                                            required>
                                            <option value="">Select Month</option>
                                            <option value="January">January</option>
                                            <option value="February">February</option>
                                            <option value="March">March</option>
                                            <option value="April">April</option>
                                            <option value="May">May</option>
                                            <option value="June">June</option>
                                            <option value="July">July</option>
                                            <option value="August">August</option>
                                            <option value="September">September</option>
                                            <option value="October">October</option>
                                            <option value="November">November</option>
                                            <option value="December">December</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <select id="year" name="year" class="form-select" data-width="100%"
                                            required>
                                            <option value="">Select Year</option>
                                            <option value="2025">2025</option>
                                            <option value="2026">2026</option>
                                        </select>
                                    </div>
                                </div>


                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Payment Group</strong></label>
                                <select id="group" name="paygroup" class="form-select" data-width="100%" required>
                                    <option value="">Select Payment Group</option>
                                    <option value="All">All Pensioners</option>
                                </select>
                            </div>

                            <input type="hidden" name="workgroup" value="{{ $workgroupId }}" />


                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit"
                                    onClick="this.disabled=true; this.innerHTML='Submiting request, please wait...';this.form.submit();">Prepare
                                    Payroll</button>
                                <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                    aria-label="Close">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>



    <script type="text/javascript">
        document.getElementById("payroll").classList.add('show');
        document.getElementById("preparation").classList.add('active');
    </script>
@endsection
