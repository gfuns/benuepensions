@extends('admin.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Platform Users</h4>
                                <button class="btn btn-primary ms-auto btn-sm" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasRight">
                                    <i class="fa fa-plus"></i>
                                    New User
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <th>S/No.</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            <th>Email</th>
                                            @if (Auth::user()->role_id == 1)
                                                <th>Work Group</th>
                                                <th>Payroll Rights</th>
                                            @endif
                                            <th>Assigned Role</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($administrators as $admin)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $admin->surname }}</td>
                                                <td>{{ $admin->first_name }}</td>
                                                <td>{{ $admin->email }}</td>
                                                @if (Auth::user()->role_id == 1)
                                                    <td>{{ isset($admin->workGroup) ? $admin->workGroup->code : '' }}</td>
                                                    <td>{{ ucwords( isset($admin->payroll_rights) ? "Payroll ".$admin->payroll_rights : 'Nil')  }}</td>
                                                @endif
                                                <td>{{ $admin->userRole->role }}</td>
                                                <td>
                                                    @if ($admin->status == 'active')
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">{{ ucwords($admin->status) }}</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">{{ ucwords($admin->status) }}</span>
                                                    @endif
                                                </td>
                                                <td class="align-middle">
                                                    @if ($admin->role_id != 1)
                                                        <div class="btn-group dropdown">
                                                            <button class="btn btn-primary btn-sm dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu" style="">
                                                                <li>
                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="modal" data-bs-target="#viewAdmin"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $admin->id }}"
                                                                        data-surname="{{ $admin->surname }}"
                                                                        data-firstname="{{ $admin->first_name }}"
                                                                        data-othernames="{{ $admin->othernames }}"
                                                                        data-email="{{ $admin->email }}"
                                                                        data-phone="{{ $admin->phone }}"
                                                                        data-workgroup="{{ $admin->workGroup->workgroup }}"
                                                                        data-payrollrights="{{ ucwords( isset($admin->payroll_rights) ? "Payroll ".$admin->payroll_rights : 'Nil')  }}"
                                                                        data-role="{{ $admin->userRole->role }}"
                                                                        data-datecreated="{{ date_format($admin->created_at, 'jS F, Y g:ia') }}"
                                                                        data-photo="{{ $admin->photo == null ? asset('backend/assets/img/profile.jpg') : $admin->photo }}"
                                                                        class="fe fe-eye dropdown-item-icon"></i>View
                                                                        Details</a>

                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="offcanvas"
                                                                        data-bs-target="#editAdmin" data-backdrop="static"
                                                                        data-myid="{{ $admin->id }}"
                                                                        data-surname="{{ $admin->surname }}"
                                                                        data-firstname="{{ $admin->first_name }}"
                                                                        data-othernames="{{ $admin->othernames }}"
                                                                        data-email="{{ $admin->email }}"
                                                                        data-phone="{{ $admin->phone }}"
                                                                        data-workgroup="{{ $admin->workgroup_id }}"
                                                                        data-payrollrights="{{ $admin->payroll_rights }}"
                                                                        data-role="{{ $admin->role_id }}"><i
                                                                            class="fe fe-eye dropdown-item-icon"></i>Edit
                                                                        Details</a>
                                                                </li>

                                                                @if ($admin->status == 'active')
                                                                    <a class="dropdown-item mb-2"
                                                                        href="{{ route('admin.suspendAdmin', [$admin->id]) }}"
                                                                        onclick="return confirm('Are you sure you want to suspend this account?')">Suspend
                                                                        Account</a>
                                                                @else
                                                                    <a class="dropdown-item mb-2"
                                                                        href="{{ route('admin.activateAdmin', [$admin->id]) }}"
                                                                        onclick="return confirm('Are you sure you want to activate this account?')">Activate
                                                                        Account</a>
                                                                @endif

                                                            </ul>
                                                        </div>
                                                    @else
                                                        <button class="btn btn-primary btn-sm dropdown-toggle disabled"
                                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            Action
                                                        </button>
                                                    @endif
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
                <h3 class="offcanvas-title" id="offcanvasExampleLabel">Add New User</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form method="post" action="{{ route('admin.storeAdmin') }}">
                    @csrf
                    <div class="row">
                        <!-- form group -->
                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Surname </strong><span class="text-danger">*</span></label>
                            <input type="text" name="surname" class="form-control" placeholder="Surname" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>First Name</strong> <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Other Names</strong></label>
                            <input type="text" name="other_names" class="form-control" placeholder="Other Names">
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Email Address</strong> <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Email Address"
                                required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Phone Number</strong></label>
                            <input id="numberInput" type="text" name="phone_number" class="form-control"
                                placeholder="Phone Number">
                        </div>

                        <div class="mb-4 col-12">
                            <label class="form-label"><strong>Work Group</strong> <span
                                    class="text-danger">*</span></label>
                            <select id="wgId" name="workgroup" class="form-select" data-width="100%" required>
                                <option value="">Select Work Group</option>
                                @foreach ($workgroups as $wg)
                                    <option value="{{ $wg->id }}">{{ $wg->workgroup }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4 col-12">
                            <label class="form-label"><strong>Assigned Role</strong> <span
                                    class="text-danger">*</span></label>
                            <select id="examId" name="assigned_role" class="form-select" data-width="100%" required>
                                <option value="">Select Role</option>
                                @foreach ($userRoles as $ur)
                                    <option value="{{ $ur->id }}">{{ $ur->role }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4 col-12">
                            <label class="form-label"><strong>Payroll Rights</strong></label>
                            <select id="payrights" name="payroll_rights" class="form-select" data-width="100%" required>
                                <option value="">Select Payroll Rights</option>
                                <option value="">No Rights</option>
                                <option value="preparation">Payroll Preparation Rights</option>
                                <option value="review">Payroll Review Rights</option>
                                <option value="approval">Payroll Approval Rights</option>
                                <option value="authorization">Payroll Authorization Rights</option>
                            </select>
                        </div>


                        <div class="col-md-12 border-bottom"></div>
                        <!-- button -->
                        <div class="col-12 mt-4">
                            <button class="btn btn-primary" type="submit">Add User</button>
                            <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                aria-label="Close">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Modal -->
    <div class="modal fade" id="viewAdmin" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title mb-0" id="newCatgoryLabel">
                        View User Account Details
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td class="">Surname</td>
                                <td class=""><span id="vsurname"></span></td>
                                <td class="" rowspan="7" align="right" style="text-align: center"><img
                                        src="" id="vphoto" class="img-responsive" style="max-width: 250px" />
                                </td>
                            </tr>

                            <tr>
                                <td class="">First Name</td>
                                <td class=""><span id="vfirstname"></span></td>
                            </tr>

                            <tr>
                                <td class="">Other Names</td>
                                <td class=""><span id="vothernames"></span></td>
                            </tr>

                            <tr>
                                <td class="">Email</td>
                                <td class=""><span id="vemail"></span></td>
                            </tr>

                            <tr>
                                <td class="">Phone Number</td>
                                <td class=""><span id="vphone"></span></td>
                            </tr>

                            <tr>
                                <td class="">Assigned Work Group</td>
                                <td class=""><span id="vWorkgroup"></span></td>
                            </tr>

                            <tr>
                                <td class="">Payroll Rights</td>
                                <td class=""><span id="vPayrollrights"></span></td>
                            </tr>

                            <tr>
                                <td class="">Assigned Role</td>
                                <td class=""><span id="vrole"></span></td>
                            </tr>

                            <tr>
                                <td class="">Date Created</td>
                                <td class="" colspan="2"><span id="vdatecreated"></span></td>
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


    <div class="offcanvas offcanvas-end" tabindex="-1" id="editAdmin" style="width: 600px;">
        <div class="offcanvas-body" data-simplebar>
            <div class="offcanvas-header px-2 pt-0">
                <h3 class="offcanvas-title" id="offcanvasExampleLabel">Update User Details</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form method="post" action="{{ route('admin.updateAdmin') }}">
                    @csrf
                    <div class="row">
                        <!-- form group -->
                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Surname </strong><span class="text-danger">*</span></label>
                            <input id='surname' type="text" name="surname" class="form-control"
                                placeholder="Surname" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>First Name</strong> <span
                                    class="text-danger">*</span></label>
                            <input id="firstname" type="text" name="first_name" class="form-control"
                                placeholder="First Name" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Other Names</strong></label>
                            <input id="othernames" type="text" name="other_names" class="form-control"
                                placeholder="Other Names">
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Email Address</strong> <span
                                    class="text-danger">*</span></label>
                            <input id="email" type="email" name="email" class="form-control"
                                placeholder="Email Address" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Phone Number</strong></label>
                            <input id="phone" type="text" name="phone_number" class="form-control numberInput"
                                placeholder="Phone Number">
                        </div>

                        <div class="mb-4 col-12">
                            <label class="form-label"><strong>Work Group</strong> <span
                                    class="text-danger">*</span></label>
                            <select id="assignedworkgroup" name="workgroup_id" class="form-select" data-width="100%"
                                required>
                                <option value="">Select Work Group</option>
                                @foreach ($workgroups as $wg)
                                    <option value="{{ $wg->id }}">{{ $wg->workgroup }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4 col-12">
                            <label class="form-label"><strong>Assigned Role</strong> <span
                                    class="text-danger">*</span></label>
                            <select id="assignedrole" name="assigned_role" class="form-select" data-width="100%"
                                required>
                                @foreach ($userRoles as $ur)
                                    <option value="{{ $ur->id }}">{{ $ur->role }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4 col-12">
                            <label class="form-label"><strong>Payroll Rights</strong></label>
                            <select id="payrollrights" name="payroll_rights" class="form-select" data-width="100%" required>
                                <option value="">Select Payroll Rights</option>
                                <option value="">No Rights</option>
                                <option value="preparation">Payroll Preparation Rights</option>
                                <option value="review">Payroll Review Rights</option>
                                <option value="approval">Payroll Approval Rights</option>
                                <option value="authorization">Payroll Authorization Rights</option>
                            </select>
                        </div>

                        <input id="myid" type="hidden" name="admin_id" class="form-control" required>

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
        document.getElementById("admins").classList.add('active');
    </script>
@endsection
