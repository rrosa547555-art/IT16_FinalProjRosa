<!DOCTYPE html>
<html>
<head>
    <!-- Log on to codeastro.com for more projects! -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laptop Factory</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css ')}}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css')}} ">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css')}} ">

    {{-- SweetAlert2 --}}
    <script src="{{ asset('assets/sweetalert2/sweetalert2.min.js') }}"></script>
    <link href="{{ asset('assets/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">


    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css')}} ">
    <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
          page. However, you can choose any other skin. Make sure you
          apply the skin class to the body tag so the changes take effect. -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/skin-green.min.css')}} ">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

@yield('top')

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <style>
        /* =====================================================
   UNIVERSAL PRODUCT-STYLE MODAL (ALL MODULES)
   ===================================================== */

/* Center modal (Bootstrap 3 safe) */
.modal {
    text-align: center;
}
.modal:before {
    content: '';
    display: inline-block;
    height: 100%;
    vertical-align: middle;
}
.modal-dialog {
    display: inline-block;
    vertical-align: middle;
    text-align: left;
    max-width: 480px;
    width: 100%;
}

/* Modal shell */
.modal-content.product-style-modal {
    border-radius: 14px;
    overflow: hidden;
    border: none;
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
    animation: fadeInModal 0.35s ease;
    font-family: 'Segoe UI', Arial, sans-serif;
}

/* Header */
.product-modal-header {
    color: #fff;
    text-align: center;
    padding: 28px 20px 22px;
    position: relative;
}

/* Close button */
.product-modal-header .close {
    position: absolute;
    right: 16px;
    top: 14px;
    color: #fff;
    opacity: 0.9;
}

/* Icon */
.modal-icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 10px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

/* Title */
.modal-title-text {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 4px;
}
.modal-subtitle {
    font-size: 13px;
    opacity: 0.9;
}

/* Body */
.product-modal-body {
    padding: 24px;
    background: #fff;
}

/* Inputs */
.product-modal-body .form-control {
    height: 46px;
    border-radius: 8px;
}

/* Footer */
.product-modal-footer {
    background: #f8fafc;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    padding: 16px 20px;
}

/* Buttons */
.modal-btn {
    border-radius: 8px;
    font-weight: 600;
    padding: 8px 18px;
}

/* Animation */
@keyframes fadeInModal {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: none; }
}

/* Validation */
.help-block.with-errors {
    color: #d9534f;
    font-size: 0.95rem;
}
.has-error .form-control {
    border-color: #d9534f;
}


        .main-header {
            background:rgb(63, 92, 209)!important;
            border-bottom: none !important;
        }
        .main-header .logo {
            background: rgb(63, 92, 209) !important;
            color: #fff !important;
            border-bottom: none !important;
        }
        .main-header .logo .logo-lg,
        .main-header .logo .logo-mini {
            color: #fff !important;
        }
        .main-header .navbar {
            background: rgb(63, 92, 209) !important;
            color: #fff !important;
            border: none !important;
        }
        .main-header .navbar .nav > li > a,
        .main-header .navbar .sidebar-toggle {
            color: #fff !important;
        }
        .main-header .navbar .sidebar-toggle:hover {
            background: rgba(255,255,255,0.08) !important;
            color: #fff !important;
        }
        .main-header .navbar .user-menu .dropdown-menu {
            background: rgb(63, 92, 209) !important;
            color: #fff !important;
            border: none;
        }
        .main-header .navbar .user-menu .dropdown-menu .user-header {
            background: rgb(63, 92, 209)     !important;
            color: #fff !important;
        }
        .main-header .navbar .user-menu .dropdown-menu .user-footer {
            background: #f4f4f4;
        }
        .main-header .navbar .user-menu .dropdown-menu .btn-danger {
            background: #e53935;
            border: none;
        }
    </style>
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">

    <!-- Main Header -->
    <header class="main-header">

        <!-- Logo -->
        <a href="home" class="logo">
            <!-- mini logo for sidebar mini 50x50 pixels -->
            <span class="logo-mini"><b>Ryo</span>
            <!-- logo for regular state and mobile devices -->
            <span class="logo-lg">
                <i class="fa fa-desktop" style="margin-left:8px; margin-right:8px;"></i>
                Laptop Factory
            </span> 
        </a>

        <!-- Header Navbar -->
        <nav class="navbar navbar-static-top" role="navigation">
            <!-- Sidebar toggle button-->
                <span class="sr-only">Toggle navigation</span>
            </a>
            <!-- Navbar Right Menu -->
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <!-- Messages: style can be found in dropdown.less-->
                    <!-- User Account Menu -->
                    <li class="dropdown user user-menu">
                        <!-- Menu Toggle Button -->
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <!-- The user image in the navbar-->
                            <img src="{{ asset('user-profile.png') }}" class="user-image" alt="User Image">
                            <!-- hidden-xs hides the username on small devices so only the image appears. -->
                            <span class="hidden-xs">{{ \Auth::user()->name  }}</span>
                        </a>
                        <ul class="dropdown-menu">
                            <!-- The user image in the menu -->
                            <li class="user-header">
                                <img src="{{ asset('user-profile.png') }} " class="img-circle" alt="User Image">

                                <p>
                                    {{ \Auth::user()->name  }}
                                    <small>{{ \Auth::user()->email  }}</small>
                                </p>
                            </li>
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                {{--<div class="pull-left">--}}
                                {{--<a href="#" class="btn btn-default btn-flat">Profile</a>--}}
                                {{--</div>--}}
                                <div class="pull-right">
                                    <a class="btn btn-danger btn-flat" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Sign Out') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <!-- Control Sidebar Toggle Button -->
                    <!-- <li>
                        <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                    </li> -->
                </ul>
            </div>
        </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
@include('layouts.sidebar')

    <div class="content-wrapper">
        <section class="content container-fluid">

            @yield('content')


        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <!-- To the right -->
        <div class="pull-right hidden-xs">
            Developed by Laptop Factory
        </div>
        <!-- Default to the left -->
        <?php $date = date('Y')?>
        <strong>&copy; {{$date}} - Laptop Factory Inventory Management System </strong>
    </footer>

    <!-- Control Sidebar -->

    <!-- /.control-sidebar -->
    <!-- Add the sidebar's background. This div must be placed
    immediately after the control sidebar -->
    <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<script src="{{  asset('assets/bower_components/jquery/dist/jquery.min.js') }} "></script>
<!-- Bootstrap 3.3.7 -->
<script src="{{  asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }} "></script>
<!-- AdminLTE App -->
<script src="{{  asset('assets/dist/js/adminlte.min.js') }}"></script>

@yield('bot')
</body>
</html>
