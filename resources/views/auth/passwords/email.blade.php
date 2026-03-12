<!doctype html>
<html lang="en" class="fullscreen-bg">

<head>
    <title>Forgot Password | Laptop Factory</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/font-awesome/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/linearicons/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/demo.css')}}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700" rel="stylesheet">

    <style>
        {{---- REUSE ALL YOUR LOGIN PAGE STYLES ----}}
        html,body { height:100%; }
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: linear-gradient(135deg, rgba(30,60,114,0.9), rgba(62,126,255,0.85));
            margin:0;
        }

        #wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
            position: relative;
            overflow: hidden;
        }

        .auth-box {
            width: 980px;
            max-width: 98%;
            background: rgba(255,255,255,0.96);
            border-radius: 14px;
            box-shadow: 0 24px 60px rgba(8,28,80,0.18);
            overflow: hidden;
            display: flex;
            z-index: 2;
        }

        .auth-left {
            flex: 1;
            padding: 38px 36px;
        }

        .auth-right {
            flex: 1;
            padding: 36px;
            display:flex;
            align-items:center;
            justify-content:center;
            background: rgba(255,255,255,0.98);
        }

        .login-card { width:100%; max-width:420px; }

        .btn-primary {
            background: linear-gradient(90deg, #2a5298, #3ec1ff);
            border: none;
            color: #fff;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            font-weight: 700;
        }
    </style>
</head>

<body>
<div id="wrapper">

    <div class="auth-box">

        {{-- LEFT SIDE BRANDING (same as login) --}}
        <div class="auth-left">
            <div class="brand">
                <img src="{{ asset('assets/img/Ryoshka Logo.jfif') }}" alt="Ryoshka Logo" style="width:84px;">
                <div>
                    <h1>Laptop Factory</h1>
                    <p>Best Laptop Seller in Davao</p>
                </div>
            </div>

            <div class="" style="margin-top:20px;">Forgot your password?</div>
            <br>
            <small>Don't worry — we’ll send a password reset link to your email.</small>

            <div style="margin-top:20px; color:#3b4b78;">
                Need help? Contact your administrator.
            </div>
        </div>

        {{-- RIGHT SIDE FORM --}}
        <div class="auth-right">
            <div class="login-card">

                <h3>Reset your password</h3>
                <p class="sub">Enter your email address to receive the reset link</p>

                {{-- success --}}
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                {{-- errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Email Address</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter your email"
                               required>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa fa-envelope"></i> Send Reset Link
                    </button>

                    <div style="margin-top:16px; text-align:center;">
                        <a href="{{ route('login') }}">Back to Login</a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>
