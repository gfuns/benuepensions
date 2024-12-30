@extends('entrystaff.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">New Pensioner Capture</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-7">
                                <form method="POST" action="{{ route('de.initiateDataCapture') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="currentPassword"><strong>Pensioner File Number</strong></label>
                                                <input type="text" name="file_number" class="form-control"
                                                    id="filenumber" placeholder="Pensioner File Number"
                                                    value="{{ old('file_number') }}" required />

                                                @error('current_password')
                                                    <span class="" role="alert">
                                                        <strong
                                                            style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <input type="hidden" name="workgroup_id" value="{{ $workgroup }}" />
                                    </div>

                                    <div class="card-action">
                                        <button type="submit" class="btn btn-primary">Find Pensioner</button>
                                    </div>
                                </form>
                            </div>

                            @if (isset($pensioner))
                                <div class="table-responsive mb-5">
                                    <table class="table mb-0 text-nowrap table-hover table-centered">
                                        <thead>
                                            <tr>
                                                <td class="th">File Number.</td>
                                                <td class="th">Surname</td>
                                                <td class="th">First Name</td>
                                                <td class="th">Other Names</td>
                                                <td class="th">Action</td>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <tr>
                                                <td>{{ $pensioner->file_number }}</td>
                                                <td>{{ $pensioner->surname }}</td>
                                                <td>{{ $pensioner->first_name }}</td>
                                                <td>{{ $pensioner->other_names }}</td>

                                                <td class="align-middle">
                                                    <a href="{{ route("de.personalInformation", [$pensioner->workgroup_id, $pensioner->id]) }}">
                                                        <button class="btn btn-primary btn-sm" type="button">Capture Pensioner</button>
                                                    </a>

                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("capture").classList.add('active');
    </script>
@endsection
