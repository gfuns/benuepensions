@extends('entrystaff.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">View Pensioner Payment History</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-7">
                                <form method="POST" action="{{ route('de.retrievePensionerPayments') }}">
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
                                        <button type="submit" class="btn btn-primary">Retrieve Payment Records</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("pay").classList.add('active');
        document.getElementById("payments").classList.add('show');
        document.getElementById("history").classList.add('active');
    </script>
@endsection
