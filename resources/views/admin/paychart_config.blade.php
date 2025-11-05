@extends('admin.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Paychart Configuration</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="add-row" class="display table table-hover">
                                    <thead>
                                        <tr>
                                            <th>S/No.</th>
                                            <th>Work Group</th>
                                            <th>Code</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($workgroups as $wg)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td style="white-space: nowrap">{{ $wg->workgroup }}</td>
                                                <td>{{ $wg->code }}</td>
                                                <td>
                                                    @if ($wg->status == 'active')
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($wg->status) }}</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($wg->status) }}</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle">
                                                    <div class="btn-group dropdown">
                                                        <button class="btn btn-primary btn-sm dropdown-toggle"
                                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            Action
                                                        </button>
                                                        <ul class="dropdown-menu" role="menu" style="">
                                                            <li>
                                                                <a class="dropdown-item mb-2"
                                                                    href="{{ route('admin.workgroupAllowances', [$wg->id]) }}"><i class="fa fa-cog"></i> Manage
                                                                    Allowances</a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item mb-2"
                                                                    href="{{ route('admin.workgroupDeductions', [$wg->id]) }}"><i class="fa fa-cog"></i> Manage
                                                                    Deductions</a>
                                                            </li>
                                                        </ul>
                                                    </div>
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


    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" style="width: 600px;">
        <div class="offcanvas-body" data-simplebar>
            <div class="offcanvas-header px-2 pt-0">
                <h3 class="offcanvas-title" id="offcanvasExampleLabel">Create New Work Group</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form class="needs-validation" novalidate method="post" action="{{ route('admin.storeWorkGroup') }}">
                    @csrf
                    <div class="row">
                        <!-- form group -->
                        <div class="mb-3 col-12">
                            <label class="form-label">Work Group <span class="text-danger">*</span></label>
                            <input type="text" name="workgroup" class="form-control" placeholder="Enter Work Group"
                                required>
                            <div class="invalid-feedback">Please provide work group.</div>
                        </div>
                        <div class="mb-3 col-12">
                            <label class="form-label">Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" placeholder="Enter Code" required>
                            <div class="invalid-feedback">Please provide work group code.</div>
                        </div>

                        <div class="col-md-12 border-bottom"></div>
                        <!-- button -->
                        <div class="col-12 mt-4">
                            <button class="btn btn-primary" type="submit">Create Work Group</button>
                            <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                aria-label="Close">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="editWorkGroup" style="width: 600px;">
        <div class="offcanvas-body" data-simplebar>
            <div class="offcanvas-header px-2 pt-0">
                <h3 class="offcanvas-title" id="offcanvasExampleLabel"> Update Work Group Details</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form class="needs-validation" novalidate method="post" action="{{ route('admin.updateWorkGroup') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- form group -->
                        <div class="mb-3 col-12">
                            <label class="form-label">Work Group <span class="text-danger">*</span></label>
                            <input id="workgroup" type="text" name="workgroup" class="form-control"
                                placeholder="Enter Work Group" required>
                            <div class="invalid-feedback">Please provide work group.</div>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label">Code <span class="text-danger">*</span></label>
                            <input id="code" type="text" name="code" class="form-control"
                                placeholder="Enter Work Group Code" required>
                            <div class="invalid-feedback">Please provide work group code.</div>
                        </div>

                        <input id="myid" type="hidden" name="workgroup_id" class="form-control" required>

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

    <script type="text/javascript">
        document.getElementById("paychart").classList.add('active');
    </script>
@endsection
