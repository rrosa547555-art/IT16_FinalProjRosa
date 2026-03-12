<!doctype html>
<html lang="en" class="fullscreen-bg">
<head>
    <title>Reset Password | Laptop Factory</title>
    <meta charset="utf-8">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    <style>
        html,body{height:100%;}
        body{
            font-family:'Source Sans Pro',sans-serif;
            background:linear-gradient(135deg,rgba(30,60,114,0.9),rgba(62,126,255,0.85));
            margin:0;
        }
        #wrapper{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:32px;
        }
        .auth-box{
            width:980px;
            max-width:98%;
            background:rgba(255,255,255,0.96);
            border-radius:14px;
            box-shadow:0 24px 60px rgba(8,28,80,0.18);
            overflow:hidden;
            display:flex;
        }
        .auth-left{flex:1;padding:38px 36px;}
        .auth-right{
            flex:1;
            padding:36px;
            display:flex;
            align-items:flex-start;
            justify-content:center;
            overflow-y:auto;
        }
        .login-card{width:100%;max-width:420px;}
        .btn-primary{
            background:linear-gradient(90deg,#2a5298,#3ec1ff);
            border:none;
            color:#fff;
            padding:12px;
            border-radius:10px;
            width:100%;
            font-weight:700;
        }
        .password-wrapper{
            position:relative;
        }
        .password-wrapper input{
            padding-right:40px;
        }
        .password-toggle{
            position:absolute;
            right:12px;
            top:50%;
            transform:translateY(-50%);
            cursor:pointer;
            color:#666;
        }
        .password-toggle:hover{color:#2a5298;}
    </style>
</head>

<body>

<div id="wrapper">
    <div class="auth-box">

        {{-- LEFT SIDE --}}
        <div class="auth-left">
            <div class="brand">
                <img src="{{ asset('assets/img/Ryoshka Logo.jfif') }}" alt="Logo" style="width:84px;">
                <div>
                    <h1>Laptop Factory</h1>
                    <p>Best Laptop Seller in Davao</p>
                </div>
            </div>

            <div class="lead" style="margin-top:20px;">Create a new password</div>
            <small>Ensure your new password is strong and secure.</small>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="auth-right">
            <div class="login-card">

                <h3>Reset Password</h3>
                <p class="sub">Enter your new password below</p>

                {{-- Error messages --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}
                        <ul style="margin-top:10px;">
                            <li>At least 1 uppercase letter</li>
                            <li>At least 1 number</li>
                            <li>At least 1 special character</li>
                            <li>Minimum 8 characters</li>
                        </ul>
                    </div>
                @endif

                {{-- Hide form after success --}}
                @if (!session('status'))
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div class="form-group mb-2">
                        <label>New Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" class="form-control" required>
                            <i class="fa fa-eye password-toggle" onclick="togglePassword('password', this)"></i>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label>Confirm Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                            <i class="fa fa-eye password-toggle" onclick="togglePassword('password_confirmation', this)"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa fa-refresh"></i> Reset Password
                    </button>

                    <div style="margin-top:16px;text-align:center;">
                        <a href="{{ route('login') }}">Back to Login</a>
                    </div>
                </form>
                @endif

            </div>
        </div>

    </div>
</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('status'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'success',
        title: 'Password Updated!',
        text: "{{ session('status') }}",
        confirmButtonText: 'Go to Login',
        allowOutsideClick: false,
        allowEscapeKey: false,
    }).then(() => {
        window.location.href = "{{ route('login') }}";
    });
});
</script>
@endif

<script>
function togglePassword(fieldId, icon) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>
