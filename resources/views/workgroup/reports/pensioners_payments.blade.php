@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <a href="{{ route('wg.reports', [Auth::user()->workgroup_id]) }}" class="back-to-home-label">
                            <i class="fas fa-arrow-left"></i> Back to Administrative Reports
                        </a>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Pensioners Payment Summary</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('report.searchPensionerPayments') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Payment Type</strong></label>
                                                <select id="gender" name="payment_type" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="null">Select Payment Type</option>
                                                    <option value="null">All Payments</option>
                                                    <option value="gratuity">Gratuity Payments</option>
                                                    <option value="pension arrears">Pension Arrears Payments</option>
                                                </select>

                                                @error('payment_type')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Start Date</strong></label>
                                                <input type="date" name="start_date" class="form-control"
                                                    placeholder="Start Date">

                                                @error('start_date')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>End Date</strong></label>
                                                <input type="date" name="end_date" class="form-control"
                                                    placeholder="End Date">

                                                @error('end_date')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <input type="hidden" name="workgroup_id" value="{{ $workgroup }}" />

                                        </div>
                                        <div class="col-md-3 filterButton">
                                            <button type="submit" class="btn btn-primary btn-md">Filter Pensioners</button>
                                        </div>
                                    </div>


                                </form>
                            </div>


                            <hr />
                            <h6 class="mt-4 mb-4 ms-4"><strong>
                                Pensioners {{ ucwords(isset($paymentType) ? $paymentType : '') }}  Payment Records
                                    @if (isset($startDate) && isset($endDate))
                                         Between:
                                        {{ date_format($startDate, 'jS M, Y') }} And
                                        {{ date_format($endDate, 'jS M, Y') }}
                                    @endif
                                </strong></h6>
                            <div class="table-responsive mb-5" style="padding-bottom: 100px">
                                <table class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">File Number</td>
                                            <td class="th">Surname</td>
                                            <td class="th">First Name</td>
                                            <td class="th">Other Names</td>
                                            <td class="th">Payment Type</td>
                                            <td class="th">Amount</td>
                                            <td class="th">Payment Date</td>
                                            <td class="th">Action</td>
                                        </tr>
                                    </thead>
                                    @if (isset($pensioners))
                                        <tbody>

                                            @foreach ($pensioners as $pensioner)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $pensioner->pensioner->file_number }}</td>
                                                    <td>{{ $pensioner->pensioner->surname }}</td>
                                                    <td>{{ $pensioner->pensioner->first_name }}</td>
                                                    <td>{{ $pensioner->pensioner->other_names }}</td>
                                                    <td>{{ ucwords($pensioner->payment_type) }}</td>
                                                    <td>&#8358;{{ number_format($pensioner->amount, 2) }}</td>
                                                    <td>{{ date_format($pensioner->created_at, 'jS M, Y') }}
                                                    </td>

                                                    <td class="align-middle">

                                                        <div class="btn-group dropdown">
                                                            <button class="btn btn-primary btn-xs dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu" style="">
                                                                <li>
                                                                    <a class="dropdown-item mb-2"
                                                                        href="{{ route('wg.pensionerDetails', [$pensioner->workgroup_id, $pensioner->pensioner->id]) }}">View
                                                                        Details</a>
                                                                    <a class="dropdown-item mb-2"
                                                                        href="{{ route('wg.viewPensionerPaymentsHistory', [$pensioner->workgroup_id, $pensioner->pensioner->id]) }}">Payment History</a>
                                                                </li>
                                                            </ul>
                                                        </div>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    @endif
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("reports").classList.add('active');
    </script>
@endsection
