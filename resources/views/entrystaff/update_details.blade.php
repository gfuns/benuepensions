@extends('entrystaff.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Update Pensioner Information</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('de.updatePensionerDetails') }}">
                                    @csrf
                                    <p class="ms-2"><strong>Please Note: All Fields Marked ( <span
                                                style="color:red">*</span>
                                            ) are Compulsory.</strong></p>
                                    <div class="row">

                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Pensioner's Phone Number
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="phone_number" class="col-8 form-control"
                                                            id="phoneNumber" placeholder="Pensioner's Phone Number"
                                                            value="{{ $pensioner->phone_number }}" required />
                                                        @error('phone_number')
                                                            <span class="" role="alert">
                                                                <strong
                                                                    style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>


                                            </div>
                                        </div>


                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Pensioner's Permanent
                                                                Address
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="permanent_address" class="col-8 form-control"
                                                            id="permanentAddress"
                                                            placeholder="Pensioner's Permanent Address"
                                                            value="{{ $pensioner->permanent_address }}" required />
                                                        @error('permanent_address')
                                                            <span class="" role="alert">
                                                                <strong
                                                                    style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>


                                            </div>
                                        </div>

                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Next Of Kin's Phone
                                                                Number <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="nok_phone_number"
                                                            class="col-8 form-control" id="nokPhoneNumber"
                                                            placeholder="Next Of Kin's Phone Number" value="{{ $pensioner->nok->phone_number }}"
                                                            required />
                                                        @error('nok_phone_number')
                                                            <span class="" role="alert">
                                                                <strong
                                                                    style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>


                                            </div>
                                        </div>

                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Next Of Kin's Contact
                                                                Address <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="nok_address" class="col-8 form-control"
                                                            id="nokAddress" placeholder="Next Of Kin's Contact Address"
                                                            value="{{ $pensioner->nok->contact_address }}" required />
                                                        @error('nok_address')
                                                            <span class="" role="alert">
                                                                <strong
                                                                    style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>


                                            </div>
                                        </div>




                                        <input type="hidden" name="pensioner_id" value="{{ $pensioner->id }}" />

                                    </div>

                                    <div class="card-action">
                                        <button type="submit" class="btn btn-primary pull-right">Update Pensioner
                                            Details</button>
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
        document.getElementById("captured").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script type="text/javascript">
        // Usage on an input field
        document.getElementById("nokPhoneNumber").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("phoneNumber").addEventListener("keydown", allowOnlyNumbersAndDecimal);
    </script>
@endsection
