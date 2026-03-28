
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Chaloonline | Restaurant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="">
	<meta name="keywords" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('adminAssests/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/plugins/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('adminAssests/css/style.css') }}" id="app-style">
</head>

<body class="bg-white glow-bg">

    <!-- Begin Wrapper -->
    <div class="main-wrapper">
        <div class="container-fuild">
            <!-- Start Content -->
            <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                <!-- start row -->
                <div class="row g-2">

                    <div class="col-lg-6 col-md-12 col-sm-12 p-3">
                        
                        <!-- start row -->
                        <div class="row justify-content-center align-items-center overflow-auto flex-wrap auth-vh vh-100">
                            
                            <div class="col-xl-8 col-lg-10 col-md-8 col-sm-10 mx-auto">
                     
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="mb-5">
                                            <a href="#"><img style="max-height: 30px;" src="{{ asset('adminAssests/img/logo.png') }}" class="img-fluid" alt="Logo"></a>
                                        </div>
                                        @if ($errors->has('credential_error'))
                                            <span class="text-danger">{{ $errors->first('credential_error') }}</span>
                                        @endif
                                        <div>
                                            <div class="mb-4">
                                                <h3 class="mb-2">Hi, Welcome Back !!!</h3>
                                                <p class="mb-0">Please enter your credentials to sign in!</p>
                                            </div>
                                        <form action="{{route('superadmin.authenticate')}}" method="post">
                                        @csrf
                                            <div class="mb-3">
                                                <label class="form-label">Email<span class="text-danger"> *</span></label>
                                               <input type="email" name="email" class="form-control">
                                            </div>
                                            @if ($errors->has('email'))
                                                <span class="text-danger">{{ $errors->first('email') }}</span>
                                            @endif

                                            <div class="mb-3">
                                                <label class="form-label">Password<span class="text-danger"> *</span></label>
                                                <div class="input-group input-group-flat pass-group">
                                                   <input type="password" name="password" class="form-control pass-input">
                                                    <span class="input-group-text toggle-password ">
                                                        <i class="icon-eye-off"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            @if ($errors->has('password'))
                                                <span class="text-danger">{{ $errors->first('password') }}</span>
                                            @endif

                                            <div class="d-flex align-items-center justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="form-check form-check-md mb-0">
                                                        <input class="form-check-input" id="remember_me" type="checkbox">
                                                        <label for="remember_me" class="form-check-label text-dark mt-0">Remember Me</label>
                                                    </div>
                                                </div>
                                        
                                            </div>

                                            <div class="mb-4">
                                                <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                            </div>

                                        </form>
                                            
                                        </div>   
                                                                         
                                    </div>

                            </div> <!-- end col -->

                        </div>
                        <!-- end row -->

                    </div> <!-- end col -->

                    <div class="col-lg-6">
                        <div class="position-relative d-lg-flex align-items-center justify-content-center d-none flex-wrap vh-100 p-4 ps-0">
                            <div class="w-100 rounded-3 position-relative h-100 bg-primary z-1 overflow-hidden">
                               
                                <div class="px-4 rounded-3 h-100 d-flex flex-column align-items-center auth-wrap">
                                    <div class="text-center auth-img mb-4">
                                        <img src="{{ asset('adminAssests/img/Restaurant.png') }}" class="img-fluid position-relative z-1" alt="user">
                                    </div>
                                    <div class="text-center z-2">
                                        <h1 class="text-white mb-2">Grow Your Restaurant With Chaloonline</h1>
                                        <p class="text-white mb-0">Manage orders, update your menu, track earnings, and deliver a better experience to your customers — all from one powerful dashboard.</p>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div> <!-- end col -->

                </div>
                <!-- end row -->

                <div class="alert alert-danger border-0 border-danger border-bottom alert-dismissible pe-5 d-none" role="alert">
                    <p class="fw-medium mb-0 d-inline-flex align-items-center">
                    <span class="btn btn-icon btn-xs rounded-circle bg-danger d-flex align-items-center justify-content-center pe-none me-2 "><i class="icon-x fs-16 text-white"></i></span>Please enter your user name</p>
                    <button type="button" class="btn-close btn-custom-close top-50 translate-middle-y link-danger" data-bs-dismiss="alert" aria-label="Close"><i class="icon-x"></i></button>
                </div>    

            </div>
            <!-- End Content -->

        </div>

    </div>

    <script src="{{ asset('adminAssests/js/jquery-3.7.1.min.js') }}" ></script>
    <script src="{{ asset('adminAssests/js/bootstrap.bundle.min.js') }}" ></script>    
    <script src="{{ asset('adminAssests/js/script.js') }}"></script>
</body>

</html>

