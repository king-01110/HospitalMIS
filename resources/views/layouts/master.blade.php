<!DOCTYPE html>
<html lang="en">
<head>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> @yield('title')</title>
    <link rel="shortcut icon" href="../../../assets/images/favicon.svg">
    <link rel="stylesheet" href="../../../assets/fonts/bootstrap/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../../assets/css/main.min.css">
    <link rel="stylesheet" href="../../../../assets/vendor/overlay-scroll/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="../../../../assets/vendor/daterange/daterange.css">
    <link rel="stylesheet" href="../../../../assets/vendor/nouislider/css/nouislider.css">
    <link rel="stylesheet" href="../../../../assets/vendor/overlay-scroll/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>

<body>


<div class="page-wrapper">

        <nav id="sidebar" class="sidebar-wrapper">
            <div class="app-brand p-2 d-flex align-items-center">
                <a href="{{route('home')}}">
                    <img src="../../../assets/images/logo.svg" class="logo" alt="Bootstrap Gallery">
                </a>
            </div>

            <div class="sidebarMenuScroll">
                <ul class="sidebar-menu">
                    <li class="active current-page">
                        <a href="{{route('home')}}">
                            <i class="bi bi-house-up"></i>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="treeview">
                        <a >
                            <i class="bi bi-building-check"></i>
                            <span class="menu-text">Departments</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="{{route('d_c')}}">Add Department</a>
                            </li>
                            <li>
                                <a href="{{route('d_l')}}">List Departments</a>
                            </li>

                        </ul>
                    </li>
                    <li class="treeview">
                        <a >
                            <i class="bi bi-journal-medical"></i>
                            <span class="menu-text">Appointments</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="{{route('appointments.create')}}">Add Department</a>
                            </li>
                            <li>
                                <a href="{{route('appointments.index')}}">List Departments</a>
                            </li>

                        </ul>
                    </li>

                    <li class="treeview">
                        <a >
                            <i class="bi bi-people"></i>
                            <span class="menu-text">Doctors</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="{{route('do_c')}}">Add Doctor</a>
                            </li>
                            <li>
                                <a href="{{route('do_l')}}">List Doctors</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview">
                        <a >
                            <i class="bi bi-people"></i>
                            <span class="menu-text">Prescription</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="{{route('prescriptions.create')}}">Add Prescription</a>
                            </li>

                        </ul>
                    </li>
                    <li class="treeview">
                        <a >
                            <i class="bi bi-people-fill"></i>
                            <span class="menu-text">Patients</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="{{route('pa_c')}}">Add Patient</a>
                            </li>
                            <li>
                                <a href="{{route('pa_l')}}">List Patients</a>
                            </li>

                            <li>
                                <a href="/patient-repay">Repay to Patient</a>
                            </li>

                        </ul>
                    </li>
                    <li class="treeview">
                        <a >
                            <i class="bi bi-person-add"></i>
                            <span class="menu-text">Staff</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <a href="{{route('staff.create')}}">Add Staffs</a>
                            </li>
                            <li>
                                <a href="{{route('staff.index')}}">List Staff</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview">
                        <a >
                            <i class="bi bi-box"></i>
                            <span class="menu-text">Income Reports</span>
                        </a>
                        <ul class="treeview-menu">

                            <li>
                                <a href="{{route('income.daily')}}">Daily Reports</a>
                            </li>

                            <li>
                                <a href="{{route('income.weekly')}}">Weekly Reports</a>
                            </li>
                            <li>
                                <a href="{{route('income.monthly')}}">Monthly Reports</a>
                            </li>
                            <li>
                                <a href="{{route('income.yearly')}}">Yearly Reports</a>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a >
                            <i class="bi bi-cash-coin"></i>
                            <span class="menu-text">Financial</span>
                        </a>
                        <ul class="treeview-menu">
                            <li>

                                <a href="{{route('expenses.index')}}"><i class="bi bi-plus"></i> Expenses</a>
                            </li>
                            <li>

                                <a href="{{route('salaries.create')}}"><i class="bi bi-plus"></i> Pay Doctors Salary</a>
                            </li>
                            <li>
                                <a href="{{route('salaries.index')}}"><i class="bi bi-view-list"> </i> List Doctors Salary</a>
                            </li>

                            <li>
                                <a href="{{route('staff-salary.create')}} "><i class="bi bi-plus"></i> Pay Staff Salary</a>
                            </li>
                            <li>
                                <a href="{{route('staff-salary.index')}}"><i class="bi bi-view-list"> </i> List Staff Salary</a>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#!">
                            <i class="bi bi-upc-scan"></i>
                            <span class="menu-text">Login/Signup</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

    <div class="main-container">
        <div class="app-container">
            <div class="app-header">

                <div class="d-flex">
                    <button class="btn btn-primary btn-sm me-3 toggle-sidebar" id="toggle-sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <button class="btn btn-light btn-sm me-3 pin-sidebar" id="pin-sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                </div>
                <div class="app-brand-sm">
                    <a href="index.html" class="d-lg-none d-md-block">
                        <img src="../../../assets/images/logo-sm.svg" class="logo" alt="Bootstrap Gallery">
                    </a>
                </div>
                <div class="header-actions gap-3">
                    <div class="search-container d-lg-flex d-none">
                        <input type="text" class="form-control" id="searchData" placeholder="Search">
                        <i class="bi bi-search"></i>
                    </div>
                    <div class="header-actions-block rounded-5 p-2 gap-2 d-sm-flex d-none">
                        <div class="dropdown">
                            <a class="dropdown-toggle action-icon" href="#!" role="button" data-bs-toggle="dropdown"
                               aria-expanded="false">
                                <i class="bi bi-clipboard-check"></i>
                            </a>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle action-icon" href="#!" role="button" data-bs-toggle="dropdown"
                               aria-expanded="false">
                                <i class="bi bi-handbag"></i>
                                <span class="count-label info">6</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-md">
                                <div class="d-grid gap-2 p-3">
                                    <div class="p-3 border rounded-2">
                                        <h3 class="mb-1">$35,000</h3>
                                        <div class="mb-1 d-flex justify-content-between">
                                            <span>Revenue</span>
                                            <span class="text-primary">+2%</span>
                                        </div>
                                        <div class="progress small">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 25%" aria-valuenow="25"
                                                 aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <a id="userSettings" class="dropdown-toggle d-flex py-2 align-items-center text-decoration-none"
                           href="#!" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="icon-box md bg-info rounded-5">
                                {{ Auth::check() ? Auth::user()->name : 'Guest' }}
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="text-center my-3">
                                @if(Auth::check() && Auth::user()->profile_image)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" class="img-4x rounded-5 mb-2" alt="User Image">
                                @else
                                    <img src="{{ asset('assets/images/default-user.png') }}" class="img-4x rounded-5 mb-2" alt="Default User Image">
                                @endif
                                <h6>{{ Auth::check() ? Auth::user()->name : 'Guest' }}</h6>
                                <p class="text-light">{{ Auth::check() ? 'Admin' : 'Guest' }}</p>
                            </div>
                            @if(Auth::check())
                                <div class="text-center">
                                    <a class="dropdown-item" href="{{ route('profile.index') }}">User Profile</a>
                                    <a class="dropdown-item" href="{{ route('settings.index') }}">Account Settings</a>
                                    <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            <div class="app-hero-header d-flex align-items-start">
                <!-- Breadcrumb start -->
                <ol class="breadcrumb d-none d-lg-flex">
                    <li class="breadcrumb-item">
                        <i class="bi bi-house lh-1"></i>
                        <a href="{{route('home')}}" class="text-decoration-none">Home</a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">@yield('tit')</li>
                </ol>
            </div>
            <div class="app-body">
                <div class="row gx-3">
                    <div class="col-xxl-12">
                        <div class="card mb-3">
                            <div class="card-body">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-footer">
                <span>© H Management System 2024</span>
            </div>
        </div>
    </div>
</div>

<script src="../../../assets/js/jquery.min.js"></script>
<script src="../../../assets/js/bootstrap.bundle.min.js"></script>
<script src="../../../assets/vendor/overlay-scroll/jquery.overlayScrollbars.min.js"></script>
<script src="../../../ssets/vendor/overlay-scroll/custom-scrollbar.js"></script>
<script src="../../../../assets/vendor/daterange/daterange.js"></script>
<script src="../../../../assets/vendor/daterange/custom-daterange.js"></script>
<script src="../../../assets/js/custom.js"></script>



<script src="../../../assets/vendor/apex/apexcharts.min.js"></script>
<script src="../../../assets/vendor/apex/custom/dash2/sparkline.js"></script>
<script src="../../../assets/vendor/apex/custom/dash2/traffic.js"></script>
<script src="../../../assets/vendor/apex/custom/dash2/active-users.js"></script>
<script src="../../../assets/vendor/apex/custom/dash2/sessions.js"></script>


<script src="../../../assets/vendor/apex/apexcharts.min.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/visitors.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/sales.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/orders.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/sparkline.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/tasks.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/qone.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/qtwo.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/profit.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/users.js"></script>
<script src="../../../assets/vendor/apex/custom/dash1/area-sparkline.js"></script>

<script src="../../../assets/vendor/nouislider/js/nouislider.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    @if(session('success'))
    toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
    toastr.error("{{ session('error') }}");
    @endif

    @if(session('info'))
    toastr.info("{{ session('info') }}");
    @endif

    @if(session('warning'))
    toastr.warning("{{ session('warning') }}");
    @endif

        toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
</script>
</body>
</html>
