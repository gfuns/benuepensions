@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Pensioner Verification Schedules</h4>
                                @if (app('Menu')->canCreate(Auth::user()->role_id, 1) == true)
                                    <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight">
                                        <i class="fa fa-plus"></i>
                                        New Schedule
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="display table table-hover">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">Verification Schedule</td>
                                            <td class="th">Commencement Date</td>
                                            <td class="th">Closing Date</td>
                                            <td class="th">Status</td>
                                            @if (app('Menu')->canEdit(Auth::user()->role_id, 1) == true)
                                                <td class="th">Action</td>
                                            @endif
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($schedules as $sch)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td style="white-space: nowrap">{{ $sch->period }} Verification Exercise
                                                </td>
                                                <td>{{ date_format(new DateTime($sch->commencement_date), 'jS F, Y') }}</td>
                                                <td>{{ date_format(new DateTime($sch->closing_date), 'jS F, Y') }}</td>
                                                <td>
                                                    @if ($sch->status == 'on going')
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($sch->status) }}</span>
                                                    @elseif($sch->status == 'closed' || $sch->status == 'cancelled')
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($sch->status) }}</span>
                                                    @else
                                                        <span class="badge badge-primary p-2"
                                                            style="font-size: 12px">{{ ucwords($sch->status) }}</span>
                                                    @endif
                                                </td>
                                                @if (app('Menu')->canEdit(Auth::user()->role_id, 1) == true)
                                                    <td class="align-middle">
                                                        <div class="btn-group dropdown">
                                                            <button class="btn btn-primary btn-sm dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu" style="">
                                                                <li>
                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="offcanvas"
                                                                        data-bs-target="#updateSchedule"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $sch->id }}"
                                                                        data-schmonth="{{ $sch->month }}"
                                                                        data-schyear="{{ $sch->year }}"
                                                                        data-startdate="{{ $sch->commencement_date }}"
                                                                        data-closingdate="{{ $sch->closing_date }}"><i
                                                                            class="fa fa-edit dropdown-item-icon"></i>
                                                                        Update
                                                                        Schedule</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                @endif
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


    @if (app('Menu')->canCreate(Auth::user()->role_id, 1) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel">Add New Verification Schedule</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form class="needs-validation" method="post" action="{{ route('wg.storeVerificationSchedule') }}">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Schedule Month</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="month" name="month" class="form-select" data-width="100%" required>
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
                                <div class="invalid-feedback">Please select schedule month.</div>
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Schedule Year</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="year" name="year" class="form-select" data-width="100%" required>
                                    <option value="">Select Year</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                </select>
                                <div class="invalid-feedback">Please select schedule year.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Commencement Date</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="" type="date" name="commencement_date" class="form-control"
                                    placeholder="Enter Commencement Date" required>
                                <div class="invalid-feedback">Please select commencement date.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Closing Date</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="" type="date" name="closing_date" class="form-control"
                                    placeholder="Enter Closing Date" required>
                                <div class="invalid-feedback">Please select closing date.</div>
                            </div>

                            <input id="" type="hidden" name="workgroup_id" class="form-control"
                                value="{{ $id }}" required>

                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Add Verification Schedule</button>
                                <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                    aria-label="Close">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if (app('Menu')->canEdit(Auth::user()->role_id, 1) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="updateSchedule" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel"> Update Verification Schedule</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form class="needs-validation" novalidate method="post"
                        action="{{ route('wg.updateVerificationSchedule') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Schedule Month</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="schmonth" name="month" class="form-select" data-width="100%" required>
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
                                <div class="invalid-feedback">Please select schedule month.</div>
                            </div>

                            <div class="mb-3 col-12 col-md-6">
                                <label class="form-label"><strong>Schedule Year</strong> <span
                                        class="text-danger">*</span></label>
                                <select id="schyear" name="year" class="form-select" data-width="100%" required>
                                    <option value="">Select Year</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                </select>
                                <div class="invalid-feedback">Please select schedule year.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Commencement Date</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="startdate" type="date" name="commencement_date" class="form-control"
                                    placeholder="Enter Commencement Date" required>
                                <div class="invalid-feedback">Please select commencement date.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Closing Date</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="closingdate" type="date" name="closing_date" class="form-control"
                                    placeholder="Enter Closing Date" required>
                                <div class="invalid-feedback">Please select closing date.</div>
                            </div>

                            <input id="myid" type="hidden" name="schedule_id" class="form-control" value=""
                                required>

                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Save Changes</button>
                                <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                    aria-label="Close">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script type="text/javascript">
        document.getElementById("config").classList.add('show');
        document.getElementById("schedules").classList.add('active');
    </script>
@endsection
