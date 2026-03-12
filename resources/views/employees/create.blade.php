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
        <h2>HR & Payroll</h2>
        <p>Creating a new employee record.</p>
    </div>

    <div class="register-right">
        <h3 style="margin-top: 0; margin-bottom: 14px; font-weight:700;">Add Employee</h3>

        <form method="POST" action="{{ route('employees.store') }}">
            @csrf

            <div class="row">
                {{-- FIRST NAME --}}
                <div class="col-md-6 form-group">
                    <label for="first_name">First Name</label>
                    <input id="first_name" type="text"
                           class="form-control{{ $errors->has('first_name') ? ' is-invalid' : '' }}"
                           name="first_name"
                           value="{{ old('first_name') }}"
                           required placeholder="First name">

                    @if ($errors->has('first_name'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('first_name') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- LAST NAME --}}
                <div class="col-md-6 form-group">
                    <label for="last_name">Last Name</label>
                    <input id="last_name" type="text"
                           class="form-control{{ $errors->has('last_name') ? ' is-invalid' : '' }}"
                           name="last_name"
                           value="{{ old('last_name') }}"
                           required placeholder="Last name">

                    @if ($errors->has('last_name'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('last_name') }}</strong>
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
                           placeholder="you@example.com">

                    @if ($errors->has('email'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- POSITION --}}
                <div class="col-md-6 form-group">
                    <label for="position">Position</label>
                    <input id="position" type="text"
                           class="form-control{{ $errors->has('position') ? ' is-invalid' : '' }}"
                           name="position"
                           value="{{ old('position') }}"
                           placeholder="Position">

                    @if ($errors->has('position'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('position') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- PHONE --}}
                <div class="col-md-6 form-group">
                    <label for="phone">Phone</label>
                    <input id="phone" type="text"
                           class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="+63 912 345 6789">

                    @if ($errors->has('phone'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('phone') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- ADDRESS --}}
                <div class="col-md-12 form-group">
                    <label for="address">Address</label>
                    <textarea id="address"
                              class="form-control{{ $errors->has('address') ? ' is-invalid' : '' }}"
                              name="address"
                              rows="3"
                              placeholder="Street, City, Province">{{ old('address') }}</textarea>

                    @if ($errors->has('address'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('address') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- HIRED AT --}}
                <div class="col-md-6 form-group">
                    <label for="hired_at">Hired At</label>
                    <input id="hired_at" type="date"
                           class="form-control{{ $errors->has('hired_at') ? ' is-invalid' : '' }}"
                           name="hired_at"
                           value="{{ old('hired_at') }}">

                    @if ($errors->has('hired_at'))
                        <span class="invalid-feedback" style="display:block">
                            <strong>{{ $errors->first('hired_at') }}</strong>
                        </span>
                    @endif
                </div>

                {{-- SUBMIT --}}
                <div class="col-md-12 form-group" style="margin-top:8px;">
                    <button type="submit" class="btn btn-brand btn-block">Create Employee</button>
                </div>

                <div class="col-md-12" style="margin-top:6px;">
                    <a href="{{ route('employees.index') }}" class="btn btn-default btn-outline btn-block">Back to list</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
