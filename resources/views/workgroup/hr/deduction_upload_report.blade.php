@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Pensioners Extra Deductions Upload Report</h4>
                                @if ($uploadErrors > 0)
                                    <a href="{{ route('wg.screenExtraDeductionUpload', [app('WorkGroup')->getWorkGroup()->id, $trackingCode]) }}"
                                        class="btn btn-primary btn-sm ms-auto">Resolve Upload Issues</a>
                                @else
                                    <a href="{{ route('wg.finalizeExtraDeductionUpload', [app('WorkGroup')->getWorkGroup()->id, $trackingCode]) }}"
                                        class="btn btn-success btn-sm ms-auto">Finalize Extra Deductions Upload</a>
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
                                            <td class="th">Config. Type</td>
                                            <td class="th">Amount (&#8358;)</td>
                                            <td class="th">Percentage</td>
                                            <td class="th">Tenure</td>
                                            <td class="th">Status</td>
                                            <td class="th">Action</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($uploadReport as $up)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $up->file_number }}</td>
                                                <td>{{ $up->pensioner == null ? '' : $up->pensioner->surname . ', ' . $up->pensioner->first_name . ' ' . $up->pensioner->other_names }}
                                                </td>
                                                <td>{{ $up->deduction == null ? '' : ucwords(strtolower($up->deduction->deduction_name)) }}
                                                </td>
                                                <td>{{ $up->config_type }} </td>
                                                <td>{{ number_format($up->amount, 2) }}</td>
                                                <td>{{ number_format($up->percentage, 2) }}%</td>
                                                <td>{{ $up->tenure }} Months</td>

                                                <td>
                                                    @if ($up->imported == 1)
                                                        <span class="badge badge-success p-2"
                                                            style="font-size: 12px">Accepted</span>
                                                    @else
                                                        <span class="badge badge-danger p-2"
                                                            style="font-size: 12px">Rejected</span>
                                                    @endif
                                                </td>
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
                                                                        data-comment="{{ $up->comment }}"
                                                                        class="fe fe-eye dropdown-item-icon"></i>View
                                                                        Comment</a>

                                                                    <a class="dropdown-item mb-2" href="#"
                                                                        data-bs-toggle="offcanvas"
                                                                        data-bs-target="#resolveAUploadIssue"
                                                                        data-backdrop="static"
                                                                        data-myid="{{ $up->id }}"
                                                                        data-fileno="{{ $up->file_number }}"
                                                                        data-allowance="{{ $up->deduction_id }}"
                                                                        data-tenure="{{ $up->tenure }}"
                                                                        data-amount="{{ $up->amount }}"
                                                                        data-percentage="{{ $up->percentage }}"
                                                                        data-pensionerid="{{ $up->pensioner_id }}"><i
                                                                            class="fe fe-eye dropdown-item-icon"></i>Resolve
                                                                        Issue</a>
                                                                </li>

                                                            </ul>
                                                        </div>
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


    <div class="offcanvas offcanvas-end" tabindex="-1" id="resolveAUploadIssue" style="width: 600px;">
        <div class="offcanvas-body" data-simplebar>
            <div class="offcanvas-header px-2 pt-0">
                <h3 class="offcanvas-title" id="offcanvasExampleLabel">Resolve Extra Allowances Upload Issue</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form method="post" action="{{ route('wg.resolveExtraDeductionImportIssue') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- form group -->
                        <div class="mb-3 mt-3 col-12">
                            <label class="form-label"><strong>File Number </strong><span
                                    class="text-danger">*</span></label>
                            <input id="fileno" type="text" name="file_number" class="form-control"
                                placeholder="Enter File Number" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Deduction:</strong></label>
                            <select id="allowance" name="deduction" class="form-select" data-width="100%" required>
                                <option value="">Select Deduction</option>
                                @foreach ($workgroupDeductions as $wded)
                                    <option value="{{ $wded->id }}">{{ $wded->deduction_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Tenure (In Months)</strong></label>
                            <input id="tenure" type="text" name="tenure" class="form-control"
                                placeholder="Enter Tenure" oninput="validateInput(event)" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Percentage</strong></label>
                            <input id="percentage" type="text" name="percentage" class="form-control"
                                placeholder="Enter Percentage" oninput="validateInput(event)" required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Amount</strong></label>
                            <input id="amount" type="text" name="amount" class="form-control"
                                placeholder="Enter Amount" oninput="validateInput(event)" required>
                        </div>

                        <input id="myid" type="hidden" name="upload_id" class="form-control" required>
                        <input type="hidden" name="workgroup" value="{{ $workgroupId }}" class="form-control"
                            required>

                        <input type="hidden" id="pensionerid" value="">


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



    <!-- Modal -->
    <div class="modal fade" id="uploadComment" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title mb-0" id="newCatgoryLabel">
                        Extra Allowances Upload Comment
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <div class="modal-body">
                    <p id="comment" style="font-weight: bold; color:red"></p> Please use the resolve issue option to
                    resolve the issue stated above.

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script type="text/javascript">
        document.getElementById("extraDed").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#percentage').on('keyup change', function() {
                let percentage = $(this).val();
                let pensionerId = $('#pensionerid').val();

                // Only call if percentage is not empty and greater than 0
                if (percentage !== '' && percentage > 0) {
                    $.ajax({
                        url: `/ajax/get-amount/${pensionerId}/${percentage}`,
                        type: 'GET',
                        success: function(response) {
                            // response is the computed amount from controller
                            $('#amount').val(response);
                        },
                        error: function(xhr) {
                            $('#percentage').val(0.00);
                        }
                    });
                }
            });
        });
    </script>
@endsection
