<!doctype html>
<html lang="en">
<head>
    <title>Register | Tempe.co</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    
    <style>
        body { background-color: #fff; color: #000; font-family: 'Outfit', sans-serif; }
        .login-wrap { background-color: #fff !important; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .login-wrap .icon { color: #000 !important; border: 2px solid #000; }
        .login-wrap .form-control { border-color: #000 !important; color: #000 !important; border-radius: 10px; padding: 12px 15px 12px 50px; }
        .login-wrap .form-control:focus { border-color: #000 !important; box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.1) !important; }
        .login-wrap .submit { background-color: #000 !important; color: #fff !important; font-weight: 700; transition: all 0.3s; border-radius: 10px; }
        .login-wrap .submit:hover { opacity: 0.8; transform: translateY(-2px); }
        .icon { position: absolute; left: 15px; top: 12px; z-index: 1; }
        .form-group { position: relative; margin-bottom: 20px; }
        .invalid-feedback { color: #000; font-weight: bold; }
        .img { background-size: cover; background-position: center; height: 150px; }
    </style>
</head>
<body>
<section class="ftco-section pt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-wrap p-4 p-md-5">
                    <div class="img d-flex align-items-center justify-content-center mb-4 rounded-circle mx-auto" style="background-image: url({{asset('img/logo.png')}}); width: 100px; height: 100px; border: 4px solid #000;"></div>
                    <h3 class="text-center mb-4 fw-bold">Sign Up</h3>
                    <form method="POST" action="{{ route('register') }}" class="login-form">
                        @csrf
                        <div class="form-group">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-user"></span></div>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Full Name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-envelope"></span></div>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-lock"></span></div>
                            <input id="password" type="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-lock"></span></div>
                            <input id="password-confirm" type="password" placeholder="Confirm Password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary submit w-100 py-3 rounded">SIGN UP</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p>Already have an account? <a href="{{ route('login') }}" class="text-dark fw-bold">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="{{asset('js/jquery.min.js')}}"></script>
<script src="{{asset('js/popper.js')}}"></script>
<script src="{{asset('js/bootstrap.min.js')}}"></script>
<script src="{{asset('js/main.js')}}"></script>

</body>
</html>

