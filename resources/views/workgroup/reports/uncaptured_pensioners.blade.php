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
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Yet To Be Captured Pensioners</h4>
                                <button class="btn btn-primary ms-auto btn-sm">
                                    <a href="" style="color:white">
                                        <i class="far fa-file-excel"></i>
                                        Export To Excel
                                    </a>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">File Number</td>
                                            <td class="th">Surname</td>
                                            <td class="th">First Name</td>
                                            <td class="th">Other Names</td>
                                            <td class="th">Gratuity</td>
                                            <td class="th">Annual Pension</td>
                                            <td class="th">Monthly Pension</td>
                                            <td class="th">Capture Status</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($pensioners as $pensioner)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $pensioner->file_number }}</td>
                                                <td>{{ $pensioner->surname }}</td>
                                                <td>{{ $pensioner->first_name }}</td>
                                                <td>{{ $pensioner->other_names }}</td>
                                                <td>&#8358;{{ number_format($pensioner->gratuity , 2)}}</td>
                                                <td>&#8358;{{ number_format($pensioner->annual_pension, 2) }}</td>
                                                <td>&#8358;{{ number_format($pensioner->monthly_pension, 2) }}</td>
                                                <td>{{ ucwords($pensioner->capture_status) }}</td>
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



    <script type="text/javascript">
        document.getElementById("reports").classList.add('active');
    </script>
@endsection
