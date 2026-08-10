<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mobile Shop') — Mobile Shop Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('assets/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/buttons.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
    <!-- <link rel="stylesheet" href="./assets/css/datepicker.css"> -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}"> -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-tagsinput.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-menu.css') }}">

    <link href="{{ asset('custom.css') }}?v=1.016" rel="stylesheet">
    <link href="{{ asset('stylev2.css') }}?v=1.022" rel="stylesheet">

    <script src="{{ asset('assets/scripts/jquery.min.js') }}"></script>
    <!-- <script src="{{ asset('assets/scripts/jquery-1.12.4.js') }}"></script>  -->
    <script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
    <!-- <script src="{{ asset('assets/scripts/jquery-1.12.4.js') }}"></script> -->
    <script src="{{ asset('assets/scripts/bootstrap-tagsinput.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/jquery-ui.js') }}"></script>
    <script src="{{ asset('assets/scripts/jquery.dataTables.min.js') }}"></script>
    <!-- <script src="./assets/scripts/bootstrap-datepicker.js"></script>  -->
    <script src="{{ asset('assets/scripts/moment.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/wow.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/dropzone.min.js') }}"></script>
    <!-- <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script> -->

    <script src="{{ asset('assets/scripts/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/dataTables.fixedHeader.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/fixedHeader.dataTables.min.css') }}">
    
    <!-- bootstrap paginate button design link -->
    <!-- <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script> -->
    <script src="{{ asset('assets/scripts/dataTables.bootstrap4.min.js') }}"></script>

    <!-- <script src='https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js'></script> -->

    <script src="{{ asset('assets/scripts/jquery.inputmask.bundle.js') }}"></script>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script> -->
    <script src="{{ asset('assets/scripts/popper.min.js') }}"></script>  

    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #4946aa; }
        .sidebar .nav-link { color: #ccc; padding: .6rem 1rem; border-radius: 6px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #0f3460; color: #fff; }
        .sidebar .nav-link i { margin-right: 8px; }
        .sidebar-brand { color: #e94560; font-weight: 700; font-size: 1.2rem; padding: 1.2rem 1rem; display: block; }
        .main-content { min-height: 100vh; }
        .badge-due { background: #dc3545; }
        .stat-card { border-left: 4px solid; border-radius: 8px; }
    </style>
    @stack('styles')
</head>
<body>
    
    <script type="text/javascript" src="{{ asset('assets/scripts/main.js') }}?v=1.01"></script>
    
    {{-- Reportst links --}}
    <script src="{{asset('assets/scripts/dataTables.buttons.min.js') }}"></script>
    <script src="{{asset('assets/scripts/buttons.html5.min.js') }}"></script>
    <script src="{{asset('assets/scripts/buttons.flash.min.js') }}"></script>
    <script src="{{asset('assets/scripts/buttons.print.min.js') }}"></script>
    {{-- <script src="{{asset('assets/scripts/bootstrap-datepicker.min.js') }}"></script> --}}
    <script src="{{asset('assets/scripts/vfs_fonts.js') }}"></script>
    <script src="{{asset('assets/scripts/pdfmake.min.js') }}"></script>
    <script src="{{asset('assets/scripts/jszip.min.js') }}"></script>
    {{-- <link rel="stylesheet" href="{{asset('assets/css/buttons.dataTables.min.css') }}"> --}}
    {{-- Reportst links --}}
    <script src="{{ asset('assets/scripts/select2.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/bootstrap.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/datepicker.min.css') }}">
   
    <!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,300i,400,400i,500,600"> -->
    <link rel="stylesheet" href="{{ asset('assets/css/MuliFont.css') }}">

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
    <div class="app-header">
    
        </div>
        <div class="col-md-2 sidebar py-3 px-2">
            <a href="{{ route('dashboard') }}" class="sidebar-brand text-decoration-none">
                <i class="bi bi-phone"></i> Apple Mobiles
            </a>
            <ul class="nav flex-column gap-1 mt-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <small class="text-muted px-3 text-uppercase" style="font-size:.7rem">Inventory</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                        <i class="bi bi-box-seam"></i> Stock
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <small class="text-muted px-3 text-uppercase" style="font-size:.7rem">People</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dealers.*') ? 'active' : '' }}" href="{{ route('dealers.index') }}">
                        <i class="bi bi-building"></i> Dealers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                        <i class="bi bi-people"></i> Customers
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <small class="text-muted px-3 text-uppercase" style="font-size:.7rem">Transactions</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dealer-transactions.*') ? 'active' : '' }}" href="{{ route('dealer-transactions.index') }}">
                        <i class="bi bi-arrow-down-circle"></i> Purchases
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">
                        <i class="bi bi-cart-check"></i> Sales
                    </a>
                </li>
                <!-- <li class="nav-item mt-2">
                    <small class="text-muted px-3 text-uppercase" style="font-size:.7rem">Finance</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                        <i class="bi bi-bar-chart"></i> Reports
                    </a>
                </li> -->
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@include('model.model')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
