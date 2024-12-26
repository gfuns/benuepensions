@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Pensioners Yet To Be Captured</h4>
                                <button class="btn btn-primary btn-round ms-auto btn-sm" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasRight">
                                    <i class="fa fa-plus"></i>
                                    Upload Pensioners For Capture
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <th>S/No.</th>
                                            <th style="white-space: nowrap">File Number</th>
                                            <th>Surname</th>
                                            <th style="white-space: nowrap">First Name</th>
                                            <th style="white-space: nowrap">Other Names</th>
                                            <th style="white-space: nowrap">Annual Pension</th>
                                            <th>Gratuity</th>
                                            <th>Date Uploaded</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($uncapturedPensioners as $up)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $up->file_number }}</td>
                                                <td>{{ $up->surname }}</td>
                                                <td>{{ $up->first_name }}</td>
                                                <td>{{ $up->other_names }}</td>
                                                <td>&#8358;{{ number_format($up->annual_pension, 2) }}</td>
                                                <td>&#8358;{{ number_format($up->gratuity, 2) }}</td>
                                                <td>{{ date_format($up->created_at, 'jS M, Y g:ia') }}</td>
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
                <h3 class="offcanvas-title" id="offcanvasExampleLabel">Upload Pensioners For Capture</h3>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <!-- card body -->
            <div class="container">
                <!-- form -->
                <form method="post" action="{{ route("wg.importPensioners") }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <p style="color:red"><strong>Please download the Pensioner Template and populate it with
                                pensioner records. You can then upload the populated file for import.</strong></a></p>
                        <hr />
                        <!-- form group -->
                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Select File To Upload </strong><span
                                    class="text-danger">*</span></label>
                            <input type="file" name="pensioners" class="form-control" placeholder="Select File To Upload"
                                required>
                        </div>

                        <div class="mb-3 col-12">
                            <label class="form-label"><strong>Pensioner File Template:</strong></label>
                            <a href="{{ asset('PensionerUploadTemplate.xlsx') }}">[Download Template]</a>
                        </div>

                        <input type="hidden" name="workgroup" value="{{ app('WorkGroup')->getWorkGroup()->id }}" />

                        <div class="col-md-12 border-bottom"></div>
                        <!-- button -->
                        <div class="col-12 mt-4">
                            <button class="btn btn-primary" type="submit">Upload Pensioners</button>
                            <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas"
                                aria-label="Close">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script type="text/javascript">
        document.getElementById("upload").classList.add('active');
    </script>
@endsection
