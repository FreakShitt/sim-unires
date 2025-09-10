<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin Login</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('template_umy/vendor/fontawesome-free/css/all.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="{{ asset('template_umy/css/template.css') }}" rel="stylesheet">

    {{-- Alert --}}
    <link rel="stylesheet" href="{{ asset('assets/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/toastify-js/src/toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('template_umy/css/alert.css') }}">


</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h2 class="text-success mb-5 mt-5">Hello Admin, <br> please login first</h2>
                                <hr class="my-4">
                            </div>
                            <form class="user mt-3" method="POST" action="#">
                                <div class="form-group">
                                    <div class="col">
                                        <label class="col-form-label" for="username">Username</label>
                                    </div>
                                    <div class="col">
                                        <input type="text" name="username" id="username"
                                            class="form-control form-control-user" placeholder="Enter email" required
                                            autocomplete="off">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col">
                                        <label class="col-form-label" for="code">Password</label>
                                    </div>
                                    <div class="col">
                                        <input type="password" name="password" id="password"
                                            class="form-control form-control-user" placeholder="Password" required
                                            autocomplete="off">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col">
                                        <button type="submit" class="btn btn-success btn-user btn-block shadow"
                                            id="login_btn" onclick="login()">Login</button>
                                    </div>
                                </div>
                            </form>
                            <hr class="my-4">
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('template_umy/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template_umy/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('template_umy/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('template_umy/js/sb-admin-2.min.js') }}"></script>

    {{-- alert --}}
    <script src="{{ asset('assets/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/toastify-js/src/toastify.js') }}"></script>

    <script>
        function login() {
            const username = $('#username').val();
            const password = $('#password').val();

            const formData = new FormData();
            formData.append('username', username);
            formData.append('password', password);
            formData.append('_token', '{{ csrf_token() }}');

            if (!username) {
                showError('username', 'Email tidak boleh kosong');
                return false;
            }
            if (!password) {
                showError('password', 'Password tidak boleh kosong');
                return;
            }

            $.ajax({
                url: '{{ route('login.submit') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#login_btn').html(
                            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
                        ).prop('disabled', true).addClass('btn-login:hover').css('background-color', '#007145')
                        .css('color', '#fff');
                },
                success: function(response) {
                    if (response.status === true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = response.redirect_url;
                        });
                    }
                },
                error: function(xhr) {
                    $('#login_btn').html('Login').prop('disabled', false);

                    const response = xhr.responseJSON;
                    if (xhr.status === 422) {
                        $.each(response.errors, function(key, value) {
                            showError(key, value[0]);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Terjadi kesalahan pada server'
                        });
                    }
                }
            })

        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function showError(field, message) {
            const input = $(`#${field}`);
            input.addClass('is-invalid')
                .siblings('.invalid-feedback')
                .html(message);
        }

        function removeValidationClasses(parentClass) {
            $(`.${parentClass} .form-control`).removeClass('is-invalid');
            $('.invalid-feedback').html('');
        }
    </script>

</body>

</html>
