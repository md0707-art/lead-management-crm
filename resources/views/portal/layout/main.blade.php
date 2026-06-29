<!doctype html>
<html lang="en">
<!--header start-->
@include('portal.layout.meta_info')
<!--header end-->
<!--body start-->
<body>
@include('portal.layout.header')
<!--dynamic content start-->
@yield('content')
<!--dynamic content end-->
<!--footer start-->
@include('portal.layout.footer')
<!--footer end-->
</body>
<!--body end-->
</html>
