<!DOCTYPE html> 
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>KASPACE | Register</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- ================= CUSTOM REGISTER STYLE ================= -->
    <style>
        body.bg-custom {
            background-color: #AAC4F5 !important;
        }

        .btn-login-custom {
            background-color: #AAC4F5 !important;
            border-color: #AAC4F5 !important;
            color: #000 !important;
            font-weight: 600;
        }

        .btn-login-custom:hover {
            background-color: #92B4F0 !important;
            border-color: #92B4F0 !important;
        }
    </style>
    <!-- ======================================================= -->

</head>

<body class="bg-custom">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-7 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">

                        <div class="row">
                            <div class="col-12">
                                <div class="p-5">

                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">
                                            <i class="fas fa-user-plus mr-2"></i>
                                            KASPACE | REGISTER
                                        </h1>
                                    </div>

                                    <form class="user" method="POST" action="{{ route('register.action') }}">
    @csrf

    <!-- NO ABSEN -->
    <div class="form-group">
        <input type="number"
            class="form-control form-control-user @error('id') is-invalid @enderror"
            placeholder="No Absen"
            name="id"
            value="{{ old('id') }}">
        @error('id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <!-- NAMA -->
    <div class="form-group">
        <input type="text"
            class="form-control form-control-user @error('name') is-invalid @enderror"
            placeholder="Nama Lengkap"
            name="name"
            value="{{ old('name') }}">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <!-- EMAIL -->
    <div class="form-group">
        <input type="email"
            class="form-control form-control-user @error('email') is-invalid @enderror"
            placeholder="Masukkan Email"
            name="email"
            value="{{ old('email') }}">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <!-- PASSWORD -->
    <div class="form-group">
        <input type="password"
            class="form-control form-control-user @error('password') is-invalid @enderror"
            placeholder="Masukkan Password"
            name="password">
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <!-- KONFIRMASI PASSWORD -->
    <div class="form-group">
        <input type="password"
            class="form-control form-control-user"
            placeholder="Konfirmasi Password"
            name="password_confirmation">
    </div>

    <button type="submit" class="btn btn-login-custom btn-user btn-block">
        Register
    </button>
</form>


                                    <hr>

                                    <div class="text-center">
                                        <small>
                                            Sudah punya akun?
                                            <a href="{{ route('login') }}"> Login disini </a>
                                        </small>
                                    </div>

                                    <div class="text-center mt-2">
                                        <small>
                                            Kembali Ke Beranda ?
                                            <a href="{{ route('welcome') }}"> Klik Disini </a>
                                        </small>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    @session('success')
        <script>
            Swal.fire({
                title: "Berhasil Registrasi",
                icon: "success"
            });
        </script>
    @endsession

</body>

</html>
