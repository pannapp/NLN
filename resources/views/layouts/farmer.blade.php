<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Farmer Dashboard') - AgriChain</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/admin/css/style.css') }}" rel='stylesheet' type='text/css' />
    <link href="{{ asset('assets/admin/css/style-responsive.css') }}" rel="stylesheet"/>
    <!-- Font CSS -->
    <link href='//fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/font.css') }}" type="text/css"/>
    <link href="{{ asset('assets/admin/css/font-awesome.css') }}" rel="stylesheet">
    
    @yield('extra-css')
</head>
<body>
<section id="container">
    <!--header start-->
    <header class="header fixed-top clearfix">
        <!--logo start-->
        <div class="brand">
            <a href="{{ route('farmer.dashboard') }}" class="logo" style="font-size: 18px;">
                AgriChain Farmer
            </a>
            <div class="sidebar-toggle-box">
                <div class="fa fa-bars"></div>
            </div>
        </div>
        <!--logo end-->
        
        <div class="top-nav clearfix">
            <!--user info start-->
            <ul class="nav pull-right top-menu">
                <!-- user login dropdown start-->
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        @if(Auth::user()->Anh)
                            @php
                                $imagePath = str_starts_with(Auth::user()->Anh, 'uploads/') 
                                    ? Auth::user()->Anh 
                                    : 'uploads/' . Auth::user()->Anh;
                            @endphp
                            <img alt="" src="{{ asset($imagePath) }}" style="width: 29px; height: 29px; border-radius: 50%; object-fit: cover;">
                        @else
                            <img alt="" src="{{ asset('assets/admin/images/2.png') }}">
                        @endif
                        <span class="username">{{ Auth::user()->Ten }}</span>
                        <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu extended logout">
                        <li>
                            <a href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa fa-key"></i> Đăng xuất
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
                <!-- user login dropdown end -->
            </ul>
            <!--user info end-->
        </div>
    </header>
    <!--header end-->
    
    <!--sidebar start-->
    <aside>
        <div id="sidebar" class="nav-collapse">
            <!-- sidebar menu start-->
            <div class="leftside-navigation">
                <ul class="sidebar-menu" id="nav-accordion">
                    <li>
                        <a class="{{ Request::is('farmer/dashboard') ? 'active' : '' }}" href="{{ route('farmer.dashboard') }}">
                            <i class="fa fa-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('farmer.nhatky.index') }}" class="{{ Request::is('farmer/nhatky*') ? 'active' : '' }}">
                            <i class="fa fa-book"></i>
                            <span>Nhật ký nông sản</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('farmer.phieunhap.index') }}" class="{{ Request::is('farmer/phieunhap*') ? 'active' : '' }}">
                            <i class="fa fa-download"></i>
                            <span>Phiếu nhập nông sản</span>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- sidebar menu end-->
        </div>
    </aside>
    <!--sidebar end-->
    
    <!--main content start-->
    <section id="main-content">
        <section class="wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('error') }}
                </div>
            @endif
            
            @yield('content')
        </section>
    </section>
    <!--main content end-->
</section>

<!-- jQuery -->
<script src="{{ asset('assets/admin/js/jquery2.0.3.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('assets/admin/js/bootstrap.js') }}"></script>
<!-- Nicescroll -->
<script src="{{ asset('assets/admin/js/jquery.nicescroll.js') }}"></script>
<!-- jQuery Scroll To -->
<script src="{{ asset('assets/admin/js/jquery.scrollTo.js') }}"></script>
<!-- jQuery DCJQAccordion -->
<script src="{{ asset('assets/admin/js/jquery.dcjqaccordion.2.7.js') }}"></script>
<!-- Scripts -->
<script src="{{ asset('assets/admin/js/scripts.js') }}"></script>

@yield('extra-js')

</body>
</html>
