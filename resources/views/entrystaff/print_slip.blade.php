<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pensioner Slip</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            /* margin: 20px; */
            line-height: 1.5;
        }


        .navbar {
            background: #fff;
            padding: 0px 0px;
            border-bottom: 1px solid #ccc;
        }

        .navbar-brand img {
            height: 40px;
        }

        .nav-link {
            color: #000 !important;
            margin-left: 15px;
            font-weight: bold;
            font-size: 13px;
        }

        .nav-link:hover {
            color: #333 !important;
        }

        .page {
            position: relative;
            max-width: 100%;
            margin: 0 auto;
            padding: 10px;
        }

        /* Watermark Styling */
        .page::before {
            content: "BENUE STATE ePENSIONS BOARD";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 3rem;
            color: rgba(0, 0, 0, 0.1);
            white-space: nowrap;
            z-index: -1;
            pointer-events: none;
        }

        .heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .heading img {
            width: 250px;
            height: auto;
        }

        .heading h1 {
            margin: 0px 0 5px;
            font-size: 18px;
        }

        .heading p {
            font-size: 18px;
            margin: 0;
            font-weight: bold;
        }

        .header {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
            justify-content: space-between;
        }

        .passport {
            width: 220px;
            height: 170px;
            border: 2px solid #ccc;
            background-size: cover;
            background-position: center;
            margin-right: 20px;
        }

        .student-details-table {
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 50px;
        }

        .student-details-table,
        .student-details-table tr,
        .student-details-table td {
            border: none;
        }

        .student-details-table td {
            padding: 4px 5px;
            vertical-align: top;
        }

        .student-details-table td.label {
            text-align: left;
            font-weight: bold;
            width: 110px;
        }

        .student-details-table td.value {
            text-align: left;
        }

        .table-wrapper {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        th,
        td {
            border: 1px solid #333;
        }

        th,
        td {
            padding: 5px;
            text-align: left;
        }


        .footer-table,
        .footer-table tr,
        .footer-table td {
            border: none;
            width: 640px;
            align-items: center;
        }

        .footer-table-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            /* Adjust height as necessary */
        }

        .footer-table {
            margin: 0 auto;
            /* Horizontal centering */
            border-spacing: 20px;
            /* Add space between cells if needed */
        }

        .bdic-logo {
            width: 70px;
            /* Scale the logo appropriately */
        }

        .powered-by-text {
            font-size: 14px;
            color: #333;
            text-align: right;
        }

        .qr-text {
            color: red;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .page {
                width: 100%;
                padding: 0;
            }

            .header {
                flex-direction: column;
                margin: 20px;
            }

            .passport {
                margin-right: 0;
                margin-bottom: 15px;
                width: 170px;
                height: 130px;
            }

            .student-details-table td {
                font-size: 10px;
            }

            table th,
            table td {
                font-size: 10px;
            }

            .footer-table-container {
                padding-top: 20px;
                margin: 20px;
            }

            .table-wrapper {
                margin: 20px;
            }
        }

        /* Large screens - 60% width */
        @media (min-width: 992px) {
            .page {
                width: 50%;
                padding: 40px;
            }
        }
    </style>

</head>

<body onload="window.print();">
    <div id="printable-area">
        <div class="page">
            <div class="heading">
                <img src="{{ asset('logo.png') }}" alt="ePensions Portal Logo">
                <h1 class="mt-3"><strong> STATE ELECTRONIC PENSIONS PORTAL</strong></h1>
                <h1 class="mt-3"><strong>{{ strtoupper($pensioner->workgroup->workgroup) }} SECTION</strong></h1>
                <h1 class="mt-3"><strong><u>Pensioner Data Capture Slip</u></strong></h1>
            </div>

            <div class="table-wrappers">
                <div class="col-md-12 mb-3">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="3"><strong style="font-size:15px;">PERSONAL INFORMATION</strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="30%">File Number</td>
                                <td width="50%">{{ $pensioner->file_number }}</td>
                                <td width="20%" rowspan="10" style="vertical-align: top;">
                                    <center>
                                        <img src="{{ $pensioner->face_capture == 0 ? asset('images/user.png') : $pensioner->passport }}"
                                            style="max-width: 150px" />

                                        <div class="mt-3">
                                            {!! QrCode::size(100)->generate($qrcodeURL) !!}
                                            <p class="qr-text">Scan To Verify</p>
                                        </div>
                                    </center>
                                </td>

                            </tr>


                            <tr>
                                <td>Full Name</td>
                                <td>{{ ucwords(strtolower($pensioner->surname . ', ' . $pensioner->first_name . ' ' . $pensioner->other_names)) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Gender</td>
                                <td>{{ $pensioner->gender }}</td>
                            </tr>

                            <tr>
                                <td>Date Of Birth</td>
                                <td>{{ date_format(new DateTime($pensioner->date_of_birth), 'jS F, Y') }}</td>
                            </tr>

                            <tr>
                                <td>Phone Number</td>
                                <td>{{ $pensioner->phone == null ? 'Nil' : $pensioner->phone }}</td>
                            </tr>

                            <tr>
                                <td>Pensioner Category</td>
                                <td>{{ ucwords($pensioner->category) }}</td>
                            </tr>

                            <tr>
                                <td>Status</td>
                                <td>{{ ucwords($pensioner->payroll_status) }}</td>
                            </tr>

                            <tr>
                                <td>Permanent Address</td>
                                <td>{{ ucwords(strtolower($pensioner->permanent_address)) }}</td>
                            </tr>

                            <tr>
                                <td>L.G.A Of Origin</td>
                                <td>{{ ucwords(strtolower($pensioner->lga)) }}</td>
                            </tr>
                            <tr>
                                <td width="30%">Verification Status</td>
                                <td width="50%">
                                    {{ $pensioner->last_verification == null ? 'Unverified' : 'Verified' }}</td>
                            </tr>
                            @if ($pensioner->last_verification != null)
                                <tr>
                                    <td width="30%">Verification Date</td>
                                    <td width="50%">
                                        {{ date_format(new DateTime($pensioner->last_verification), 'jS F, Y') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>



                <div class="col-md-12 mb-3">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="3"><strong style="font-size:15px;">EMPLOYMENT INFORMATION </strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="30%">Date Of First Appointment</td>
                                <td>{{ date_format(new DateTime($pensioner->employment->appointment_date), 'jS F, Y') }}
                                </td>
                            </tr>

                            <tr>
                                <td>Retirement Date</td>
                                <td>{{ date_format(new DateTime($pensioner->employment->retirement_date), 'jS F, Y') }}
                                </td>
                            </tr>

                            <tr>
                                <td>Number Of Years Served</td>
                                <td>{{ $pensioner->employment->years_served }} Years,
                                    {{ $pensioner->employment->months_served == null ? '0' : $pensioner->employment->months_served }}
                                    Months
                                </td>
                            </tr>

                            <tr>
                                <td>Classification</td>
                                <td>{{ $pensioner->employment->classification }}</td>
                            </tr>

                            <tr>
                                <td>Rank</td>
                                <td>{{ $pensioner->employment->rank }}</td>
                            </tr>

                            <tr>
                                <td>Grade Level/Step</td>
                                <td>{{ $pensioner->employment->grade_level }} / {{ $pensioner->employment->step }}
                                </td>
                            </tr>

                            <tr>
                                <td>Date Of Last Promotion</td>
                                <td>{{ date_format(new DateTime($pensioner->employment->promotion_date), 'jS F, Y') }}
                                </td>
                            </tr>

                            <tr>
                                <td>L.G.A Of Retirement</td>
                                <td>{{ ucwords(strtolower($pensioner->employment->lga_retired)) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>



                <div class="col-md-12 mb-3">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="3"><strong style="font-size:15px;">ACCOUNT INFORMATION </strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="30%">Bank</td>
                                <td>{{ $pensioner->bank }}</td>
                            </tr>

                            <tr>
                                <td>Account Number</td>
                                <td>{{ $pensioner->account_number }}</td>
                            </tr>

                            <tr>
                                <td>Bank Verification Number (BVN)</td>
                                <td>{{ $pensioner->bvn == null ? '0' : $pensioner->bvn }}</td>
                            </tr>

                        </tbody>
                    </table>
                </div>
                <div class="col-md-12">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="3"><strong style="font-size:15px;">NEXT OF KIN'S
                                        INFORMATION</strong> </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="30%">Next Of Kin's Name</td>
                                <td>{{ ucwords(strtolower($pensioner->nok->surname . ', ' . $pensioner->nok->first_name . ' ' . $pensioner->nok->other_names)) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Next Of Kin's Phone Number</td>
                                <td>{{ $pensioner->nok->phone_number == null ? 'Nil' : $pensioner->nok->phone_number }}
                                </td>
                            </tr>

                            <tr>
                                <td>Relationship With Next Of Kin</td>
                                <td>{{ $pensioner->nok->relationship }}</td>
                            </tr>

                            <tr>
                                <td>Next Of Kin's Address</td>
                                <td>{{ ucwords(strtolower($pensioner->nok->contact_address)) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <center>
                    <p class="mt-3" style="font-size:12px; font-weight:bold">Captured At:
                        {{ $pensioner->capture_location }}</p>
                </center>

            </div>
        </div>
    </div>

</body>

</html>
