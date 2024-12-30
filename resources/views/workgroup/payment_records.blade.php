@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Payment Records</div>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive mb-5">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">File Number</td>
                                            <td class="th">Surname</td>
                                            <td class="th">First Name</td>
                                            <td class="th">Other Names</td>
                                            <td class="th">Gender</td>
                                            <td class="th">Date Of Birth</td>
                                            <td class="th">Action</td>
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
                                                <td>{{ $pensioner->dob }}</td>

                                                <td class="align-middle">
                                                    <a
                                                        href="{{ route('wg.viewPensionerPaymentsHistory', [$pensioner->workgroup_id, $pensioner->id]) }}">
                                                        <button class="btn btn-primary btn-sm" type="button">View
                                                            Payments</button>
                                                    </a>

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
        document.getElementById("payments").classList.add('active');
    </script>
@endsection
