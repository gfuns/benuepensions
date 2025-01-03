<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset='UTF-8'>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Benue State ePensions Portal</title>


    <link href="{{ asset('themes/purposeTheme/temp/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons -->
    <link href="{{ asset('themes/purposeTheme/temp/css/materialdesignicons.min.css') }}" rel="stylesheet"
        type="text/css" />

    <link rel="stylesheet" href="{{ asset('themes/purposeTheme/temp/css/line.css') }}">
    <link href="{{ asset('themes/purposeTheme/temp/css/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('themes/purposeTheme/temp/css/colors/default.css') }}" rel="stylesheet">

    <style>
        /* Overall page styling */
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(to bottom right, #4a90e2, #50c7c7);
            color: #333;
        }

        /* Ribbon effect */
        .ribbon-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .ribbon {
            position: absolute;
            top: -50px;
            width: 6px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 3px;
            opacity: 0;
            animation: fall linear infinite;
        }

        /* Keyframes for the falling animation */
        @keyframes fall {
            0% {
                opacity: 1;
                transform: translateY(-50px) rotate(15deg);
            }

            100% {
                opacity: 0;
                transform: translateY(100vh) rotate(45deg);
            }
        }

        /* Styling for multiple ribbons with different colors, delays, and speeds */
        .ribbon:nth-child(1) {
            left: 10%;
            background-color: #ffadad;
            animation-duration: 4s;
            animation-delay: 0s;
        }

        .ribbon:nth-child(2) {
            left: 20%;
            background-color: #ffd6a5;
            animation-duration: 3.5s;
            animation-delay: 0.5s;
        }

        .ribbon:nth-child(3) {
            left: 30%;
            background-color: #fdffb6;
            animation-duration: 4.5s;
            animation-delay: 1s;
        }

        .ribbon:nth-child(4) {
            left: 40%;
            background-color: #caffbf;
            animation-duration: 3s;
            animation-delay: 1.5s;
        }

        .ribbon:nth-child(5) {
            left: 50%;
            background-color: #9bf6ff;
            animation-duration: 5s;
            animation-delay: 2s;
        }

        .ribbon:nth-child(6) {
            left: 60%;
            background-color: #a0c4ff;
            animation-duration: 4.2s;
            animation-delay: 2.5s;
        }

        .ribbon:nth-child(7) {
            left: 70%;
            background-color: #bdb2ff;
            animation-duration: 3.8s;
            animation-delay: 3s;
        }

        .ribbon:nth-child(8) {
            left: 80%;
            background-color: #ffc6ff;
            animation-duration: 4.7s;
            animation-delay: 3.5s;
        }

        .ribbon:nth-child(9) {
            left: 90%;
            background-color: #ffadad;
            animation-duration: 3.3s;
            animation-delay: 4s;
        }

        .ribbon:nth-child(10) {
            left: 15%;
            background-color: #caffbf;
            animation-duration: 4.5s;
            animation-delay: 4.5s;
        }
    </style>
</head>

<body class="bg-soft-primary">
    <div class="ribbon-container">
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
        <div class="ribbon"></div>
    </div>
    <section class="mt-5">
        <div class="container">
            <div class="pb-3 row justify-content-center">

                <div class="col-12 col-md-8 col-lg-8 col-sm-10 col-xl-6">

                    <div class="">

                        <div class="bg-white shadow card login-page roundedd border-1 ">

                            <div class="text-center">
                                <a href="/">
                                    <img src="{{ asset('logo.png') }}" alt="Peace MFB Logo"
                                        class="mb-1 img-fluid auth__logo">
                                </a>
                            </div>
                            <div class="card-body">
                                <h4 class="text-center card-title" style="color: black">2FA Setup</h4>
                                <form action="{{ route('enableGA') }}" method="POST" autocomplete="off">
                                    @csrf
                                    <div class="pdb-1-5x" style="color: black">
                                        <p><strong>Step 1:</strong> Install this app from <a target="_blank"
                                                href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2">Google
                                                Play </a> store or <a target="_blank"
                                                href="https://itunes.apple.com/us/app/google-authenticator/id388497605">App
                                                Store</a>.</p>
                                        <p><strong>Step 2:</strong> Scan the below QR code by your Google Authenticator
                                            app,
                                            or
                                            you
                                            can add account manually.</p>
                                        <p><strong>Manually add Account:</strong><br>Account Name: <strong
                                                class="text-head">{{ env('APP_NAME') }}</strong> <br> Secret Key:
                                            <strong class="text-head">{{ $google2faSecret }}</strong></p>

                                        <div class="row" style="padding: 0px; margin:0px">
                                            <!-- form group -->
                                            <div class="col-md-4 col-12" style="padding: 0px; margin:0px;">
                                                <div style="width:20px">
                                                    {!! $QRImage !!}
                                                </div>
                                            </div>
                                            <div class="mb-3 col-md-8 col-12">
                                                <div class="input-item mb-2">
                                                    <label for="google2fa_code"><strong>Enter Google Authenticator
                                                            Code</strong></label>
                                                    <input id="google2fa_code" type="text" class="form-control"
                                                        name="google2fa_code" required maxlength="6"
                                                        data-msg-required="Required."
                                                        data-msg-maxlength="Maximum 6 chars."
                                                        placeholder="Enter the Google Authenticator Code">
                                                </div>
                                                <input type="hidden" name="google2fa_secret"
                                                    value="{{ $google2faSecret }}">
                                                <button type="submit" class="btn btn-primary btn-sm enable-2fa">Enable
                                                    Google
                                                    Authenticator</button>
                                            </div>
                                        </div>
                                        <div class="gaps-2x"></div>
                                        <p class="text-danger"><strong>Note:</strong> After activating this option, if
                                            you
                                            loose your
                                            phone or uninstall the Google Authenticator app, then you will loose access
                                            of
                                            your account.
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!---->
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>
    <!--end section-->




    <script src="{{ asset('themes/purposeTheme/temp/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('themes/purposeTheme/temp/js/bootstrap.bundle.min.js') }}"></script>

    <!-- SLIDER -->
    <script src="{{ asset('themes/purposeTheme/temp/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('themes/purposeTheme/temp/js/owl.init.js') }}"></script>
    <!-- Icons -->
    <script src="{{ asset('themes/purposeTheme/temp/js/feather.min.js') }}"></script>
    <script src="{{ asset('themes/purposeTheme/temp/js/bundle.js') }}"></script>

    <script src="{{ asset('themes/purposeTheme/temp/js/app.js') }}"></script>
    <script src="{{ asset('themes/purposeTheme/temp/js/widget.js') }}"></script>

    <script src="{{ asset('backend/assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    @include('sweetalert::alert')
</body>

</html>
