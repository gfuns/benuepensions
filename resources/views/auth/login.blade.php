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

    <section class=" auth">
        <div class="container">
            <div class="pb-3 row justify-content-center">

                <div class="col-12 col-md-6 col-lg-6 col-sm-10 col-xl-6">

                    <div class="mt-5">
                    </div>
                    <div class="bg-white shadow card login-page roundedd border-1 ">

                        <div class="text-center">
                            <a href="/">
                                <img src="{{ asset('logo.png') }}" alt="Peace MFB Logo"
                                    class="mb-1 img-fluid auth__logo">
                            </a>
                        </div>
                        <div class="card-body">
                            <h4 class="text-center card-title">Portal Login</h4>
                            <form method="POST" action="{{ route('login') }}" class="mt-4 login-form">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">

                                        @if ($errors->has('email'))
                                            <div class="alert alert-dismissible fade show alert-danger"><a
                                                    href="javascript:void(0)" class="close" data-dismiss="alert"
                                                    aria-label="close" style="color:white">&nbsp;</a> These credentials
                                                do
                                                not match our records.</div>
                                        @endif
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Your Email <span class="text-danger">*</span></label>
                                            <div class="position-relative">
                                                <i data-feather="mail" class="fea icon-sm icons"></i>
                                                <input type="email"
                                                    class="pl-5 form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                    name="email" value="{{ old('email') }}" value=""
                                                    id="email" placeholder="Your Email" required>

                                                @if ($errors->has('email'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('email') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Password <span class="text-danger">*</span></label>
                                            <div class="position-relative">
                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                <input type="password"
                                                    class="pl-5 form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                    name="password" id="password" placeholder="Enter Password"
                                                    required>

                                                @if ($errors->has('password'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('password') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="d-flex justify-content-between">
                                            <div class="form-group">

                                            </div>
                                            <p class="mb-0 forgot-pass"><a href="#"
                                                    class="text-dark font-weight-bold">Forgot password ?</a></p>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="mb-0 col-lg-12">
                                        <button class="btn btn-primary btn-block pad" type="submit">Sign in</button>
                                    </div>
                                    <!--end col-->

                                    <div class="text-center col-12">
                                        <p class="mt-4 mb-0"><small class="mr-2 text-dark">&copy; Copyright
                                                {{ date('Y') }} &nbsp; {{ env('APP_NAME') }} <br />
                                                All Rights Reserved.</small>
                                        </p>
                                    </div>
                                </div>
                                <!--end row-->
                            </form>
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

</body>

</html>
