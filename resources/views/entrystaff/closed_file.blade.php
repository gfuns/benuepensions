@extends('entrystaff.layouts.app')
@section('content')
    <style style="text/css">
        .table>tbody>tr>td,
        .table>tbody>tr>th {
            padding: 10px 12px !important;
        }

        .betty {
            white-space: nowrap;
            font-size: 12px !important;
            vertical-align: top;
        }

        .record {
            font-size: 12px !important;
        }

        .table-background {
            background-image: url('/images/closed.png');
            background-size: cover;
            /* Ensures the image covers the entire background */
            background-position: center;
            /* Centers the image */
            background-repeat: no-repeat;
            /* Avoids repetition of the image */
            padding: 10px;
            z-index: 200;
            /* Optional: Adds padding around the table */
            /* Optional: Adds padding around the table */
        }

        .table-background table {
            background: rgba(255, 255, 255, 0.85);
            /* Slight transparency for the table */
            border-collapse: separate;
            /* Ensures proper padding with transparency */
            border-spacing: 0;
        }
    </style>

    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Payment History</div>
                        </div>

                        <div class="card-body">
                            <div class="">
                                <div class="p-4 col-md-12">
                                    <table class="table table-hover table-centered table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>File Number</th>
                                                <td>{{ $pensioner->file_number }} </td>
                                                <th>Total Gratuity Owed</th>
                                                <td>&#8358;{{ number_format($pensioner->gratuity->total_gratuity, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Full Name</th>
                                                <td> {{ $pensioner->surname . ', ' . $pensioner->first_name . ' ' . $pensioner->other_names }}
                                                </td>
                                                <th>Total Pension Arrears Owed</th>
                                                <td> &#8358;{{ number_format($pensioner->gratuity->pension_arrears, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Total Amount Owed</th>
                                                <td>&#8358;{{ number_format($pensioner->config->total, 2) }} </td>
                                                <th>Amount Collected After Retirement</th>
                                                <td>&#8358;{{ number_format($pensioner->config->amount_collected, 2) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>

                                <div class="p-4 col-md-12">
                                    <div class="p-2" style="background: #2A3F54; color: white">
                                        PAYMENT HISTORY</div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered"  style="background-image: url({{ asset('images/closed.png') }}); background-size: cover; z-index: 900; background-repeat: no-repeat">

                                            <thead>
                                                <tr>
                                                    <td class="betty" rowspan="2"><strong>S/No</strong></td>
                                                    <td class="betty" rowspan="2"><strong>Date Paid</strong>
                                                    </td>
                                                    <td class="betty" rowspan="2"><strong>Beneficiary</strong>
                                                    </td>
                                                    <td class="betty" rowspan="2"><strong>Bank</strong></td>
                                                    <td class="betty" rowspan="2"><strong>Account Number</strong>
                                                    </td>
                                                    <td class="betty text-center" colspan="2"><strong>Description Of
                                                            Payment</strong></td>
                                                    <td class="betty" rowspan="2"><strong>P.V. Number</strong>
                                                    </td>
                                                    <td class="betty text-center" colspan="2"><strong>Amount
                                                            Paid</strong></td>
                                                    <td class="betty text-center" colspan="2"><strong>Balance</strong>
                                                    </td>
                                                    <td class="betty text-center" rowspan="2"><strong>Net
                                                            Balance</strong></td>
                                                </tr>
                                                <tr style="font-size: 8px">
                                                    <td class="betty text-center"><strong>Gratuity</strong></td>
                                                    <td class="betty text-center"><strong>Pension Arrears</strong></td>
                                                    <td class="betty"><strong>Gratuity</strong></td>
                                                    <td class="betty"><strong>Pension Arrears</strong></td>
                                                    <td class="betty"><strong>Gratuity</strong></td>
                                                    <td class="betty"><strong>Pension Arrears</strong></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($paymentHistory as $payment)
                                                    <tr>
                                                        <td class="record">{{ $loop->index + 1 }}</td>
                                                        <td class="record">
                                                            {{ date_format(new DateTime($payment->date_paid), 'jS F, Y') }}
                                                        </td>
                                                        <td class="record">{{ $payment->beneficiary() }}</td>
                                                        <td class="record">{{ $payment->bank }}</td>
                                                        <td class="record">{{ $payment->account_number }}</td>
                                                        <td class="betty text-center">
                                                            @if ($payment->payment_type == 'gratuity')
                                                                &#10004;
                                                            @endif
                                                        </td>
                                                        <td class="betty text-center">
                                                            @if ($payment->payment_type == 'pension arrears')
                                                                &#10004;
                                                            @endif
                                                        </td>
                                                        <td class="betty">{{ $payment->pv_number }}</td>
                                                        <td class="betty">
                                                            @if ($payment->payment_type == 'gratuity')
                                                                &#8358; {{ number_format($payment->amount, 2) }}
                                                            @else
                                                                &#8358; 0.00
                                                            @endif
                                                        </td>
                                                        <td class="betty">
                                                            @if ($payment->payment_type == 'pension arrears')
                                                                &#8358; {{ number_format($payment->amount, 2) }}
                                                            @else
                                                                &#8358; 0.00
                                                            @endif
                                                        </td>
                                                        <td class="betty">
                                                            &#8358; {{ number_format($payment->gratuity_balance, 2) }}
                                                        </td>
                                                        <td class="betty">
                                                            &#8358; {{ number_format($payment->arrears_balance, 2) }}
                                                        </td>
                                                        <td class="betty">&#8358;
                                                            {{ number_format($payment->net_balance, 2) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td class="betty" colspan="5"
                                                        style="text-align: right; font-weight: bold">TOTAL
                                                    </td>
                                                    <td class="betty"><strong>&#8358;
                                                            {{ number_format($totalGratuity, 2) }}</strong></td>
                                                    <td class="betty"><strong>&#8358;
                                                            {{ number_format($totalArrears, 2) }}</strong></td>
                                                    <td colspan="3">&nbsp; </td>
                                                </tr>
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
    </div>




    <script type="text/javascript">
        document.getElementById("pay").classList.add('active');
        document.getElementById("payments").classList.add('show');
        document.getElementById("history").classList.add('active');
    </script>
@endsection
