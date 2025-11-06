@extends('admin.layouts.app')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Payroll Transaction Fee</div>
                        </div>

                        <div class="card-body col-md-6">
                            <form method="POST" action="{{ route('admin.updateTrxFee') }}">
                                @csrf

                                <div class="row">

                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="currentPassword"><strong>Bank</strong></label>
                                            <select id="bank" name="bank" class="form-select" data-width="100%"
                                                required>
                                                <option value="">Select Bank</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}"
                                                        @if ($feeData->bank_code == $bank->bank_code) selected @endif>
                                                        {{ $bank->bank_name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('bank')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="accName"><strong>Account Name</strong></label>
                                            <input type="text" name="account_name" class="form-control" id="accName"
                                                placeholder="Account Name" value="{{ $feeData->account_name }}" required />

                                            @error('account_name')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="accNo"><strong>Account Number</strong></label>
                                            <input type="text" name="account_number" class="form-control" id="accNo"
                                                placeholder="Account Number" value="{{ $feeData->account_number }}"
                                                required />

                                            @error('account_number')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="trxFee"><strong>Transaction Fee (Per Beneficiary)</strong></label>
                                            <input type="text" name="transaction_fee" class="form-control" id="trxFee"
                                                placeholder="Transaction Fee (Per Beneficiary)"
                                                value="{{ $feeData->service_fee }}" required />

                                            @error('transaction_fee')
                                                <span class="" role="alert">
                                                    <strong style="color: #b02a37; font-size:12px">{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="card-action">
                                    <button type="submit" class="btn btn-primary">Save Transaction Fee</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.getElementById("fee").classList.add('active');
    </script>
@endsection
