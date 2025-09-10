<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow border-bottom-success">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-900 small">
                    <span class="text-primary">{{ session('user_data')['name'] }}</span><br>
                    <span class="text-muted" style="font-size: 0.75rem;">{{ session('user_data')['role_name'] }}</span>
                </span>
                <i class="fa fa-chevron-circle-down"></i>
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">

                <a class="dropdown-item" href="#" onclick="logout()">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>

    </ul>

</nav>
@push('js')
    <script>
        function logout() {
            confirmLogout('{{ route('logout') }}');
        }
    </script>
@endpush
