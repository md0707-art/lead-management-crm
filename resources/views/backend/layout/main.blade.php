<!doctype html>
<html lang="en">
<head>
    @include('backend.layout.meta_info')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<!--wrapper-->
<div class="wrapper">
    <!--sidebar wrapper -->
    @include('backend.layout.navbar')
    <!--end sidebar wrapper -->

    <!--start header -->
    @include('backend.layout.header')
    <!--end header -->

    <!--start page wrapper -->
    <div class="page-wrapper">
        @yield('content')
    </div>
    <!--end page wrapper -->

    @include('backend.layout.footer')
</div>
<!--end wrapper-->
@include('backend.layout.footer_bottom')
</body>
</html>
