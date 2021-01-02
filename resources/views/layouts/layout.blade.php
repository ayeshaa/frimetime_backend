<!DOCTYPE html>
<html class="side-header-overlay-full-screen">
<head>

  <!-- Basic -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>{{env('APP_NAME')}} | @lang('page.main')</title>

  <meta name="keywords" content="HTML5 Template" />
  <meta name="description" content="Porto - Responsive HTML5 Template">
  <meta name="author" content="okler.net">

  <!-- Favicon -->
  <link rel="shortcut icon" href="{{asset('favicon.ico')}}" type="image/x-icon" />
  <link rel="apple-touch-icon" href="{{asset('favicon.ico')}}">

  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

  <!-- Web Fonts  -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,600,700,800%7CMontserrat:300,400,600,700" rel="stylesheet" type="text/css">

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome-free/css/all.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/animate/animate.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/simple-line-icons/css/simple-line-icons.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/owl.carousel/assets/owl.carousel.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/owl.carousel/assets/owl.theme.default.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/magnific-popup/magnific-popup.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/toast/jquery.toast.css')}}">

  <!-- Theme CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/theme.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/theme-elements.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/theme-blog.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/theme-shop.css')}}">

  <!-- Current Page CSS -->
  <link rel="stylesheet" href="{{asset('assets/vendor/rs-plugin/css/settings.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/rs-plugin/css/layers.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/rs-plugin/css/navigation.css')}}">

  <!-- Demo CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/demos/demo-architecture-interior.css')}}">

  <!-- Skin CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/skins/skin-architecture-interior.css')}}">

  <!-- Theme Custom CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">

  <!-- Theme Custom CSS -->
  @yield('css')

  <!-- Head Libs -->
  {{--<script src="{{asset('assets/vendor/modernizr/modernizr.min.js')}}"></script>--}}
  <script data-ad-client="ca-pub-6185412474788744" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

</head>
<body data-target="#header" data-spy="scroll" data-offset="100">

<div class="body">
  {{-- header --}}
  @include('components.header')

  <div role="main" class="main" style="background: #fff;">

   @yield('content')

  </div>

  @include('components.footer')

</div>


<!-- Vendor -->
<script src="{{asset('assets/vendor/jquery/jquery.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.appear/jquery.appear.min.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.easing/jquery.easing.min.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.cookie/jquery.cookie.min.js')}}"></script>
<script src="{{asset('assets/vendor/popper/umd/popper.min.js')}}"></script>
<script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/vendor/common/common.min.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.validation/jquery.validate.min.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.easy-pie-chart/jquery.easypiechart.min.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.gmap/jquery.gmap.min.js')}}"></script>
<script src="{{asset('assets/vendor/jquery.lazyload/jquery.lazyload.min.js')}}"></script>
<script src="{{asset('assets/vendor/isotope/jquery.isotope.min.js')}}"></script>
<script src="{{asset('assets/vendor/owl.carousel/owl.carousel.min.js')}}"></script>
<script src="{{asset('assets/vendor/magnific-popup/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset('assets/vendor/vide/jquery.vide.min.js')}}"></script>
<script src="{{asset('assets/vendor/vivus/vivus.min.js')}}"></script>
<script src="{{asset('assets/vendor/toast/jquery.toast.js')}}"></script>

<!-- Theme Base, Components and Settings -->
<script src="{{asset('assets/js/theme.js')}}"></script>

<!-- Current Page Vendor and Views -->
<script src="{{asset('assets/vendor/rs-plugin/js/jquery.themepunch.tools.min.js')}}"></script>
<script src="{{asset('assets/vendor/rs-plugin/js/jquery.themepunch.revolution.min.js')}}"></script>

<!-- Current Page Vendor and Views -->
<script src="{{asset('assets/js/views/view.contact.js')}}"></script>

<!-- Demo -->
<script src="{{asset('assets/js/demos/demo-architecture-interior.js')}}"></script>

<!-- Theme Custom -->
<script src="{{asset('assets/js/custom.js')}}"></script>

<!-- Theme Initialization Files -->
<script src="{{asset('assets/js/theme.init.js')}}"></script>

@yield('js')
<!-- Google Analytics: Change UA-XXXXX-X to be your site's ID. Go to http://www.google.com/analytics/ for more information. -->
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-12345678-1', 'auto');
  ga('send', 'pageview');
</script>



</body>
</html>
