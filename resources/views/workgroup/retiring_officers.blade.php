@extends('workgroup.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Projected Retiring Officers</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="table mb-0 text-nowrap table-hover table-centered">
                                    <thead>
                                        <tr>
                                            <td class="th">S/No.</td>
                                            <td class="th">SubHead Number</td>
                                            <td class="th">Surname</th>
                                            <td class="th">First Name</td>
                                            <td class="th">Other Names</td>
                                            <td class="th">Date Of Birth</td>
                                            <td class="th">Employment Date</td>
                                            <td class="th">Details</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($retiringOfficers as $ret)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $ret->file_number }}</td>
                                                <td>{{ $ret->surname }}</td>
                                                <td>{{ $ret->first_name }}</td>
                                                <td>{{ $ret->other_names }}</td>
                                                <td>&#8358;{{ number_format($ret->annual_pension, 2) }}</td>
                                                <td>&#8358;{{ number_format($ret->gratuity, 2) }}</td>
                                                <td class="align-middle">
                                                    <button class="btn btn-primary btn-sm" type="button">
                                                        View Details
                                                    </button>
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
        document.getElementById("incoming").classList.add('active');
    </script>
@endsection
