@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex row">
                                <div class="col-12 col-lg-10 mb-3">
                                    <h4 class="card-title">Pensioners Upload Report</h4>
                                </div>

                                <div class="col-12 col-lg-2">
                                    @if ($uploadErrors > 0)
                                        <a href="{{ route('wg.screenPensionerUpload', [$workgroup, $uploadSession]) }}"><button
                                                class="btn btn-primary btn-round ms-auto btn-sm">
                                                <i class="fa fa-warning"></i>
                                                Resolve Upload Issues
                                            </button></a>
                                    @else
                                        <a
                                            href="{{ route('wg.finalizePensionerDataUpload', [$workgroup, $uploadSession]) }}"><button
                                                class="btn btn-primary btn-round ms-auto btn-sm">
                                                <i class="fa fa-upload"></i>
                                                Finalize Upload
                                            </button></a>
                                    @endif
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-centered" style="margin-bottom: 100px">
                                    <thead>
                                        <tr>
                                            <th>S/No.</th>
                                            <th style="white-space: nowrap">File Number</th>
                                            <th>Surname</th>
                                            <th style="white-space: nowrap">First Name</th>
                                            <th style="white-space: nowrap">Other Names</th>
                                            <th style="white-space: nowrap">Annual Pension</th>
                                            <th>Status</th>
                                            <th>Gratuity</th>
                                            <th>&nbsp;</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($uploadedPensioners as $up)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $up->file_number }}</td>
                                                <td>{{ $up->surname }}</td>
                                                <td>{{ $up->first_name }}</td>
                                                <td>{{ $up->other_names }}</td>
                                                <td>&#8358;{{ number_format($up->annual_pension, 2) }}</td>
                                                <td>
                                                    @if ($up->imported == 1)
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">Successful</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">Failed</span>
                                                    @endif
                                                </td>
                                                <td>&#8358;{{ number_format($up->gratuity, 2) }}</td>
                                                <td class="align-middle">

                                                    @if ($up->imported == 0)
                                                        <div class="btn-group dropdown">
                                                            <button class="btn btn-primary btn-sm dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <ul class="dropdown-menu" role="menu" style="">
                                                                <li>

                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#uploadComment"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $up->id }}"
                                                                        data-comment="{{ $up->comment }}"></i>View
                                                                        Comment</a>

                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="offcanvas"
                                                                        data-bs-target="#resolveUploadIssue"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $up->id }}"
                                                                        data-fileno="{{ $up->file_number }}"
                                                                        data-accountno="{{ $up->account_number }}"></i>Resolve
                                                                        Issues</a>


                                                                </li>
                                                            </ul>
                                                        </div>
                                                    @else
                                                        <button class="disabled btn btn-primary btn-sm dropdown-toggle"
                                                            type="button">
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



    <!-- Modal -->
    <div class="modal fade" id="uploadComment" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mb-0" id="newCatgoryLabel">
                        Pensioner Upload Comment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <div class="modal-body">
                    <p id="comment" style="font-weight: bold; color:red"></p>
                    Please use the resolve issue option to resolve the issue stated above.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



    <div class="offcanvas offcanvas-end" tabindex="-1" id="resolveUploadIssue" style="width: 600px;">
        <div class="offcanvas-body" data-simplebar>
            <div class="offcanvas-header px-2 pt-0">
                <h3 class="offcanvas-title" id="offcanvasExampleLabel">Resolve Employee Upload Issue</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form method="post" action="{{ route('wg.updatePensionerUploadData') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">

                        <div class="mb-3 col-12 col-md-12">
                            <label class="form-label"><strong>Pensioner File Number</strong> <span
                                    class="text-danger">*</span></label>
                            <input id="filenumber" type="text" name="file_number" class="form-control"
                                placeholder="Pensioner File Number" required>
                        </div>

                        <div class="mb-3 col-12 col-md-12">
                            <label class="form-label"><strong>Pensioner Account Number</strong> <span
                                    class="text-danger">*</span></label>
                            <input id="accountnumber" type="text" name="account_number" class="form-control"
                                placeholder="Pensioner Account Number" required>
                        </div>

                        <input id="myid" type="hidden" name="upload_id" class="form-control" required>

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
        document.getElementById("concierge").classList.add('active');
    </script>
@endsection
