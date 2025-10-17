@php
    use Illuminate\Support\Facades\Auth;
    $userPermissions = Auth::user()->getAllPermissions()->pluck('name')->toArray();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('build/assets/img/favicon.png') }}">
    <title>ELP Application - Launcher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('lib/remixicon/fonts/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/jqvmap/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/apexcharts/apexcharts.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.min.css') }}">


    <style type="text/css">
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-main {
            height: 72px !important;
            background-color: #fff;
            border-bottom: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #5a5c69;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .header-brand:hover {
            color: #5a5c69;
            text-decoration: none;
        }

        .header-logo {
            width: 40px;
            height: 40px;
            margin-right: 10px;
            object-fit: contain;
        }

        .form-search {
            position: relative;
            max-width: 300px;
            width: 100%;
        }

        .form-search input {
            padding-right: 2.5rem;
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
        }

        .form-search i {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .dropdown-link {
            color: #5a5c69;
            text-decoration: none;
            padding: 0.5rem;
            border-radius: 0.35rem;
            transition: all 0.15s ease-in-out;
        }

        .avatar {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .avatar.avatar-xl {
            width: 3rem;
            height: 3rem;
        }

        .avatar.online::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 0.5rem;
            height: 0.5rem;
            background-color: #28a745;
            border: 2px solid #fff;
            border-radius: 50%;
        }

        .avatar-initial {
            background-color: #4e73df;
            color: white;
        }

        .bg-primary {
            background-color: #4e73df !important;
        }

        .text-white {
            color: #fff !important;
        }

        .text-dark {
            color: #5a5c69 !important;
        }

        .fw-semibold {
            font-weight: 600 !important;
        }

        .fs-sm {
            font-size: 0.875rem !important;
        }

        .fs-4 {
            font-size: 1.5rem !important;
        }

        .text-secondary {
            color: #858796 !important;
        }

        .dropdown-menu {
            border: 0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-radius: 0.35rem;
            position: absolute;
            top: 100%;
            right: 0;
            z-index: 1000;
            min-width: 10rem;
            padding: 0.5rem 0;
            margin: 0.125rem 0 0;
            font-size: 1rem;
            color: #212529;
            text-align: left;
            list-style: none;
            background-color: #fff;
            background-clip: padding-box;
        }

        .dropdown-menu-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e3e6f0;
        }

        .dropdown-menu-title {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 600;
            color: #5a5c69;
        }

        .dropdown-menu-body {
            padding: 1rem 1.5rem;
        }

        .dropdown-menu-body h5 {
            color: #5a5c69;
            font-weight: 600;
        }

        .dropdown-menu-body p {
            color: #858796;
            font-size: 0.875rem;
        }

        .dropdown-menu-body .nav a {
            color: #5a5c69;
            text-decoration: none;
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            transition: color 0.15s ease-in-out;
        }

        .dropdown-menu-body .nav a:hover {
            color: #4e73df;
        }

        .dropdown-menu-body .nav a i {
            margin-right: 0.5rem;
            width: 1rem;
        }

        .ms-3 {
            margin-left: 1rem !important;
        }

        .ms-xl-4 {
            margin-left: 1.5rem !important;
        }

        .mt-10-f {
            margin-top: 0.625rem !important;
        }

        .mb-1 {
            margin-bottom: 0.25rem !important;
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .d-none {
            display: none !important;
        }

        /* Additional CSS untuk dropdown */
        .dropdown {
            position: relative;
        }

        .dropdown-menu-end {
            right: 0;
            left: auto;
        }

        .dropdown-menu.show {
            display: block;
        }

        /* Avatar positioning fix */
        .avatar {
            position: relative;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .box-launcher {
            width: 100%;
            min-height: 100px;
            padding: 50px 110px;
        }

        .card-body {
            min-height: 150px !important;
            text-align: center;
            padding: 20px;
        }

        .card {
            border-radius: 5% !important;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .card-body .img-wrapper {
            width: 100px;
            height: 100px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px auto;
        }

        .card-body .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .card-body .img-wrapper i {
            font-size: 60px;
            color: #6c757d;
        }

        .img-logo {
            width: 90px;
            object-fit: contain;
            margin-right: 10px;
        }

        .module-title {
            color: #333;
            font-weight: 600;
            font-size: 16px;
            margin: 0;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 8px;
            margin-bottom: 30px;
        }


        .module-card {
            margin-bottom: 20px;
        }

        .module-card a {
            text-decoration: none;
            color: inherit;
        }

        .module-card a:hover {
            text-decoration: none;
            color: inherit;
        }

        .no-modules {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .no-modules i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .no-modules h4 {
            margin-bottom: 10px;
        }

        .no-modules p {
            margin: 0;
        }

        @media (max-width: 768px) {
            .navbar-main {
                padding: 1rem;
            }

            .box-launcher {
                padding: 30px 20px;
            }

            .form-search {
                max-width: 200px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar-main">
        <a href="{{ route('launcher') }}" class="header-brand">
            <img src="{{URL::asset('build/assets/img/logo-elp.png')}}" class="img-logo">
        </a>

        <div class="form-search">
            <input type="text" class="form-control" placeholder="Search modules..." id="searchModules">
            <i class="ri-search-line"></i>
        </div>

        <div class="dropdown dropdown-profile ms-3 ms-xl-4">
            <a href="" class="dropdown-link" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                <div class="avatar online">
                    @if (Auth::user()->profile_photo_path)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                            alt="{{ Auth::user()->name }}">
                    @else
                        <img src="{{ asset('build/assets/img/img1.jpg') }}" alt="{{ Auth::user()->name }}">
                    @endif
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end mt-10-f">
                <div class="dropdown-menu-body">
                    <div class="avatar avatar-xl online mb-3">
                        @if (Auth::user()->profile_photo_path)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                                alt="{{ Auth::user()->name }}">
                        @else
                            <img src="{{ asset('build/assets/img/img1.jpg') }}" alt="{{ Auth::user()->name }}">
                        @endif
                    </div>
                    <h6 class="mb-1">{{ Auth::user()->name ?? 'User' }}</h6>
                    <p class="fs-sm text-secondary mb-3">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                    <hr>
                    <nav class="nav">
                        <a href="{{ route('profile.edit') }}"><i class="ri-user-3-line"></i> My Profile</a>
                        <a href="#"><i class="ri-notification-3-line"></i> Notifications</a>
                        <a href="#"><i class="ri-settings-3-line"></i> Settings</a>
                        <hr>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="ri-logout-box-r-line"></i> Log Out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </nav>
                </div><!-- dropdown-menu-body -->
            </div><!-- dropdown-menu -->
        </div><!-- dropdown -->
    </div>


    <div class="box-launcher">
        <div class="alert alert-success alert-block" id="flashMessage">
            Selamat datang, {{ Auth::user()->name }}! Anda berhasil login.
        </div>


        <!-- Modules Grid -->
        <div class="row g-2" id="modulesGrid">
            {{-- @dd($modules) --}}
            {{-- @dd(in_array(strtolower('accounting'), $userPermissions),in_array(strtolower('budgeting'), $userPermissions), in_array(strtolower('settings'), $userPermissions), in_array(strtolower('human-resources'), $userPermissions)) --}}
            @forelse($modules as $module)
                <div class="col-12 col-md-3 col-lg-2 module-card"
                    data-module-name="{{ strtolower($module->name) }}"
                    data-module-code="{{ strtolower($module->slug) }}">
                    <a href="{{ route('launcher.module', $module->slug) }}" title="{{ $module->name }}">
                        <div class="card">
                            <div class="card-body">
                                <div class="img-wrapper">
                                    @if ($module->icon)
                                        <i class="{{ $module->icon }}"
                                            style="color: {{ $module->color ?? '#6c757d' }}"></i>
                                    @else
                                        <i class="ri-apps-line"></i>
                                    @endif
                                </div>
                                <h5 class="module-title">{{ $module->name }}</h5>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-modules">
                        <i class="ri-apps-line"></i>
                        <h4>Tidak ada modul tersedia</h4>
                        <p>Anda tidak memiliki akses ke modul apapun. Silakan hubungi administrator untuk mendapatkan akses.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script type="text/javascript">
        function addZeroBefore(value) {
            value = value.toString();
            if (value.length < 2) value = `0${value}`;
            return value;
        }

        function generateClock() {
            const d = new Date();
            const year = d.getFullYear();
            let month = addZeroBefore(d.getMonth() + 1);
            let date = addZeroBefore(d.getDate());

            let hour = addZeroBefore(d.getHours());
            let minute = addZeroBefore(d.getMinutes());
            let second = addZeroBefore(d.getSeconds());

            const clock = `${year}-${month}-${date} ${hour}:${minute}:${second}`;

            $('#realtime_clock').text(clock);
        }

        $(function() {
            setInterval(function() {
                generateClock();
            }, 1000);

            // Search functionality
            $('#searchModules').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();

                $('.module-card').each(function() {
                    const moduleName = $(this).data('module-name');
                    const moduleCode = $(this).data('module-code');

                    if (moduleName.includes(searchTerm) || moduleCode.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    </script>
</body>

</html>
