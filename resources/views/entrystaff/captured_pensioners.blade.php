@extends('entrystaff.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Captured Pensioners</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <th>S/No.</th>
                                            <th>File Number</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            <th>Other Names</th>
                                            <th>Gender</th>
                                            <th>Life Status</th>
                                            <th>Payroll Status</th>
                                            <th>Action</th>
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
                                                <td>{{ ucwords($pensioner->gender) }}</td>
                                                <td>{{ ucwords($pensioner->category) }}</td>
                                                <td>{{ ucwords($pensioner->payroll_status) }}</td>

                                                <td class="align-middle">

                                                    <div class="btn-group dropdown">
                                                        <button class="btn btn-primary btn-sm dropdown-toggle"
                                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            Action
                                                        </button>
                                                        <ul class="dropdown-menu" role="menu" style="">
                                                            <li>
                                                                <a class="dropdown-item mb-2"
                                                                    href="{{ route('de.editPensionerDetails', [$pensioner->workgroup_id, $pensioner->id]) }}">Edit
                                                                    Details</a>
                                                                <a class="dropdown-item mb-2"
                                                                    href="{{ route('de.pensionerDetails', [$pensioner->workgroup_id, $pensioner->id]) }}">View
                                                                    Details</a>
                                                                <a class="dropdown-item mb-2"
                                                                    href="{{ route('de.viewPensionerPaymentsHistory', [$pensioner->workgroup_id, $pensioner->id]) }}">Payment
                                                                    History</a>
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



    <script type="text/javascript">
        document.getElementById("captured").classList.add('active');
    </script>
@endsection
