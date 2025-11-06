@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Pensioners Extra Deductions</h4>
                                @if (app('Menu')->canCreate(Auth::user()->role_id, 13) == true)
                                    <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight">
                                        <i class="fa fa-plus"></i>
                                        Upload Pensioner Deductions
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">File No.</td>
                                            <td class="th">Pensioner Name</td>
                                            <td class="th">Deduction</td>
                                            <td class="th">Amount (&#8358;)</td>
                                            <td class="th">Status</td>
                                            <td class="th">Tenure</td>
                                            <td class="th">Start Date</td>
                                            <td class="th">End Date</td>
                                            @if (app('Menu')->canEdit(Auth::user()->role_id, 13) == true)
                                                <td class="th">Action</td>
                                            @endif
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($extraDeductions as $ed)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $ed->pensioner->file_number }}</td>
                                                <td>{{ $ed->pensioner->surname . ', ' . $ed->pensioner->first_name . ' ' . $ed->pensioner->other_names }}
                                                </td>
                                                <td>{{ ucwords(strtolower($ed->deduction->deduction_name)) }}</td>
                                                <td>&#8358;{{ number_format($ed->getAmount(), 2) }} </td>

                                                <td>
                                                    @if ($ed->status == 'terminated')
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($ed->status) }}</span>
                                                    @else
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($ed->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $ed->tenure }} Months</td>
                                                <td>{{ date_format(new DateTime($ed->start_date), 'F, Y') }}</td>
                                                <td>{{ date_format(new DateTime($ed->end_date), 'F, Y') }}</td>
                                                @if (app('Menu')->canEdit(Auth::user()->role_id, 13) == true)
                                                    <td class="align-middle">
                                                        @if ($ed->status == 'running')
                                                            <a style="cursor: pointer;"
                                                                href="{{ route('wg.terminateExtraDeduction', [$ed->workgroup_id, $ed->id]) }}">
                                                                <button class="btn btn-danger btn-xs" type="button"
                                                                    style="font-weight:bold"
                                                                    onclick="return confirm('Are you sure you want to terminate this deduction?');">Terminate
                                                                </button></a>
                                                        @endif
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

    @if (app('Menu')->canCreate(Auth::user()->role_id, 13) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel">Upload Extra Deductions</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form method="post" action="{{ route('wg.UploadExtraDeductions') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 mt-3 col-12">
                                <label class="form-label"><strong>Select File To Upload </strong><span
                                        class="text-danger">*</span></label>
                                <input type="file" name="extra_deductions" class="form-control"
                                    placeholder="Select File To Upload" required>
                            </div>

                            <div class="mb-3 mt-3 col-12">
                                <label class="form-label"><strong>File Template:</strong></label>
                                <a href="{{ asset('Extra_Deduction_Template.xls') }}">[Download Template]</a>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Deduction Chart:</strong></label>
                                <a href="{{ route('wg.downloadDeductionChart', [app('WorkGroup')->getWorkGroup()->id]) }}">[Download
                                    Deduction Chart]</a>
                            </div>

                            <input type="hidden" name="workgroup" value="{{ $workGroupId }}" />
                            <input type="hidden" name="tracking_code" value="{{ $trackingcode }}" />


                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Upload Extra Deductions</button>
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
        document.getElementById("extraDed").classList.add('active');
    </script>
@endsection
