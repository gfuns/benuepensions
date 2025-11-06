@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Payroll Summaries</h4>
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
                                        @foreach ($payrollSummaries as $payroll)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $payroll->period }}</td>
                                                <td>{{ number_format($payroll->head_count, 0) }}</td>
                                                <td>&#8358;{{ number_format($payroll->gross_pay, 2) }}</td>
                                                <td>&#8358;{{ number_format($payroll->total_deductions, 2) }}</td>
                                                <td>&#8358;{{ number_format($payroll->net_pay, 2) }}</td>
                                                <td>
                                                    @if ($payroll->status == 'completed')
                                                        <button class="btn btn-success btn-xs " type="button">
                                                            {{ ucwords($payroll->status) }}</button>
                                                    @elseif($payroll->status == 'payments in progress')
                                                        <button class="btn btn-warning btn-xs " type="button">
                                                            {{ ucwords($payroll->status) }}</button>
                                                    @elseif($payroll->status == 'rejected')
                                                       <button class="btn btn-danger btn-xs " type="button">
                                                            {{ ucwords($payroll->status) }}</button>
                                                    @else
                                                        <button class="btn btn-primary btn-xs " type="button">
                                                            {{ ucwords($payroll->status) }}</button>
                                                    @endif
                                                </td>
                                                <td class="align-middle">
                                                    <a
                                                        href="{{ route('wg.showPayrollSummary', ['wg' => $payroll->workgroup_id, 'id' => $payroll->id]) }}">
                                                        <button class="btn btn-primary btn-xs " type="button">
                                                            View Details
                                                        </button>
                                                    </a>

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



    <script type="text/javascript">
        document.getElementById("payroll").classList.add('show');
        document.getElementById("summary").classList.add('active');
    </script>
@endsection
