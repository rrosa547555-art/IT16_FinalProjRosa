<!doctype html>
<html lang="en" class="fullscreen-bg">

<head>
    <title>Login | Laptop Factory</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!-- VENDOR CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/font-awesome/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/linearicons/style.css')}}">
    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <!-- FOR DEMO / EXTRA STYLES -->
    <link rel="stylesheet" href="{{asset('assets/css/demo.css')}}">
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700" rel="stylesheet">
    <!-- ICONS -->
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/apple-icon.png')}}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{asset('assets/img/favicon.png')}}">

    <style>
        :root{
            --accent-1: #2a5298;
            --accent-2: #3ec1ff;
            --card-bg: rgba(255,255,255,0.96);
            --glass: rgba(255,255,255,0.65);
        }

        html,body { height:100%; }
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: linear-gradient(135deg, rgba(30,60,114,0.9), rgba(62,126,255,0.85));
            margin:0;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* wrapper centers everything */
        #wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
            position: relative;
            overflow: hidden;
        }

        /* subtle floating shapes background */
        .bg-shape {
            position:absolute;
            width: 520px;
            height: 520px;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.05), transparent 30%),
                        linear-gradient(135deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02));
            border-radius: 40%;
            top: -120px;
            left: -80px;
            transform: rotate(12deg);
            filter: blur(18px);
            animation: floaty 12s ease-in-out infinite;
            pointer-events: none;
        }
        .bg-shape.shape-2 {
            width: 420px;
            height: 420px;
            right: -120px;
            bottom: -80px;
            left: auto;
            top: auto;
            animation-duration: 16s;
            transform: rotate(-8deg);
        }
        @keyframes floaty {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(12px) rotate(6deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }

        /* main auth box */
        .auth-box {
            width: 980px;
            max-width: 98%;
            background: var(--card-bg);
            border-radius: 14px;
            box-shadow: 0 24px 60px rgba(8,28,80,0.18);
            overflow: hidden;
            display: flex;
            position: relative;
            z-index: 2;
        }

        /* left brand panel */
        .auth-left {
            flex: 1;
            padding: 38px 36px;
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            display:flex;
            flex-direction:column;
            justify-content:center;
            gap:18px;
            align-items:flex-start;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:14px;
        }
        .brand img {
            width:84px;
            height:auto;
            border-radius:12px;
            box-shadow: 0 8px 30px rgba(62,110,255,0.08);
        }
        .brand h1 {
            font-size:20px;
            margin:0;
            font-weight:700;
            color: #0d2a66;
            letter-spacing: -0.5px;
        }
        .brand p {
            margin:0;
            color: rgba(13,42,102,0.9);
            font-weight:600;
        }

        .lead {
            font-size: 20px;
            color: rgba(15,25,60,0.95);
            margin: 6px 0 4px;
        }
        .lead small {
            display:block;
            font-weight:500;
            color: #556;
            margin-top:6px;
        }

        .feature-grid {
            display:flex;
            gap:12px;
            margin-top:10px;
            flex-wrap:wrap;
        }
        .feature {
            display:flex;
            gap:10px;
            align-items:center;
            padding:10px 12px;
            background: rgba(255,255,255,0.85);
            border-radius:10px;
            box-shadow: 0 6px 18px rgba(10,24,60,0.04);
            min-width: 150px;
        }
        .feature i { color: var(--accent-1); font-size: 18px; }
        .feature span { font-weight:600; color:#17345a; font-size:14px; }

        /* right form panel */
        .auth-right {
            flex: 1;
            padding: 36px;
            display:flex;
            align-items:center;
            justify-content:center;
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(250,252,255,0.98));
        }

        .login-card {
            width:100%;
            max-width:420px;
        }
        .login-card h3 { margin:0 0 8px; font-weight:700; color:#12243f; }
        .login-card p.sub { margin:0 0 18px; color:#556; }

        .form-control {
            height:48px;
            border-radius:10px;
            border:1px solid rgba(10,25,60,0.06);
            padding:10px 14px;
            font-size:15px;
            transition: all .18s;
            background: #fff;
        }
        .form-control:focus {
            border-color: var(--accent-1);
            box-shadow: 0 6px 18px rgba(42,82,152,0.06);
            outline: none;
        }

        .input-group .input-group-append .btn {
            border-radius: 8px;
            border: 1px solid rgba(10,25,60,0.06);
            background: #fff;
        }

        .btn-login {
            background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
            border: none;
            color: #fff;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            box-shadow: 0 12px 28px rgba(62,110,255,0.12);
            transition: transform .12s ease, box-shadow .12s ease;
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(62,110,255,0.14); }

        .help-links {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-top:10px;
            gap:10px;
        }

        .text-muted a { color: #264b86; font-weight:700; text-decoration:none; }
        .text-muted a:hover { text-decoration:underline; }

        .alert {
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
        }

        /* small screens */
        @media (max-width: 860px) {
            .auth-box { flex-direction:column; width:90%; }
            .auth-left, .auth-right { padding:22px; }
            .brand h1 { font-size:18px; }
            .feature { min-width: 120px; }
        }
    </style>
</head>

<body>
    <div id="wrapper">

        <div class="bg-shape"></div>
        <div class="bg-shape shape-2"></div>

        <div class="auth-box">
            <!-- LEFT: Brand / Benefits -->
            <div class="auth-left">
                <div class="brand">
                    <img src="{{ asset('assets/img/Ryoshka Logo.jfif') }}" alt="Ryoshka Logo">
                    <div>
                        <h1>Laptop Factory</h1>
                        <p>Best Laptop Seller in Davao</p>
                    </div>
                </div>

                <div class="lead">Welcome back — great to see you.</div>
                <small>Sign in to access your dashboard, view reports and manage inventory.</small>

                <div class="feature-grid">
                    <div class="feature"><i class="fa fa-lock"></i><span>Secure login</span></div>
                    <div class="feature"><i class="fa fa-user-secret"></i><span>User</span></div>
                    <div class="feature"><i class="fa fa-line-chart"></i><span>Reports</span></div>
                    <div class="feature"><i class="fa fa-cube"></i><span>Inventory</span></div>
                    
                </div>

                <small style="margin-top:14px; color:#3b4b78; opacity:.9;">Need help? Contact your system administrator.</small>
            </div>

            <!-- RIGHT: Login form -->
            <div class="auth-right">
                <div class="login-card">
                    <h3>Sign in</h3>
                    <p class="sub">Enter your account details to continue</p>

                    {{-- success / error messages --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin:0; padding-left:18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <div class="form-group">
                            <label for="signin-email" class="sr-only">Email</label>
                            <input id="signin-email" type="email"
                                   class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                   name="email" value="{{ old('email') }}" required autofocus placeholder="Email address">
                        </div>

                        <div class="form-group">
    <label for="signin-password" class="sr-only">Password</label>

    <div class="input-group" style="display:flex; align-items:center;">
        <input id="signin-password" 
               type="password"
               class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
               name="password"
               required
               placeholder="Password"
               autocomplete="current-password"
               style="border-right: none;">

        <button type="button"
                id="toggle-password"
                class="btn btn-light"
                style="
                    border: 1px solid rgba(10,25,60,0.06);
                    border-left: none;
                    height: 48px;
                    border-radius: 0 10px 10px 0;
                ">
            <i class="fa fa-eye"></i>
        </button>
    </div>
</div>


                        <div class="help-links">
                            <div class="text-muted" style="text-align:right;">
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}">Forgot password?</a>
                                @endif
                            </div>
                        </div>

                        <div style="margin-top:16px;">
                            <button type="submit" class="btn btn-login">
                                <i class="fa fa-sign-in" style="margin-right:8px;"></i> LOGIN
                            </button>
                        </div>

                        {{-- optional small footer links --}}
                    </form>
                </div>
            </div>
        </div> <!-- auth-box -->
    </div> <!-- wrapper -->

    <!-- SCRIPTS -->
    <script src="{{asset('assets/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/vendor/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script>
    <script src="{{asset('assets/scripts/klorofil-common.js')}}"></script>

    <script>
        // password toggle
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('toggle-password');
            const input = document.getElementById('signin-password');
            toggle && toggle.addEventListener('click', function () {
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
                } else {
                    input.type = 'password';
                    if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
                }
            });
        });
    </script>
</body>
</html>
