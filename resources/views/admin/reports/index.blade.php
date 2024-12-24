@extends('admin.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Administrative Reports</h4>
                            </div>
                        </div>
                        <div class="card-body" style="min-height: 500px">
                            <div class="row">

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <fieldset>
                                        <legend>
                                            <h6 class=" fw-bold text-left">Registration Reports</h6>
                                        </legend>
                                        <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                            <a class="list-group-item" href="#">Template 1
                                                <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                            </a>
                                            <a class="list-group-item" href="#">Template 1
                                                <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                            </a>

                                        </div>
                                    </fieldset>

                                </div>

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Payment Reports</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                            </div>
                                        </fieldset>
                                    </div>

                                </div>

                                <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                    <div>
                                        <fieldset>
                                            <legend>
                                                <h6 class=" fw-bold text-left">Examination Reports</h6>
                                            </legend>
                                            <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                                <a class="list-group-item" href="#">Template 1
                                                    <span class="text-danger">(Available Formats: Excel, PDF)</span>
                                                </a>
                                            </div>
                                        </fieldset>
                                    </div>


                                </div>


                            </div>

                            <div class="row">
                                @if (app('Menu')->canCreate(Auth::user()->role_id, 7) == true)
                                    <div class="col-lg-4 col-12 mb-5" style="font-size: 12px;">
                                        <div>
                                            <fieldset>
                                                <legend>
                                                    <h6 class=" fw-bold text-left">Downloaable Resources</h6>
                                                </legend>
                                                <div class="list-group" style="border: 1px solid #dee2e6 !important">
                                                    <a class="list-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#attendanceSheet" data-backdrop="static">Attendance
                                                        Sheet<br />
                                                        <span class="text-danger">(Available Formats: PDF)</span>
                                                    </a>
                                                    <a class="list-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#packingSchedule" data-backdrop="static">Packing
                                                        Schedule<br />
                                                        <span class="text-danger">(Available Formats: PDF)</span>
                                                    </a>
                                                    <a class="list-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#examinerScoresheet"
                                                        data-backdrop="static">Examiner's
                                                        Score Sheet<br />
                                                        <span class="text-danger">(Available Formats: PDF)</span>
                                                    </a>
                                                    <a class="list-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#entryScheduleForm" data-backdrop="static">Entry
                                                        Schedule/CA Form<br />
                                                        <span class="text-danger">(Available Formats: PDF)</span>
                                                    </a>
                                                    <a class="list-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#tradeRegAnalysis"
                                                        data-backdrop="static">Enterpreneurial Trade Subject
                                                        Registration Analysis<br />
                                                        <span class="text-danger">(Available Formats: PDF)</span>
                                                    </a>
                                                </div>
                                            </fieldset>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    @if (app('Menu')->canCreate(Auth::user()->role_id, 7) == true)
        <!-- Modal -->
        <div class="modal fade" id="attendanceSheet" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title mb-0" id="newCatgoryLabel">
                            Download Attendance Sheet
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <form id="myForm" method="post" action="{{ route('admin.attendanceSheetDownload') }}"
                        target="_blank">
                        @csrf
                        <div class="modal-body">

                            <div class="row">

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>School</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="aschool" name="school_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select School</option>
                                        @foreach ($schools as $sch)
                                            <option value="{{ $sch->id }}">{{ $sch->school_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Session</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="asession" name="session_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Session</option>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session->id }}">{{ $session->exam_year }} Session</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Examination</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="aexam" name="exam_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Examination</option>
                                        @foreach ($examTypes as $et)
                                            <option value="{{ $et->id }}">{{ $et->examination }} Session</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Subject</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="asubject" name="subject_id" class="form-select" data-width="100%"
                                        required>
                                        {{-- <option value="">Select Subject</option> --}}
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Download Attendance Sheet</button>
                            <button type="button" class="btn btn-outline-primary ms-2"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="packingSchedule" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title mb-0" id="newCatgoryLabel">
                            Download Parking Schedule
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <form id="myForm" method="post" action="{{ route('admin.packingScheduleDownload') }}"
                        target="_blank">
                        @csrf
                        <div class="modal-body">

                            <div class="row">

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Local Government</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="blga" name="lga" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select LGA</option>
                                        @foreach ($localGovernments as $lga)
                                            <option value="{{ $lga->lgea }}">{{ $lga->lgea }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Session</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="bsession" name="session_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Session</option>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session->id }}">{{ $session->exam_year }} Session
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Examination</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="bexam" name="exam_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Examination</option>
                                        @foreach ($examTypes as $et)
                                            <option value="{{ $et->id }}">{{ $et->examination }} Session</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div id="focusdiv" class="mb-3 col-12 col-md-12" style="display: none">
                                    <label class="form-label"><strong>Focus Area</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="bfocus" name="focus_area" class="form-select" data-width="100%">
                                        {{-- <option value="">Select Focus Area</option> --}}
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Download Packing Schedule</button>
                            <button type="button" class="btn btn-outline-primary ms-2"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <!-- Modal -->
        <div class="modal fade" id="examinerScoresheet" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title mb-0" id="newCatgoryLabel">
                            Examiner's Score Sheet
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <form id="myForm" method="post" action="{{ route('admin.examinerScoresheetDwnld') }}"
                        target="_blank">
                        @csrf
                        <div class="modal-body">

                            <div class="row">

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>School</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="cschool" name="school_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select School</option>
                                        @foreach ($schools as $sch)
                                            <option value="{{ $sch->id }}">{{ $sch->school_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Session</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="csession" name="session_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Session</option>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session->id }}">{{ $session->exam_year }} Session
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Examination</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="cexam" name="exam_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Examination</option>
                                        @foreach ($examTypes as $et)
                                            <option value="{{ $et->id }}">{{ $et->examination }} Session</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div id="divfocus" class="mb-3 col-12 col-md-12" style="display: none">
                                    <label class="form-label"><strong>Focus Area</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="cfocus" name="focus_area" class="form-select" data-width="100%">
                                        {{-- <option value="">Select Focus Area</option> --}}
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Download Examiner's Score Sheet</button>
                            <button type="button" class="btn btn-outline-primary ms-2"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="entryScheduleForm" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title mb-0" id="newCatgoryLabel">
                            Entry Schedule/CA Form
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <form id="myForm" method="post" action="{{ route('admin.entryScheduleDwnld') }}"
                        target="_blank">
                        @csrf
                        <div class="modal-body">

                            <div class="row">

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>School</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dschool" name="school_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select School</option>
                                        @foreach ($schools as $sch)
                                            <option value="{{ $sch->id }}">{{ $sch->school_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Session</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dsession" name="session_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Session</option>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session->id }}">{{ $session->exam_year }} Session
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Examination</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dexam" name="exam_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Examination</option>
                                        @foreach ($examTypes as $et)
                                            <option value="{{ $et->id }}">{{ $et->examination }} Session</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div id="focusareadiv" class="mb-3 col-12 col-md-12" style="display: none">
                                    <label class="form-label"><strong>Focus Area</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="dfocus" name="focus_area" class="form-select" data-width="100%">
                                        {{-- <option value="">Select Focus Area</option> --}}
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Download Entry Schedule Form</button>
                            <button type="button" class="btn btn-outline-primary ms-2"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="tradeRegAnalysis" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mb-0" id="newCatgoryLabel">
                            Enterpreneurial Trade Subject Registration Analysis
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <form id="myForm" method="post" action="{{ route('admin.tradeRegAnalysis') }}" target="_blank">
                        @csrf
                        <div class="modal-body">

                            <div class="row">

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Local Government</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="alga" name="lga" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select LGA</option>
                                        @foreach ($localGovernments as $lga)
                                            <option value="{{ $lga->lgea }}">{{ $lga->lgea }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-12 col-md-12">
                                    <label class="form-label"><strong>Session</strong> <span
                                            class="text-danger">*</span></label>
                                    <select id="esession" name="session_id" class="form-select" data-width="100%"
                                        required>
                                        <option value="">Select Session</option>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session->id }}">{{ $session->exam_year }} Session
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Download Analysis Sheet</button>
                            <button type="button" class="btn btn-outline-primary ms-2"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script type="text/javascript">
        document.getElementById("reports").classList.add('active');
    </script>
@endsection



@section('customjs')
    <script type="text/javascript">
        $('#aexam').change(function() {
            var exam = $(this).val();
            $('#asubject').html(
                '<option value="">Fetching data, please wait...</option>'); // Show "Fetching data" message
            $.ajax({
                url: "/ajax/get-subjects/" + exam,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    var options = "<option value=''>Select Subject</option>";
                    $.each(data, function(key, value) {
                        options += "<option value='" + key + "'>" + value + "</option>";
                    });
                    $('#asubject').html(options);
                }
            });
        });

        $('#bexam').change(function() {
            var exam = $(this).val();
            if (exam == 2) {
                $("#focusdiv").css("display", "block");
                $("#bfocus").attr("required", true);
                $('#bfocus').html(
                    '<option value="">Fetching data, please wait...</option>'); // Show "Fetching data" message
                $.ajax({
                    url: "/ajax/get-focusAreas/" + exam,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var options = "<option value=''>Select Focus Area</option>";
                        $.each(data, function(key, value) {
                            options += "<option value='" + value + "'>" + value + "</option>";
                        });
                        $('#bfocus').html(options);
                    }
                });
            } else {
                $("#focusdiv").css("display", "none");
                $("#bfocus").removeAttr("required");
            }
        });

        $('#cexam').change(function() {
            var exam = $(this).val();
            if (exam == 2) {
                $("#divfocus").css("display", "block");
                $("#cfocus").attr("required", true);
                $('#cfocus').html(
                    '<option value="">Fetching data, please wait...</option>'); // Show "Fetching data" message
                $.ajax({
                    url: "/ajax/get-focusAreas/" + exam,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var options = "<option value=''>Select Focus Area</option>";
                        $.each(data, function(key, value) {
                            options += "<option value='" + value + "'>" + value + "</option>";
                        });
                        $('#cfocus').html(options);
                    }
                });
            } else {
                $("#divfocus").css("display", "none");
                $("#cfocus").removeAttr("required");
            }
        });

        $('#dexam').change(function() {
            var exam = $(this).val();
            if (exam == 2) {
                $("#focusareadiv").css("display", "block");
                $("#dfocus").attr("required", true);
                $('#dfocus').html(
                    '<option value="">Fetching data, please wait...</option>'); // Show "Fetching data" message
                $.ajax({
                    url: "/ajax/get-focusAreas/" + exam,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var options = "<option value=''>Select Focus Area</option>";
                        $.each(data, function(key, value) {
                            options += "<option value='" + value + "'>" + value + "</option>";
                        });
                        $('#dfocus').html(options);
                    }
                });
            } else {
                $("#focusareadiv").css("display", "none");
                $("#dfocus").removeAttr("required");
            }
        });
    </script>
@endsection
