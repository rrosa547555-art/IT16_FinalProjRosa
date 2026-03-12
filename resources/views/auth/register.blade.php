@extends('layouts.master')

@section('top')
<style>
    /* Simple, clean card style */
    .register-card {
        max-width: 720px;
        margin: 28px auto;
        background: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(245,247,255,0.96));
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        display: flex;
        align-items: stretch;
    }

    .register-left {
        width: 42%;
        padding: 36px 26px;
        background: linear-gradient(180deg,#3b6ef6,#3ec1ff);
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .register-left .logo {
        display:block;
        width: 68%;
        margin-bottom: 18px;
    }

    .register-left h2 {
        margin: 0 0 6px 0;
        font-weight: 700;
        letter-spacing: -0.4px;
    }

    .register-left p {
        margin: 0;
        opacity: 0.92;
    }

    .register-right {
        width: 58%;
        padding: 28px 36px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 0.9em;
    }

    /* ROLE CHIPS */
    .role-select {
        display:flex;
        gap:8px;
        align-items:center;
    }

    .role-chip {
        padding: 8px 12px;
        border-radius: 999px;
        border: 1px solid rgba(18, 25, 40, 0.06);
        background: #fff;
        cursor:pointer;
        display:inline-flex;
        align-items:center;
        gap:8px;
        transition: all .12s;
    }
    .role-chip input { display:none; }
    .role-chip.selected {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(25, 55, 140, 0.06);
        border-color: rgba(62,126,255,0.18);
        background: linear-gradient(180deg,#f6f9ff,#fff);
    }

    /* PASSWORD FIELD */
    .password-wrapper {
        position: relative;
    }

    .password-wrapper .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
    }
    .password-wrapper .toggle-password:hover {
        color: #000;
    }

    /* PASSWORD CHECKLIST */
    .password-checklist {
        font-size: 0.85em;
        margin-top: 6px;
        color: #555;
    }

    .password-checklist .checklist {
        list-style: none;
        padding-left: 0;
        margin: 4px 0 0 0;
    }

    .password-checklist .checklist li {
        margin-bottom: 3px;
        color: #888;
    }

    .password-checklist .checklist li.valid {
        color: #28a745;
        font-weight: 600;
    }

    .strength-text span { font-weight: bold; }

    .strength-weak { color: #d9534f; }
    .strength-medium { color: #f0ad4e; }
    .strength-strong { color: #5cb85c; }

    .btn-brand {
        background: linear-gradient(90deg,#3b6ef6,#3ec1ff);
        border: 0;
        color: #fff;
        padding: 10px 18px;
        font-weight: 700;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(62,110,255,0.08);
    }

    @media (max-width: 800px) {
        .register-card { flex-direction: column; }
        .register-left, .register-right { width: 100% !important; }
        .register-left { padding: 20px; text-align:center; }
    }
</style>
@stop

@section('content')
<div class="register-card">
    <div class="register-left">
        <img class="logo" src="{{ asset('assets/img/Ryoshka Logo.jfif') }}" alt="Logo">
        <h2>Team Access</h2>
        <p>Create a new user and assign the correct role. Only <strong>Manager</strong> can add users.</p>
        <small style="opacity: .9; margin-top:12px;">Roles available: <strong>manager</strong>, <strong>sales_associate</strong>, <strong>inventory_staff</strong></small>
    </div>

    <div class="register-right">
        <h3 style="margin-top: 0; margin-bottom: 14px; font-weight:700;">Add User</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="row">
                {{-- NAME --}}
                <div class="col-md-12 form-group">
    <label for="name">Name</label>
    <input id="name" type="text"
           class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
           name="name"
           value="{{ old('name') }}"
           required placeholder="Name">

    {{-- employee confirmation text (auto-populated) --}}
    <small id="employee-confirm" style="display:block; margin-top:6px; color:#28a745; font-weight:600;"></small>

    @if ($errors->has('name'))
        <span class="invalid-feedback" style="display:block">
            <strong>{{ $errors->first('name') }}</strong>
        </span>
    @endif
</div>


                {{-- EMAIL --}}
                <div class="col-md-12 form-group">
                    <label for="email">Email address</label>
                    <input id="email" type="email"
                           class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                           name="email"
                           value="{{ old('email') }}"
                           required placeholder="you@gmail.com">

                    @if ($errors->has('email'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- PASSWORD --}}
                <div class="col-md-6 form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input id="password"
                               type="password"
                               minlength="12"
                               pattern="(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{12,}"
                               title="Must be at least 12 characters, include one uppercase letter, one number, and one special character"
                               class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                               name="password"
                               required placeholder="Enter password">

                        <span class="toggle-password" data-target="password">
                            <i class="fa fa-eye"></i>
                        </span>
                    </div>

                    {{-- Checklist --}}
                    <div class="password-checklist mt-2">
                        <p id="strength-text" class="strength-text">Strength: <span>—</span></p>
                        <ul class="checklist">
                            <li id="rule-length">• At least 12 characters</li>
                            <li id="rule-upper">• Contains uppercase letter</li>
                            <li id="rule-number">• Contains a number</li>
                            <li id="rule-special">• Contains a special character</li>
                        </ul>
                    </div>

                    @if ($errors->has('password'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="col-md-6 form-group">
                    <label for="password-confirm">Confirm password</label>

                    <div class="password-wrapper">
                        <input id="password-confirm"
                               type="password"
                               minlength="12"
                               class="form-control"
                               name="password_confirmation"
                               required placeholder="Re-enter password">

                        <span class="toggle-password" data-target="password-confirm">
                            <i class="fa fa-eye"></i>
                        </span>
                    </div>
                </div>

                {{-- ROLE --}}
                <div class="col-md-12 form-group">
                    <label for="role">Assign role</label>

                    <div class="role-select">
                        <label class="role-chip {{ old('role') === 'manager' ? 'selected' : '' }}">
                            <input type="radio" name="role" value="manager" {{ old('role') === 'manager' ? 'checked' : '' }}>
                            <i class="fa fa-user-shield"></i> Manager
                        </label>

                        <label class="role-chip {{ old('role') === 'sales_associate' ? 'selected' : '' }}">
                            <input type="radio" name="role" value="sales_associate" {{ old('role') === 'sales_associate' ? 'checked' : '' }}>
                            <i class="fa fa-user-tie"></i> Sales Associate
                        </label>

                        <label class="role-chip {{ old('role') === 'inventory_staff' ? 'selected' : '' }}">
                            <input type="radio" name="role" value="inventory_staff" {{ old('role') === 'inventory_staff' ? 'checked' : '' }}>
                            <i class="fa fa-boxes"></i> Inventory Staff
                        </label>
                    </div>

                    @if ($errors->has('role'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('role') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- SUBMIT --}}
                <div class="col-md-12 form-group" style="margin-top:8px;">
                    <button type="submit" class="btn btn-brand btn-block">Create user</button>
                </div>

                <div class="col-md-12" style="margin-top:6px;">
                    <a href="{{ url('/user') }}" class="btn btn-default btn-outline btn-block">Back to list</a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- JS: Role chips + Eye toggle + Strength meter --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ROLE CHIP SELECTION */
    const chips = document.querySelectorAll('.role-chip');
    chips.forEach(ch => {
        ch.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('selected'));
            ch.classList.add('selected');
            const input = ch.querySelector('input');
            if (input) input.checked = true;
        });
    });

    /* TOGGLE PASSWORD VISIBILITY */
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function() {
            const target = document.getElementById(this.dataset.target);
            if (!target) return;
            const type = target.type === "password" ? "text" : "password";
            target.type = type;
            this.innerHTML = type === "text"
                ? '<i class="fa fa-eye-slash"></i>'
                : '<i class="fa fa-eye"></i>';
        });
    });

    /* PASSWORD STRENGTH CHECKLIST */
    const pwdInput = document.getElementById('password');
    if (pwdInput) {
        pwdInput.addEventListener('input', function() {
            const pwd = this.value;

            const rules = {
                length: pwd.length >= 12,
                upper: /[A-Z]/.test(pwd),
                number: /\d/.test(pwd),
                special: /[^A-Za-z0-9]/.test(pwd)
            };

            document.getElementById('rule-length').classList.toggle('valid', rules.length);
            document.getElementById('rule-upper').classList.toggle('valid', rules.upper);
            document.getElementById('rule-number').classList.toggle('valid', rules.number);
            document.getElementById('rule-special').classList.toggle('valid', rules.special);

            const passed = Object.values(rules).filter(v => v).length;
            const strength = document.querySelector('#strength-text span');

            if (passed <= 1) {
                strength.textContent = "Weak";
                strength.className = "strength-weak";
            } else if (passed <= 3) {
                strength.textContent = "Medium";
                strength.className = "strength-medium";
            } else {
                strength.textContent = "Strong";
                strength.className = "strength-strong";
            }
        });
    }

});
</script>

@stop
