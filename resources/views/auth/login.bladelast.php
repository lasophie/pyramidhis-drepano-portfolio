<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">

    <title>Login - Pyramidhis Authentification</title>


    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/bundles/bootstrap-social/bootstrap-social.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/components.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap-otika/css/custom.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('bootstrap-otika/img/faviconphis.png') }}" />
    <style>
        body{
            background: url('../public/bootstrap-otika/img/sante-sau-sl.jpeg');
            background-color: red ;
            -webkit-background-size: cover;
            -moz-background-size: cover;
            -o-background-size: cover;
            background-size: cover;
            position:relative;
            font-family: 'Open Sans', sans-serif;
            width: 100%;
        }

        .row .interface-login {
            margin-top: 75px;
        }
        	#logo-e-emergency-style {
			font-size: 35px; 
			color: rgb(59, 228, 205);         
			top: -35px; 
			left: 15px; 
			font-weight: bold;
			position: absolute;
			text-align: center;

			/* text-transform: uppercase; */
			font-family: verdana;
			text-shadow: 1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
			1px 2px 8px rgba(16,16,16,0.4);
		}
    </style>
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <section class="section">

            <div id="logo-e-emergency-style">
                PYRAMIDHIS AUTH<sup style='color: red;'>+</sup>
            </div>

            <div class="container mt-5">
                <div class="row">
                    <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                        <div class="card card-primary">
                            <div class="card-header">
                            <h4>Authentifiez-vous !</h4>
                            </div>

                            <div class="card-body">
                                <!-- Status Message -->
                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="">
                                    @csrf

                                    <!-- Email Address -->
                                    <div class="form-group">
                                        <label for="email">Login</label>
                                        <input id="email" type="text" class="form-control" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                                        @error('email')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <div class="d-block">
                                            <label for="password" class="control-label">Password</label>
                                            <div class="float-right">
                                                @if (Route('password.request'))
                                                    <a href="{{ route('password.request') }}" class="text-small">Forgot Password?</a>
                                                @endif
                                            </div>
                                        </div>
                                        <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
                                        @error('password')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Remember Me -->
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="remember" class="custom-control-input" id="remember-me">
                                            <label class="custom-control-label" for="remember-me">Remember Me</label>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                                            Login
                                        </button>
                                    </div>
                                </form>

                                <div class="mt-5 text-muted text-center">&copy; PyramidHIS - 2022</div>


                            </div>
                        </div>
                        <div class="mt-5 text-muted text-center">
                            Don't have an account? <a href="{{ route('register') }}">Create One</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('bootstrap-otika/js/app.min.js') }}"></script>
    <!-- Template JS File -->
    <script src="{{ asset('bootstrap-otika/js/scripts.js') }}"></script>
    <!-- Custom JS File -->
    <script src="{{ asset('bootstrap-otika/js/custom.js') }}"></script>
</body>

</html>
