<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Cranzo Admin</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" /> -->
    <link href="{{asset('admin/css/style.min.css')}}" rel="stylesheet" />
    <link href="{{asset('admin/css/styles.css')}}" rel="stylesheet" />
    <!-- <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script> -->
    <script src="{{asset('admin/js/fontawesome.js')}}" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ url('system-auth/dashboard') }}">Cranzo Admin</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <div class="ms-auto me-0 me-md-3 my-2 my-md-0 text-white">
            Logged in as: {{ Auth::user()->name }}
        </div>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li>
                        <form action="{{ url('system-auth/logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link @if(request()->is('system-auth/dashboard')) active @endif" href="{{ url('system-auth/dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link collapsed @if(request()->is('system-auth/users*')) active @endif" href="{{ url('system-auth/users') }}" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="@if(request()->is('system-auth/users*')) true @else false @endif" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                            User Management
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse @if(request()->is('system-auth/users*')) show @endif" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link @if(request()->is('system-auth/users')) active @endif" href="{{ url('system-auth/users') }}">User List</a>
                            </nav>
                        </div>
                       
                        <a class="nav-link collapsed @if(request()->is('system-auth/category*') || request()->is('system-auth/sub-category*')) active @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProducts" aria-expanded="@if(request()->is('system-auth/category*') || request()->is('system-auth/sub-category*')) true @else false @endif" aria-controls="collapseProducts">
                            <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                            Category
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse @if(request()->is('system-auth/category*') || request()->is('system-auth/sub-category*')) show @endif" id="collapseProducts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link @if(request()->is('system-auth/category*')) active @endif" href="{{ url('/system-auth/category') }}">Category</a>
                                <a class="nav-link @if(request()->is('system-auth/sub-category*')) active @endif" href="{{ url('/system-auth/sub-category') }}">Sub Category</a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed @if(request()->is('system-auth/products*')) active @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProductMenu" aria-expanded="@if(request()->is('system-auth/products*')) true @else false @endif" aria-controls="collapseProductMenu">
                            <div class="sb-nav-link-icon"><i class="fas fa-cube"></i></div>
                            Products
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse @if(request()->is('system-auth/products*')) show @endif" id="collapseProductMenu" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link @if(request()->is('system-auth/products')) active @endif" href="{{ url('/system-auth/products') }}">Product List</a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed @if(request()->is('system-auth/orders*')) active @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseOrders" aria-expanded="@if(request()->is('system-auth/orders*')) true @else false @endif" aria-controls="collapseOrders">
                            <div class="sb-nav-link-icon"><i class="fa fa-shopping-cart"></i></div>
                            Order Management
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse @if(request()->is('system-auth/orders*')) show @endif" id="collapseOrders" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if(\App\Support\Staff::allows('orders'))<a class="nav-link" href="{{ route('order.index') }}">Order List</a><a class="nav-link" href="{{ route('returns.index') }}">Returns</a>@endif
                                @if(\App\Support\Staff::allows('reports'))<a class="nav-link" href="{{ route('reports.index') }}">Reports</a>@endif
                                @if(\App\Support\Staff::allows('stock'))<a class="nav-link" href="{{ route('stock.index') }}">Stock</a><a class="nav-link" href="{{ route('carts.abandoned') }}">Abandoned carts</a>@endif
                                @if(\App\Support\Staff::allows('support'))<a class="nav-link" href="{{ route('messages.index') }}">Messages</a><a class="nav-link" href="{{ route('reviews.index') }}">Reviews</a>@endif
                                @if(\App\Support\Staff::allows('marketing'))<a class="nav-link" href="{{ route('coupons.index') }}">Coupons</a>@endif
                            </nav>
                        </div>
                        @php
                            $websiteOpen = request()->is('system-auth/*banner*') || request()->is('system-auth/cms-pages*') || request()->is('system-auth/faqs*') || request()->is('system-auth/gst');
                            $marketingOpen = request()->is('system-auth/newsletter*');
                        @endphp
                        <a class="nav-link collapsed @if($websiteOpen) active @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseWebsite" aria-expanded="@if($websiteOpen) true @else false @endif" aria-controls="collapseWebsite">
                            <div class="sb-nav-link-icon"><i class="fas fa-image"></i></div>
                            Website Management
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse @if($websiteOpen) show @endif" id="collapseWebsite" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link @if(request()->is('system-auth/*banner*')) active @endif" href="{{ route('banners.index') }}">Banner Management</a>
                                <a class="nav-link @if(request()->is('system-auth/cms-pages*')) active @endif" href="{{ route('cms.index') }}">CMS Pages</a>
                                <a class="nav-link @if(request()->is('system-auth/faqs*')) active @endif" href="{{ route('faqs.index') }}">FAQ</a>
                                @if(in_array((int) (auth('admin')->user()->role ?? 1), [1, 2], true))
                                    <a class="nav-link @if(request()->is('system-auth/gst')) active @endif" href="{{ route('gst.index') }}">GST</a>
                                @endif
                            </nav>
                        </div>
                        <a class="nav-link collapsed @if($marketingOpen) active @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseMarketing" aria-expanded="@if($marketingOpen) true @else false @endif" aria-controls="collapseMarketing">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                            Marketing
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse @if($marketingOpen) show @endif" id="collapseMarketing" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link @if(request()->is('system-auth/newsletter-subscribers*')) active @endif" href="{{ route('newsletter.index') }}">Newsletter Subscribers</a>
                                <a class="nav-link @if(request()->is('system-auth/newsletter-campaigns*')) active @endif" href="{{ route('newsletter.campaigns') }}">Newsletter Campaigns</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        
        <div id="layoutSidenav_content">
            @yield('content')
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; cranzo {{ date('Y') }}</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{asset('admin/js/bootstrap.bundle.min.js')}}" crossorigin="anonymous"></script>
    <script src="{{ asset('admin/js/scripts.js') }}"></script>
    <script src="{{ asset('admin/js/simple-datatables.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('admin/js/datatables-simple-demo.js') }}"></script>
</body>

</html>