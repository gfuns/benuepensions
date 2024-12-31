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
                            <div class="card-title">Audit Trail Report</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('report.searchAuditTrails') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Activity Performed</strong></label>
                                                <select id="gender" name="event_type" class="form-select"
                                                    data-width="100%" required>
                                                    <option value="null">Select Actiity Type</option>
                                                    <option value="null">All Activities</option>
                                                    <option value="created">New Record Creation</option>
                                                    {{-- <option value="retrieved">Record Retrieval</option> --}}
                                                    <option value="updated">Record Update</option>
                                                    <option value="deleted">Record Deletion</option>
                                                    <option value="restored">Record Restoration</option>
                                                </select>

                                                @error('event_type')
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
                                            <button type="submit" class="btn btn-primary btn-md">Filter Audit Trail Records</button>
                                        </div>
                                    </div>


                                </form>
                            </div>


                            <hr />
                            <h6 class="mt-4 mb-4 ms-4"><strong>
                                Audit Trail For <u>{{ ucwords(isset($eventType) ? "User Activity: ".$eventType : 'All User Activities') }}</u>
                                    @if (isset($startDate) && isset($endDate))
                                          - Between
                                        {{ date_format($startDate, 'jS M, Y') }} And
                                        {{ date_format($endDate, 'jS M, Y') }}
                                    @endif
                                </strong></h6>
                            <div class="table-responsive mb-5" style="padding-bottom: 100px">
                                <table class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">Surname</td>
                                            <td class="th">First Name</td>
                                            <td class="th">Other Names</td>
                                            <td class="th">User Role</td>
                                            <td class="th">Activity</td>
                                            <td class="th">Activity Date</td>
                                            <td class="th">Action</td>
                                        </tr>
                                    </thead>
                                    @if (isset($activities))
                                        <tbody>

                                            @foreach ($activities as $act)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>{{ $act->user->surname }}</td>
                                                    <td>{{ $act->user->first_name }}</td>
                                                    <td>{{ $act->user->other_names }}</td>
                                                    <td>{{ $act->user->userRole->role }}</td>
                                                    <td>{{ $act->event() }}</td>
                                                    <td>{{ date_format($act->created_at, 'jS M, Y') }}</td>
                                                    <td class="align-middle">
                                                        <button class="btn btn-primary btn-xs" type="button">View Details</button>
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
