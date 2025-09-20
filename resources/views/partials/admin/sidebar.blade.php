<ul class="navbar-nav bg-gradient-primary  sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">
        <div class="sidebar-brand-icon">
            <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" src="{{ asset('template_umy/img/logo_umy_horisontal.png') }}"
                alt="">
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}" id="sidebar">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Home</span></a>
    </li>
    @if (session('user_data')['role_name'] == 'Admin')
        <li class="nav-item {{ request()->is('admin/master/*') ? 'active' : '' }}">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#master"
                aria-expanded="{{ request()->is('admin/master/*') ? 'true' : 'false' }}" aria-controls="master">
                <i class="fas fa-building"></i>
                <span>Master</span>
            </a>
            <div id="master" class="collapse {{ request()->is('admin/master/*') ? 'show' : '' }}"
                aria-labelledby="fulltime" data-parent="#accordionSidebar">
                <div class="bg-white ml-3 py-1 collapse-inner rounded">
                    <a class="collapse-item {{ request()->is('*master.user*') ? 'active' : '' }}"
                        href="{{ route('master.user') }}">User</a>
                    <a class="collapse-item {{ request()->is('*master.pembinaan*') ? 'active' : '' }}"
                        href="{{ route('master.pembinaan') }}">Staff Pembinaan</a>
                    <a class="collapse-item {{ request()->is('*master.kelas*') ? 'active' : '' }}"
                        href="{{ route('master.kelas') }}">Kelas</a>
                    <a class="collapse-item {{ request()->is('*master.dosen*') ? 'active' : '' }}"
                        href="{{ route('master.dosen') }}">Dosen</a>
                    <a class="collapse-item {{ request()->is('*master.course*') ? 'active' : '' }}"
                        href="{{ route('master.course') }}">Mata Kuliah</a>
                    <a class="collapse-item {{ request()->is('*master.course-offered*') ? 'active' : '' }}"
                        href="{{ route('master.course-offered') }}">Mata Kuliah Tersedia</a>
                    <a class="collapse-item {{ request()->is('*master.course-dosen*') ? 'active' : '' }}"
                        href="{{ route('master.course-dosen') }}">Dosen - Mata Kuliah</a>
                    <a class="collapse-item {{ request()->is('*master.pembinaan-course*') ? 'active' : '' }}"
                        href="{{ route('master.pembinaan-course') }}">Asisten - Mata Kuliah</a>
                </div>
            </div>
        </li>
        <li class="nav-item {{ request()->is('admin/resident/*') ? 'active' : '' }}">
            <a class="nav-link" href="#" data-toggle="collapse" data-target="#resident" aria-expanded="{{ request()->is('admin/resident/*') ? 'true' : 'false' }}"
                aria-controls="resident">
                <i class="fas fa-users"></i>
                <span>Resident</span>
            </a>
            <div id="resident" class="collapse {{ request()->is('admin/resident/*') ? 'show' : '' }}" aria-labelledby="fulltime" data-parent="#accordionSidebar">
                <div class="bg-white ml-3 py-1 collapse-inner rounded">
                    <a class="collapse-item  {{ request()->is('*resident.mahasiswa*') ? 'active' : '' }}"
                        href="{{ route('resident.mahasiswa') }}">Mahasiswa</a>
                    <a class="collapse-item  {{ request()->is('*resident.mahasiswa.getPageMahasiswaOffered*') ? 'active' : '' }}"
                        href="{{ route('resident.mahasiswa.getPageMahasiswaOffered') }}">Mahasiswa - Pembinaan</a>
                    <a class="collapse-item  {{ request()->is('*resident.mahasiswa.getPageMahasiswaKaderisasi*') ? 'active' : '' }}"
                        href="{{ route('resident.mahasiswa.getPageMahasiswaKaderisasi') }}">Mahasiswa - Kaderisasi</a>
                </div>
            </div>
        </li>
    @endif
    <li class="nav-item {{ request()->is('admin/program/klasikal/*') ? 'active' : '' }}">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#klasikal" aria-expanded="{{ request()->is('admin/program/klasikal/*') ? 'true' : 'false' }}"
            aria-controls="Klasikal">
            <i class="fas fa-university"></i>
            <span>Program Klasikal Taklim</span>
        </a>
        <div id="klasikal" class="collapse {{ request()->is('admin/program/klasikal/*') ? 'show' : '' }}" aria-labelledby="fulltime" data-parent="#accordionSidebar">
            <div class="bg-white ml-3 py-1 collapse-inner rounded">
                <a class="collapse-item  {{ request()->is('*program.klasikal*') ? 'active' : '' }}"
                    href="{{ route('program.klasikal') }}">Daftarkan Mata Kuliah</a>
                <a class="collapse-item  {{ request()->is('*program.klasikal.course-presence*') ? 'active' : '' }}"
                    href="{{ route('program.klasikal.course-presence') }}">Presensi Mata Kuliah</a>
                <a class="collapse-item  {{ request()->is('*program.klasikal.course-grade*') ? 'active' : '' }}"
                    href="{{ route('program.klasikal.course-grade') }}">Nilai Mata Kuliah</a>
            </div>
        </div>
    </li>
    <li class="nav-item {{ request()->is('admin/program/mentoring/*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#mentoring"
            aria-expanded="{{ request()->is('admin/program/mentoring/*') ? 'true' : 'false' }}" aria-controls="mentoring">
            <i class="fas fa-fw fa-university"></i>
            <span>Program Mentoring</span>
        </a>
        <div id="mentoring" class="collapse {{ request()->is('admin/program/mentoring/*') ? 'show' : '' }}" aria-labelledby="mentoring" data-parent="#accordionSidebar">
            <div class="bg-white ml-3 py-1 collapse-inner rounded">
                <a class="collapse-item  {{ request()->is('*program.mentoring*') ? 'active' : '' }}"
                    href="{{ route('program.mentoring') }}">Pembinaan</a>
                <!-- <a class="collapse-item" href="">Final</a> -->
            </div>
        </div>
    </li>
    <li class="nav-item {{ request()->is('admin/program/kegiatan/*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#kegiatan"
            aria-expanded="{{ request()->is('admin/program/kegiatan/*') ? 'true' : 'false' }}" aria-controls="kegiatan">
            <i class="fas fa-fw fa-university"></i>
            <span>Program Kaderisasi</span>
        </a>
        <div id="kegiatan" class="collapse {{ request()->is('admin/program/kegiatan/*') ? 'show' : '' }}" aria-labelledby="mentoring" data-parent="#accordionSidebar">
            <div class="bg-white ml-3 py-1 collapse-inner rounded">
                <a class="collapse-item  {{ request()->is('*program.kegiatan*') ? 'active' : '' }}"
                    href="{{ route('program.kegiatan') }}">Kaderisasi</a>
                <!-- <a class="collapse-item" href="">Final</a> -->
            </div>
        </div>
    </li>
    {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#fulltime" aria-expanded="true"
            aria-controls="fulltime">
            <i class="fas fa-fw fa-university"></i>
            <span>Fulltime Program</span>
        </a>
        <div id="fulltime" class="collapse" aria-labelledby="fulltime" data-parent="#accordionSidebar">
            <div class="bg-white ml-3 py-1 collapse-inner rounded">
                <a class="collapse-item" href="#">Registration</a>
                <!-- <a class="collapse-item" href="">Final</a> -->
            </div>
        </div>
    </li> --}}

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
