<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIMUNIRES</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('template_umy/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Open+Sans&display=swap');
    </style>

    <!-- Custom styles for this template-->
    <link href="{{ asset('template_umy/css/template.css') }}" rel="stylesheet">
    <link href="{{ asset('template_umy/glyphicons/glyphicons.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="{{ asset('template_umy/vendor/bootstrap-datetimepicker-master/css/bootstrap-datetimepicker.min.css') }}">

    {{-- Alert --}}
    <link rel="stylesheet" href="{{ asset('assets/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/toastify-js/src/toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('template_umy/css/alert.css') }}">

    {{-- kendo --}}
    <link href="{{ asset('assets/kendo/styles/kendo.default-v2.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        {{-- Sidebar --}}
        @include('partials.admin.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('partials.admin.header')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    @yield('content')

                </div>
                <!-- End of Main Content -->

            </div>
            <!-- End of Content Wrapper -->

        </div>
        <!-- End of Page Wrapper -->

        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Bootstrap core JavaScript-->
        <script src="{{ asset('template_umy/vendor/jquery/jquery.js') }}"></script>
        <script src="{{ asset('template_umy/vendor/bootstrap/js/bootstrap.bundle.js') }}"></script>
        <!-- Core plugin JavaScript-->
        <script src="{{ asset('template_umy/vendor/jquery-easing/jquery.easing.js') }}"></script>

        <!-- Custom scripts for all pages-->
        <script src="{{ asset('template_umy/js/sb-admin-2.js') }}"></script>

        <!-- Select2 -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.7/js/select2.min.js"></script>

        <!-- popover -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        {{-- alert --}}
        <script src="{{ asset('assets/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/toastify-js/src/toastify.js') }}"></script>
        {{-- kendo --}}
        <script src="{{ asset('assets/kendo/js/kendo.all.min.js') }}"></script>
        <script src="{{ asset('assets/kendo/js/cultures/kendo.culture.id-ID.min.js') }}"></script>
        <script src="{{ asset('assets/kendo/moment.js') }}"></script>
        <script src="{{ asset('assets/kendo/moment-timezone.js') }}"></script>
        <script src="{{ asset('js') }}/ajax.js"></script>
        @stack('js')




</body>

</html>
