@extends('entrystaff.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Pansioner Gratuity/Arrears Payment Documentation</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('de.storePaymentRecord') }}">
                                    @csrf
                                    <p class="ms-2"><strong>Please Note: All Fields Marked ( <span
                                                style="color:red">*</span>
                                            ) are Compulsory.</strong></p>
                                    <div class="row">

                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Payment Date
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="date" name="payment_date" class="col-8 form-control"
                                                            id="paymentDate" placeholder="Payment Date" value=""
                                                            required />
                                                        @error('payment_date')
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
                                                        <label for="col-4 confirmPassword"><strong>Payment Type
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select id="paymentType" name="payment_type" class="form-select"
                                                            data-width="100%" required>
                                                            <option value="">Select Payment Type</option>
                                                            <option value="gratuity">Gratuity Payment</option>
                                                            <option value="pension arrears">Pension Arrears Payment</option>
                                                        </select>

                                                        @error('payment_type')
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
                                                        <label for="col-4 confirmPassword"><strong>P.V. Number <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="pv_number" class="col-8 form-control"
                                                            id="pvNumber" placeholder="P.V. Number" value=""
                                                            required />
                                                        @error('pv_number')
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
                                                        <label for="col-4 confirmPassword"><strong>Bank Name <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="bank" class="col-8 form-control"
                                                        id="bankName" value="{{ $pensioner->bank }}" placeholder="Account Number"
                                                        required readonly/>
                                                        {{-- <select id="bank" name="bank" class="form-select"
                                                            data-width="100%" required>
                                                            <option value="">Select Bank</option>
                                                            @foreach ($banks as $bank)
                                                                <option value="{{ $bank->bank_name }}">
                                                                    {{ $bank->bank_name }}</option>
                                                            @endforeach
                                                        </select> --}}

                                                        @error('bank')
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
                                                        <label for="col-4 confirmPassword"><strong>Account Number <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="account_number" class="col-8 form-control"
                                                            id="accountNumber" value="{{ $pensioner->account_number }}" placeholder="Account Number"
                                                            required readonly/>
                                                        @error('account_number')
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
                                                        <label for="col-4 confirmPassword"><strong>Amount Paid <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="amount_paid" class="col-8 form-control"
                                                            id="amountPaid" placeholder="Amount Paid" value=""
                                                            required />
                                                        @error('amount_paid')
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
                                        <button type="submit" class="btn btn-primary pull-right">Submit And
                                            Proceed</button>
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
        document.getElementById("document").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script type="text/javascript">
        // Usage on an input field
        document.getElementById("accountNumber").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("amountPaid").addEventListener("keydown", allowOnlyNumbersAndDecimal);
    </script>
@endsection
