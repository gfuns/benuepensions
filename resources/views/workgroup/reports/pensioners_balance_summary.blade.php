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
                            <div class="card-title">Pensioners Balance Summary</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('report.searchByPensionerBalances') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Payment Type</strong></label>
                                                <select id="gender" name="payment_type" class="form-select"
                                                    data-width="100%">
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
                                                <label for="currentPassword"><strong>Minimum Balance</strong></label>
                                                <input id="minimumBalance" type="text" name="minimum_balance"
                                                    class="form-control" placeholder="Minimum Balance">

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
                                                <label for="currentPassword"><strong>Maximum Balance</strong></label>
                                                <input id="maximumBalance" type="text" name="maximum_balance"
                                                    class="form-control" placeholder="Maximum Balance">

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
                                    Pensioners With {{ ucwords(isset($paymentType) ? $paymentType : 'Total') }} Balances
                                    @if (isset($minBalance))
                                        Between &#8358;{{ number_format($minBalance, 2) }} And &#8358;{{ number_format($maxBalance, 2) }}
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
                                            <td class="th">Gender</td>
                                            <td class="th">Life Status</td>
                                            <td class="th">{{ ucwords(isset($paymentType) ? $paymentType : 'Total') }}
                                                Balances</td>
                                            <td class="th">Action</td>
                                        </tr>
                                    </thead>
                                    @if (isset($pensioners))
                                        <tbody>

                                            @foreach ($pensioners as $pensioner)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $pensioner->file_number }}</td>
                                                    <td>{{ $pensioner->surname }}</td>
                                                    <td>{{ $pensioner->first_name }}</td>
                                                    <td>{{ $pensioner->other_names }}</td>
                                                    <td>{{ ucwords($pensioner->gender) }}</td>
                                                    <td>{{ ucwords($pensioner->category) }}</td>
                                                    <td>
                                                        @if (isset($paymentType))
                                                            @if ($paymentType == 'gratuity')
                                                                &#8358;{{ number_format($pensioner->config->gratuity_running, 2) }}
                                                            @else
                                                                &#8358;{{ number_format($pensioner->config->arrears_running, 2) }}
                                                            @endif
                                                        @else
                                                            &#8358;{{ number_format($pensioner->config->total_running, 2) }}
                                                        @endif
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
                                                                        href="{{ route('wg.pensionerDetails', [$pensioner->workgroup_id, $pensioner->id]) }}">View
                                                                        Details</a>
                                                                    <a class="dropdown-item mb-2"
                                                                        href="{{ route('wg.viewPensionerPaymentsHistory', [$pensioner->workgroup_id, $pensioner->id]) }}">Payment
                                                                        History</a>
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

@section('customjs')
    <script type="text/javascript">
        // Usage on an input field
        document.getElementById("minimumBalance").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("maximumBalance").addEventListener("keydown", allowOnlyNumbersAndDecimal);
    </script>
@endsection
