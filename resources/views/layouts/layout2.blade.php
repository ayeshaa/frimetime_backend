<!DOCTYPE html>
<html>
<head>

  <!-- Basic -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>{{env('APP_NAME')}}</title>

  <meta name="keywords" content="HTML5 Template" />
  <meta name="description" content="Porto - Responsive HTML5 Template">
  <meta name="author" content="okler.net">

  <!-- Favicon -->
  <link rel="shortcut icon" href="{{asset('favicon.ico')}}" type="image/x-icon" />
  <link rel="apple-touch-icon" href="{{asset('favicon.ico')}}">

  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

  <!-- Web Fonts  -->
  <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,600,700" rel="stylesheet" type="text/css">

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome-free/css/all.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/animate/animate.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/simple-line-icons/css/simple-line-icons.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/owl.carousel/assets/owl.carousel.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/owl.carousel/assets/owl.theme.default.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendor/magnific-popup/magnific-popup.min.css')}}">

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
  <link rel="stylesheet" href="{{asset('assets/css/demos/demo-sass.css')}}">

  <!-- Skin CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/skins/skin-sass.css')}}">

  <!-- Theme Custom CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">

  <!-- Head Libs -->
  <script src="{{asset('assets/vendor/modernizr/modernizr.min.js')}}"></script>

</head>
<body data-spy="scroll" data-target=".header-nav-main nav" data-offset="80">

<div class="body">
  <header id="header" class="header-transparent header-effect-shrink" data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'shrink', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': true, 'stickyChangeLogo': false, 'stickyStartAt': 30, 'stickyHeaderContainerHeight': 70}">
    <div class="header-body border-top-0 appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="200">
      <div class="header-container container-fluid px-lg-4">
        <div class="header-row px-lg-3">
          <div class="header-column">
            <div class="header-row">
              <div class="header-logo header-logo-sticky-change" style="width: 82px; height: 40px;">
                <a href="index.html">
                  <img class="header-logo-non-sticky opacity-0" alt="Porto" height="40" src="{{asset('logo-light.png')}}">
                  <img class="header-logo-sticky opacity-0" alt="Porto" height="40" src="{{asset('logo-light.png')}}">
                </a>
              </div>
            </div>
          </div>
          <div class="header-column justify-content-center">
            <div class="header-row">
              <div class="header-nav header-nav-line header-nav-bottom-line header-nav-light-text justify-content-center">
                <div class="header-nav-main header-nav-main-square header-nav-main-dropdown-no-borders header-nav-main-effect-2 header-nav-main-sub-effect-1">
                  <nav class="collapse">
                    <ul class="nav nav-pills" id="mainNav">
                      <li class="active"><a data-hash data-hash-offset="60" href="#" class="dropdown-item active">INTRO</a></li>
                      <li><a data-hash data-hash-offset="60" href="#" class="dropdown-item">FEATURES</a></li>
                      <li><a data-hash data-hash-offset="60" href="#" class="dropdown-item">OVERVIEW</a></li>
                      <li><a data-hash data-hash-offset="60" href="#" class="dropdown-item">REVIEWS</a></li>
                      <li><a data-hash data-hash-offset="60" href="#" class="dropdown-item">PRICING</a></li>
                      <li><a data-hash data-hash-offset="60" href="#" class="dropdown-item">FAQ'S</a></li>
                      <li><a data-hash data-hash-offset="60" href="#" class="dropdown-item">TRIAL</a></li>
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
          <div class="header-column">
            <div class="header-row justify-content-end">
              <ul class="header-social-icons social-icons d-none d-sm-block social-icons-clean social-icons-icon-light">
                <li class="social-icons-facebook"><a href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                <li class="social-icons-twitter"><a href="http://www.twitter.com/" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                <li class="social-icons-linkedin"><a href="http://www.linkedin.com/" target="_blank" title="Linkedin"><i class="fab fa-linkedin-in"></i></a></li>
              </ul>
              <button class="btn header-btn-collapse-nav" data-toggle="collapse" data-target=".header-nav-main nav">
                <i class="fas fa-bars"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  @yield('content')

  <footer id="footer" class="bg-light border-0">
    <div class="container my-4">
      <div class="row py-5">
        <div class="col-md-6 col-lg-3 mb-5 mb-lg-0">
          <a href="#" class="text-decoration-none">
            <img class="mt-4" alt="Porto Website Template" src="{{asset('assets/img/logo-footer-dark.png')}}" height="42">
          </a>
        </div>
        <div class="col-6 col-lg-2 mb-5 mb-lg-0">
          <ul class="list list-icons list-icons-sm">
            <li><i class="fas fa-angle-right text-color-default"></i><a href="page-services.html" class="link-hover-style-1 text-color-default ml-1"> Our Services</a></li>
            <li><i class="fas fa-angle-right text-color-default"></i><a href="about-us.html" class="link-hover-style-1 text-color-default ml-1"> About Us</a></li>
            <li><i class="fas fa-angle-right text-color-default"></i><a href="contact-us.html" class="link-hover-style-1 text-color-default ml-1"> Contact Us</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2 mb-5 mb-lg-0">
          <ul class="list list-icons list-icons-sm">
            <li><i class="fas fa-angle-right text-color-default"></i><a href="page-faq.html" class="link-hover-style-1 text-color-default ml-1"> FAQ's</a></li>
            <li><i class="fas fa-angle-right text-color-default"></i><a href="sitemap.html" class="link-hover-style-1 text-color-default ml-1"> Sitemap</a></li>
          </ul>
        </div>
        <div class="col-md-6 col-lg-5">
          <div id="tweet" class="twitter" data-plugin-tweets data-plugin-options="{'username': 'oklerthemes', 'count': 1, 'iconColor': 'text-color-primary'}">
            <p>Please wait...</p>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-copyright bg-light">
      <div class="container py-2">
        <hr class="my-2">
        <div class="row justify-content-between pt-4 pb-5">
          <div class="col-auto">
            <p>© Copyright 2019. All Rights Reserved.</p>
          </div>
          <div class="col-auto">
            <nav id="sub-menu">
              <ul>
                <li><a href="page-faq.html" class="text-color-default ml-1 text-decoration-none"> Terms and Conditions</a></li>
                <li><a href="sitemap.html" class="text-color-default ml-1 text-decoration-none"> Privacy Policy</a></li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </footer>
</div>

<!-- Vendor -->
<script src="{{asset('assets/vendor/jquery/jquery.min.js')}}"></script>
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

<!-- Theme Base, Components and Settings -->
<script src="{{asset('assets/js/theme.js')}}"></script>

<!-- Current Page Vendor and Views -->
<script src="{{asset('assets/vendor/rs-plugin/js/jquery.themepunch.tools.min.js')}}"></script>
<script src="{{asset('assets/vendor/rs-plugin/js/jquery.themepunch.revolution.min.js')}}"></script>

<!-- Demo -->
<script src="{{asset('assets/js/demos/demo-sass.js')}}"></script>

<!-- Current Page Vendor and Views -->
<script src="{{asset('assets/js/views/view.contact.js')}}"></script>

<!-- Theme Custom -->
<script src="{{asset('assets/js/custom.js')}}"></script>

<!-- Theme Initialization Files -->
<script src="{{asset('assets/js/theme.init.js')}}"></script>


<!-- Google Analytics: Change UA-XXXXX-X to be your site's ID. Go to http://www.google.com/analytics/ for more information.
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-12345678-1', 'auto');
  ga('send', 'pageview');
</script>
 -->


</body>
</html>
