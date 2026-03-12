<!doctype html>
<html lang="en" class="fullscreen-bg">

<head>
    <title>Verify Login | Laptop Factory</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/font-awesome/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/linearicons/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/demo.css')}}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700" rel="stylesheet">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/apple-icon.png')}}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{asset('assets/img/favicon.png')}}">

    <style>
        :root{
            --accent-1: #2a5298;
            --accent-2: #3ec1ff;
            --card-bg: rgba(255,255,255,0.96);
        }

        html,body { height:100%; }
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: linear-gradient(135deg, rgba(30,60,114,0.9), rgba(62,126,255,0.85));
            margin:0;
            -webkit-font-smoothing:antialiased;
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

        .bg-shape {
            position:absolute;
            width: 520px; height: 520px;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.05), transparent 30%);
            border-radius: 40%;
            top: -120px; left: -80px;
            filter: blur(18px);
            animation: floaty 12s ease-in-out infinite;
            pointer-events: none;
        }
        .bg-shape.shape-2 {
            width: 420px; height: 420px;
            right: -120px; bottom: -80px;
            left: auto; top: auto;
            animation-duration: 16s;
        }
        @keyframes floaty {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(12px) rotate(6deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }

        .auth-box {
            width: 520px;
            max-width: 95%;
            background: var(--card-bg);
            border-radius: 14px;
            box-shadow: 0 24px 60px rgba(8,28,80,0.18);
            overflow: hidden;
            position: relative;
            z-index: 2;
            padding: 42px 38px;
            text-align: center;
        }

        .lock-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 28px rgba(42,82,152,0.18);
        }
        .lock-icon i { color: #fff; font-size: 28px; }

        h3 { font-weight: 700; color: #12243f; margin: 0 0 8px; }
        .sub { color: #556; margin: 0 0 6px; font-size: 15px; }
        .email-hint { color: var(--accent-1); font-weight: 600; margin-bottom: 22px; display: block; }

        .code-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 22px;
        }
        .code-inputs input {
            width: 48px; height: 56px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            border: 2px solid rgba(10,25,60,0.1);
            border-radius: 10px;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
            color: #12243f;
        }
        .code-inputs input:focus {
            border-color: var(--accent-1);
            box-shadow: 0 4px 14px rgba(42,82,152,0.1);
        }

        .btn-verify {
            background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
            border: none;
            color: #fff;
            padding: 13px 18px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            font-size: 15px;
            box-shadow: 0 12px 28px rgba(62,110,255,0.12);
            transition: transform .12s ease, box-shadow .12s ease;
            cursor: pointer;
        }
        .btn-verify:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(62,110,255,0.14); }

        .resend-row {
            margin-top: 18px;
            font-size: 14px;
            color: #556;
        }
        .resend-row a { color: var(--accent-1); font-weight: 700; text-decoration: none; }
        .resend-row a:hover { text-decoration: underline; }

        .back-link {
            margin-top: 14px;
            display: inline-block;
            color: #778;
            font-size: 13px;
            text-decoration: none;
        }
        .back-link:hover { color: var(--accent-1); }

        .alert {
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
            text-align: left;
        }

        .timer { color: var(--accent-1); font-weight: 600; font-size: 14px; margin-bottom: 18px; }
    </style>
</head>

<body>
    <div id="wrapper">
        <div class="bg-shape"></div>
        <div class="bg-shape shape-2"></div>

        <div class="auth-box">
            <div class="lock-icon">
                <i class="fa fa-shield"></i>
            </div>

            <h3>Verify Your Identity</h3>
            <p class="sub">We sent a 6-digit verification code to</p>
            <span class="email-hint">{{ $maskedEmail }}</span>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning">{{ session('warning') }}</div>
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

            <form method="POST" action="{{ route('mfa.verify') }}" id="mfa-form">
                @csrf

                <input type="hidden" name="mfa_code" id="mfa_code_hidden">

                <div class="code-inputs">
                    <input type="text" maxlength="1" class="code-digit" data-index="0" inputmode="numeric" autofocus>
                    <input type="text" maxlength="1" class="code-digit" data-index="1" inputmode="numeric">
                    <input type="text" maxlength="1" class="code-digit" data-index="2" inputmode="numeric">
                    <input type="text" maxlength="1" class="code-digit" data-index="3" inputmode="numeric">
                    <input type="text" maxlength="1" class="code-digit" data-index="4" inputmode="numeric">
                    <input type="text" maxlength="1" class="code-digit" data-index="5" inputmode="numeric">
                </div>

                <div class="timer" id="timer"></div>

                <button type="submit" class="btn-verify">
                    <i class="fa fa-check-circle" style="margin-right:8px;"></i> VERIFY CODE
                </button>
            </form>

            <div class="resend-row">
                Didn't receive the code?
                <a href="{{ route('mfa.resend') }}"
                   onclick="event.preventDefault(); document.getElementById('resend-form').submit();">
                    Resend Code
                </a>
                <form id="resend-form" action="{{ route('mfa.resend') }}" method="POST" style="display:none;">@csrf</form>
            </div>

            <a href="{{ route('login') }}" class="back-link">
                <i class="fa fa-arrow-left"></i> Back to login
            </a>
        </div>
    </div>

    <script src="{{asset('assets/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var digits = document.querySelectorAll('.code-digit');
        var hidden = document.getElementById('mfa_code_hidden');
        var form   = document.getElementById('mfa-form');

        function buildCode() {
            var code = '';
            digits.forEach(function(d) { code += d.value; });
            hidden.value = code;
        }

        digits.forEach(function(input, idx) {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value && idx < digits.length - 1) {
                    digits[idx + 1].focus();
                }
                buildCode();
                if (idx === digits.length - 1) {
                    buildCode();
                }
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && idx > 0) {
                    digits[idx - 1].focus();
                }
            });

            input.addEventListener('paste', function(e) {
                e.preventDefault();
                var paste = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                for (var i = 0; i < Math.min(paste.length, digits.length); i++) {
                    digits[i].value = paste[i];
                }
                if (paste.length >= digits.length) {
                    digits[digits.length - 1].focus();
                } else {
                    digits[Math.min(paste.length, digits.length - 1)].focus();
                }
                buildCode();
            });
        });

        // 10-minute countdown
        var countdown = 10 * 60;
        var timerEl = document.getElementById('timer');
        var interval = setInterval(function() {
            countdown--;
            var m = Math.floor(countdown / 60);
            var s = countdown % 60;
            timerEl.textContent = 'Code expires in ' + m + ':' + (s < 10 ? '0' : '') + s;
            if (countdown <= 0) {
                clearInterval(interval);
                timerEl.textContent = 'Code has expired';
                timerEl.style.color = '#d9534f';
            }
        }, 1000);
    });
    </script>
</body>
</html>
