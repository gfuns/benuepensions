@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Pensioners Extra Allowances</h4>
                                @if (app('Menu')->canCreate(Auth::user()->role_id, 13) == true)
                                    <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight">
                                        <i class="fa fa-plus"></i>
                                        Upload Pensioner Allowances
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
                                            <td class="th">Allowance</td>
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
                                        @foreach ($extraAllowances as $ea)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $ea->pensioner->file_number }}</td>
                                                <td>{{ $ea->pensioner->surname . ', ' . $ea->pensioner->first_name . ' ' . $ea->pensioner->other_names }}
                                                </td>
                                                <td>{{ ucwords(strtolower($ea->allowance->allowance_name)) }}</td>
                                                <td>&#8358;{{ number_format($ea->getAmount(), 2) }} </td>

                                                <td>
                                                    @if ($ea->status == 'terminated')
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($ea->status) }}</span>
                                                    @else
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($ea->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $ea->tenure }} Months</td>
                                                <td>{{ date_format(new DateTime($ea->start_date), 'F, Y') }}</td>
                                                <td>{{ date_format(new DateTime($ea->end_date), 'F, Y') }}</td>
                                                @if (app('Menu')->canEdit(Auth::user()->role_id, 13) == true)
                                                    <td class="align-middle">
                                                        @if ($ea->status == 'running')
                                                            <a style="cursor: pointer;"
                                                                href="{{ route('wg.terminateExtraAllowance', [$ea->workgroup_id, $ea->id]) }}">
                                                                <button class="btn btn-danger btn-xs" type="button"
                                                                    style="font-weight:bold"
                                                                    onclick="return confirm('Are you sure you want to terminate this allowance?');">Terminate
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
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel">Upload Extra Allowances</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form method="post" action="{{ route('wg.UploadExtraAllowances') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 mt-3 col-12">
                                <label class="form-label"><strong>Select File To Upload </strong><span
                                        class="text-danger">*</span></label>
                                <input type="file" name="extra_allowances" class="form-control"
                                    placeholder="Select File To Upload" required>
                            </div>

                            <div class="mb-3 mt-3 col-12">
                                <label class="form-label"><strong>File Template:</strong></label>
                                <a href="{{ asset('Extra_Allowance_Template.xls') }}">[Download Template]</a>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Allowance Chart:</strong></label>
                                <a href="{{ route('wg.downloadAllowanceChart', [app('WorkGroup')->getWorkGroup()->id]) }}">[Download
                                    Allowance Chart]</a>
                            </div>

                            <input type="hidden" name="workgroup" value="{{ $workGroupId }}" />
                            <input type="hidden" name="tracking_code" value="{{ $trackingcode }}" />


                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Upload Extra Allowances</button>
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
        document.getElementById("extrAll").classList.add('active');
    </script>
@endsection
