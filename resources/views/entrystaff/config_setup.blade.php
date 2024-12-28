@extends('entrystaff.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Pansioner Payment Configuration</div>
                        </div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('de.storePaymentConfiguration') }}">
                                    @csrf
                                    <p class="ms-2"><strong>Please Note: All Fields Marked ( <span style="color:red">*</span>
                                        ) are Compulsory.</strong></p>
                                    <div class="row">

                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Total Gratuity Owed
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="gratuity_owed"
                                                            class="col-8 form-control" id="totalGratuity"
                                                            placeholder="Total Amount Of Gratuity"
                                                            value="{{ number_format($pensioner->gratuity->total_gratuity, 2) }}" required readonly />
                                                        @error('gratuity_owed')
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
                                                        <label for="col-4 confirmPassword"><strong>Total Pension Arrears
                                                                Owed
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="arrears_owed"
                                                            class="col-8 form-control" id="pensionArrears"
                                                            placeholder="Pension Arrears If Any"
                                                            value="{{ number_format($pensioner->gratuity->pension_arrears, 2) }}" required readonly/>
                                                        @error('arrears_owed')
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
                                                        <label for="col-4 confirmPassword"><strong>Total Amount Collected
                                                                After Retirement <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="amount_collected"
                                                            class="col-8 form-control" id="amountCollected"
                                                            placeholder="Total Amount Collected After Retirement"
                                                            value="" required />
                                                        @error('amount_collected')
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
        document.getElementById("totalGratuity").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("amountCollected").addEventListener("keydown", allowOnlyNumbersAndDecimal);
    </script>
@endsection
