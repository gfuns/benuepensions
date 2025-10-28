@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Projected Retiring Officers</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="GET" action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="retirementYear"><strong>Year Of Retirement</strong></label>
                                                <input id="retirementYear" type="text" name="retirement_year"
                                                    class="form-control" value="{{ $year }}"
                                                    oninput="validateInput(event)" placeholder="Year Of Retirement">

                                                @error('retirement_year')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-3 filterButton">
                                            <button type="submit" class="btn btn-primary btn-md">Filter Audit Trail
                                                Records</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <hr />
                            <h6 class="mt-4 mb-4 ms-4"><strong> Projected Retirees For The Year {{ $year }}
                                </strong></h6>
                            <div class="table-responsive">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">SubHead Number</td>
                                            <td class="th">Surname</th>
                                                {{-- <td class="th">First Name</td> --}}
                                            <td class="th">Other Names</td>
                                            <td class="th">Retirement Date</td>
                                            <td class="th">Date Of Birth</td>
                                            <td class="th">Employment Date</td>
                                            <td class="th">Details</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($retiringOfficers as $ret)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $ret['employee_number'] }}</td>
                                                <td>{{ ucwords(strtolower($ret['surname'])) }}</td>
                                                <td>{{ ucwords(strtolower($ret['first_name'])) }}</td>
                                                {{-- <td>{{ $ret["middle_name"] }}</td> --}}
                                                <td>{{ date_format(new DateTime($ret['retirement_date']), 'jS M, Y') }}</td>
                                                <td>{{ date_format(new DateTime($ret['dob']), 'jS M, Y') }}</td>
                                                <td>{{ date_format(new DateTime($ret['first_appointment_date']), 'jS M, Y') }}
                                                </td>
                                                <td class="align-middle">
                                                    <button class="btn btn-primary btn-xs" type="button"
                                                        data-bs-toggle="modal" data-bs-target="#viewRetiree"
                                                        data-backdrop="static" data-subhead="{{ $ret['employee_number'] }}"
                                                        data-surname="{{ ucwords(strtolower($ret['surname'])) }}"
                                                        data-firstname="{{ ucwords(strtolower($ret['first_name'])) }}"
                                                        {{-- data-othernames="{{ ucwords(strtolower($ret['middle_name'])) }}" --}}
                                                        data-dob="{{ date_format(new DateTime($ret['dob']), 'jS F, Y') }}"
                                                        data-appointmentdate="{{ date_format(new DateTime($ret['first_appointment_date']), 'jS F, Y') }}"
                                                        data-confirmationdate="{{ date_format(new DateTime($ret['confirmation_date']), 'jS F, Y') }}"
                                                        data-retirementdate="{{ date_format(new DateTime($ret['retirement_date']), 'jS F, Y') }}"
                                                        data-mda="{{ $ret['mda'] }}" {{-- data-level="Level {{ $ret['level'] }}" --}}
                                                        data-step="Step {{ $ret['step'] }}"
                                                        data-photo="{{ asset('backend/assets/img/profile.jpg') }}"
                                                        {{-- data-photo="{{ $ret['passport'] == null ? asset('backend/assets/img/profile.jpg') : $ret['passport'] }}" --}} data-rank="{{ $ret['rank'] }}">
                                                        View Details
                                                    </button>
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


    <!-- Modal -->
    <div class="modal fade" id="viewRetiree" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title mb-0" id="newCatgoryLabel">
                        View Retiree Details
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td class="" width="30%">SubHead Number</td>
                                <td class="" width="60%"><span id="vsubhead"></span></td>
                                <td class="" rowspan="11" align="right"
                                    style="text-align: center; vertical-align: top"><img src="" id="vphoto"
                                        class="img-responsive" style="max-width: 150px" />
                                </td>
                            </tr>
                            <tr>
                                <td class="">Surname</td>
                                <td class=""><span id="vsurname"></span></td>
                            </tr>
                            <tr>
                                <td class="">Other Names</td>
                                <td class=""><span id="vfirstname"></span></td>
                            </tr>

                            {{-- <tr>
                                <td class="">Other Names</td>
                                <td class=""><span id="vothernames"></span></td>
                            </tr> --}}

                            <tr>
                                <td class="">Date Of Birth</td>
                                <td class=""><span id="vdob"></span></td>
                            </tr>

                            <tr>
                                <td class="">Appointment Date</td>
                                <td class=""><span id="vappointmentdate"></span></td>
                            </tr>

                            <tr>
                                <td class="">Confirmation Date</td>
                                <td class=""><span id="vconfirmationdate"></span></td>
                            </tr>

                            <tr>
                                <td class="">Retirement Date</td>
                                <td class=""><span id="vretirementdate"></span></td>
                            </tr>

                            <tr>
                                <td class="">MDA</td>
                                <td class="" colspan="2"><span id="vmda"></span></td>
                            </tr>

                            {{-- <tr>
                                <td class="">Current Level</td>
                                <td class="" colspan="2"><span id="vlevel"></span></td>
                            </tr> --}}

                            <tr>
                                <td class="">Current Step</td>
                                <td class="" colspan="2"><span id="vstep"></span></td>
                            </tr>

                            <tr>
                                <td class="">Current Rank</td>
                                <td class="" colspan="2"><span id="vrank"></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("incoming").classList.add('active');
    </script>
@endsection


@section('customjs')
    <script>
        function validateInput(event) {
            const input = event.target;
            let value = input.value;

            // Remove commas from the input value
            value = value.replace(/,/g, '');

            // Regular expression to match non-numeric and non-decimal characters
            const nonNumericDecimalRegex = /[^0-9.]/g;

            if (nonNumericDecimalRegex.test(value)) {
                // If non-numeric or non-decimal characters are found, remove them from the input value
                value = value.replace(nonNumericDecimalRegex, '');
            }

            // Ensure there is only one decimal point in the value
            const decimalCount = value.split('.').length - 1;
            if (decimalCount > 1) {
                value = value.replace(/\./g, '');
            }

            // Assign the cleaned value back to the input field
            input.value = value;
        }
    </script>
@endsection
