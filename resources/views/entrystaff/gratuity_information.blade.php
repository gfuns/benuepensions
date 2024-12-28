@extends('entrystaff.layouts.app')
@section('content')
    <style style="text/css">
        .stepper .step {
            width: 33%;
            text-align: center;
            position: relative;
        }

        .stepper .step::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            transform: translateY(-50%);
            z-index: 1;
        }

        .stepper .step:first-child::before {
            width: 50%;
            left: 50%;
        }

        .stepper .step:last-child::before {
            width: 50%;
        }

        .stepper .step .circle {
            position: relative;
            z-index: 2;
            width: 30px;
            height: 30px;
            line-height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #6c757d;
            margin: 0 auto 10px;
        }

        .stepper .step.active .circle,
        .stepper .step.completed .circle {
            background: #007bff;
            color: white;
        }

        .stepper .step.active .text,
        .stepper .step.completed .text {
            color: #007bff;
            font-weight: bold;
        }

        .text {
            font-size: 12px;
        }
    </style>

    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Pensioner Data Capture</div>
                        </div>

                        <div class="card-body">

                            <div class="stepper d-flex justify-content-between align-items-center">
                                <div class="step completed">
                                    <div class="circle">1</div>
                                    <div class="text">Step 1</div>
                                    <div class="text">Personal Information</div>
                                </div>
                                <div class="step completed">
                                    <div class="circle">2</div>
                                    <div class="text">Step 2</div>
                                    <div class="text">Employment Information</div>
                                </div>
                                <div class="step completed">
                                    <div class="circle">3</div>
                                    <div class="text">Step 3</div>
                                    <div class="text">Pension Information</div>
                                </div>
                                <div class="step active">
                                    <div class="circle">4</div>
                                    <div class="text">Step 4</div>
                                    <div class="text">Gratuity Information</div>
                                </div>
                                <div class="step">
                                    <div class="circle">5</div>
                                    <div class="text">Step 5</div>
                                    <div class="text">Document Upload</div>
                                </div>
                                <div class="step">
                                    <div class="circle">6</div>
                                    <div class="text">Step 6</div>
                                    <div class="text">Preview Data Captured</div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <p class="ms-2"><strong>Please Note: All Fields Marked ( <span style="color:red">*</span>
                                        ) are Compulsory.</strong></p>
                                <form method="POST" action="{{ route('de.storeGratuityInfo') }}">
                                    @csrf

                                    <div class="row">

                                        <div class="col-md-10">
                                            <div class="row form-group">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="col-4 confirmPassword"><strong>Total Amount Of Gratuity
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="total_gratuity"
                                                            class="col-8 form-control" id="totalGratuity"
                                                            placeholder="Total Amount Of Gratuity"
                                                            value="{{ old('total_gratuity') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('total_gratuity')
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
                                                        <label for="col-4 confirmPassword"><strong>5 Years Death Pension
                                                                Arrears <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="pension_arrears5"
                                                            class="col-8 form-control" id="pensionArrears5"
                                                            placeholder="5 Years Death Pension Arrears"
                                                            value="{{ old('pension_arrears5') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('pension_arrears5')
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
                                                        <label for="col-4 confirmPassword"><strong>Pension Arrears If Any
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="pension_arrears"
                                                            class="col-8 form-control" id="pensionArrears"
                                                            placeholder="Pension Arrears If Any"
                                                            value="{{ old('pension_arrears') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('pension_arrears')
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
                                                        <label for="col-4 confirmPassword"><strong>Total 150% Pension
                                                                Arrears <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="pension_arrears150"
                                                            class="col-8 form-control" id="pensionArrears150"
                                                            placeholder="Total 150% Pension Arrears"
                                                            value="{{ old('pension_arrears150') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('pension_arrears150')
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
                                                        <label for="col-4 confirmPassword"><strong>Total 30% Pension
                                                                Arrears <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="pension_arrears30"
                                                            class="col-8 form-control" id="pensionArrears30"
                                                            placeholder="Total 30% Pension Arrears"
                                                            value="{{ old('pension_arrears30') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('pension_arrears30')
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
                                                        <label for="col-4 confirmPassword"><strong>Federal Share If Any
                                                                <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="federal_share"
                                                            class="col-8 form-control" id="federalShare"
                                                            placeholder="Federal Share If Any"
                                                            value="{{ old('federal_share') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('federal_share')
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
                                                        <label for="col-4 confirmPassword"><strong>Total 142% Pension
                                                                Arrears <span style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="pension_arrears142"
                                                            class="col-8 form-control" id="pensionArrears142"
                                                            placeholder="Total 142% Pension Arrears"
                                                            value="{{ old('pension_arrears142') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('pension_arrears142')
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
                                                        <label for="col-4 confirmPassword"><strong>Total Of Any Other
                                                                Increment Arrears <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="other_increment_arrears"
                                                            class="col-8 form-control" id="otherIncrenentArrears"
                                                            placeholder="Total Of Any Other Increment Arrears"
                                                            value="{{ old('other_increment_arrears') }}"
                                                            onchange="getTotalGratuity(this.value)" required />
                                                        @error('other_increment_arrears')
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
                                                        <label for="col-4 confirmPassword"><strong>Grand Total <span
                                                                    style="color: red">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" name="grand_total"
                                                            class="col-8 form-control" id="grandTotal"
                                                            placeholder="Grand Total" value="{{ old('grand_total') }}"
                                                            required readonly />
                                                        @error('grand_total')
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
        document.getElementById("capture").classList.add('active');
    </script>
@endsection

@section('customjs')
    <script type="text/javascript">
        // Usage on an input field
        document.getElementById("totalGratuity").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears5").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears150").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears30").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("federalShare").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("pensionArrears142").addEventListener("keydown", allowOnlyNumbersAndDecimal);
        document.getElementById("otherIncrenentArrears").addEventListener("keydown", allowOnlyNumbersAndDecimal);
    </script>


    <script type="text/javascript">
        function getTotalGratuity(a) {
            var tag, dpa, pa, pa150, pa30, fes, pa142, tia;

            tag = document.getElementById("totalGratuity").value;
            tag = tag.replace(/\,/g, '');
            tag = Number(tag);

            dpa = document.getElementById("pensionArrears5").value;
            dpa = dpa.replace(/\,/g, '');
            dpa = Number(dpa);

            pa = document.getElementById("pensionArrears").value;
            pa = pa.replace(/\,/g, '');
            pa = Number(pa);

            pa150 = document.getElementById("pensionArrears150").value;
            pa150 = pa150.replace(/\,/g, '');
            pa150 = Number(pa150);

            pa30 = document.getElementById("pensionArrears30").value;
            pa30 = pa30.replace(/\,/g, '');
            pa30 = Number(pa30);

            fes = document.getElementById("federalShare").value;
            fes = fes.replace(/\,/g, '');
            fes = Number(fes);

            pa142 = document.getElementById("pensionArrears142").value;
            pa142 = pa142.replace(/\,/g, '');
            pa142 = Number(pa142);

            tia = document.getElementById("otherIncrenentArrears").value;
            tia = tia.replace(/\,/g, '');
            tia = Number(tia);


            var sum = tag + dpa + pa + pa150 + pa30 + fes + pa142 + tia;
            var fact = Math.pow(10, 2);
            var gt = Math.floor(sum * fact) / fact;
            gt = gt.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            // document.getElementById('gt').readOnly = true;
            document.getElementById("grandTotal").value = gt;
        }
    </script>
@endsection
