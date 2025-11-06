@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Allowances For {{ $workGroup->workgroup }}</h4>
                                @if (app('Menu')->canCreate(Auth::user()->role_id, 7) == true)
                                    <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight">
                                        <i class="fa fa-plus"></i>
                                        New Allowance
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="add-row" class="display table table-hover">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">Allowance Name</td>
                                            <td class="th">Allowance Code</td>
                                            <td class="th">Status</td>
                                            @if (app('Menu')->canEdit(Auth::user()->role_id, 7) == true)
                                                <td class="th">Action</td>
                                            @endif
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($allowances as $allow)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td style="white-space: nowrap">{{ $allow->allowance_name }}</td>
                                                <td>{{ $allow->allowance_code }}</td>
                                                <td>
                                                    @if ($allow->status == 'active')
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($allow->status) }}</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($allow->status) }}</span>
                                                    @endif
                                                </td>
                                                @if (app('Menu')->canEdit(Auth::user()->role_id, 7) == true)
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
                                                                        data-bs-target="#updateAllowance"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $allow->id }}"
                                                                        data-allowance="{{ $allow->allowance_name }}"
                                                                        data-code="{{ $allow->allowance_code }}"><i
                                                                            class="fa fa-edit dropdown-item-icon"></i> Edit
                                                                        Allowance</a>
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


    @if (app('Menu')->canCreate(Auth::user()->role_id, 7) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel">Add New Allowance</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form class="needs-validation" method="post" action="{{ route('admin.storeWorkgroupAllowance') }}">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Allowance Name</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="" type="text" name="allowance_name" class="form-control"
                                    placeholder="Enter Allowance Name" required>
                                <div class="invalid-feedback">Please provide allowancd name.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Allowance Code</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="" type="text" name="allowance_code" class="form-control"
                                    placeholder="Enter Work Allowance Code" required>
                                <div class="invalid-feedback">Please provide work allowance code.</div>
                            </div>

                            <input id="" type="hidden" name="workgroup_id" class="form-control"
                                value="{{ $workGroup->id }}" required>

                            <div class="col-md-12 border-bottom"></div>
                            <!-- button -->
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary" type="submit">Add Allowance</button>
                                <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                    aria-label="Close">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if (app('Menu')->canEdit(Auth::user()->role_id, 7) == true)
        <div class="offcanvas offcanvas-end" tabindex="-1" id="updateAllowance" style="width: 600px;">
            <div class="offcanvas-body" data-simplebar>
                <div class="offcanvas-header px-2 pt-0">
                    <h3 class="offcanvas-title" id="offcanvasExampleLabel"> Update Allowance Information</h3>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- card body -->
                <div class="container">
                    <!-- form -->
                    <form class="needs-validation" novalidate method="post"
                        action="{{ route('admin.updateWorkgroupAllowance') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- form group -->
                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Allowance Name<strong> <span
                                                class="text-danger">*</span></label>
                                <input id="allowance" type="text" name="allowance_name" class="form-control"
                                    placeholder="Enter Allowance Name" required>
                                <div class="invalid-feedback">Please provide allowancd name.</div>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label"><strong>Allowance Code</strong> <span
                                        class="text-danger">*</span></label>
                                <input id="code" type="text" name="allowance_code" class="form-control"
                                    placeholder="Enter Work Allowance Code" required>
                                <div class="invalid-feedback">Please provide work allowance code.</div>
                            </div>

                            <input id="myid" type="hidden" name="allowance_id" class="form-control"
                                value="" required>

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
        document.getElementById("allowances").classList.add('active');
    </script>
@endsection
