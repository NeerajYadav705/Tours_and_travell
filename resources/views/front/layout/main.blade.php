<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'Yatrakosh - Travel & Tour Booking Agency HTML Template - Home Travel')</title>
    <meta name="author" content="Yatrakosh">
    <meta name="description" content="Yatrakosh - Travel & Tour Booking Agency HTML Template ">
    <meta name="keywords" content="Yatrakosh - Travel & Tour Booking Agency HTML Template ">
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <!-- <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('front/assets/img/favicons/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('front/assets/img/favicons/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('front/assets/img/favicons/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('front/assets/img/favicons/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('front/assets/img/favicons/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('front/assets/img/favicons/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('front/assets/img/favicons/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('front/assets/img/favicons/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('front/assets/img/favicons/apple-icon-180x180.png') }}"> -->
    <link rel="icon" type="image/png" sizes="192x192"
        href="{{ asset('front/assets/img/favicons/android-icon-192x192.png') }}">
    <!-- <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('front/assets/img/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('front/assets/img/favicons/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('front/assets/img/favicons/favicon-16x16.png') }}"> -->
    <!-- <link rel="manifest" href="{{ asset('front/assets/img/favicons/manifest.json') }}"> -->
    <meta name="msapplication-TileColor" content="#ffffff">
    <!-- <meta name="msapplication-TileImage" content="{{ asset('front/assets/img/favicons/ms-icon-144x144.png') }}"> -->
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;family=Manrope:wght@200..800&amp;family=Montez&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">

    @stack('styles')
</head>

<body>
    <div class="cursor-follower"></div>
    <div class="slider-drag-cursor"><i class="fas fa-angle-left me-2"></i> DRAG <i class="fas fa-angle-right ms-2"></i>
    </div>
    <div id="preloader" class="preloader">
        <!-- <button class="th-btn preloaderCls">Cancel Preloader</button> -->
        <div class="preloader-inner">
            <!-- <img src="{{ asset('front/assets/img/Uttarakhand-logo.png') }}" alt=""> -->
        </div>
        <div id="loader" class="th-preloader">
            <div class="animation-preloader">
                <div class="txt-loading">
                    <span preloader-text="Y" class="characters">Y</span>
                    <span preloader-text="A" class="characters">A</span>
                    <span preloader-text="T" class="characters">T</span>
                    <span preloader-text="R" class="characters">R</span>
                    <span preloader-text="A" class="characters">A</span>
                    <span preloader-text="K" class="characters">K</span>
                    <span preloader-text="O" class="characters">O</span>
                    <span preloader-text="S" class="characters">S</span>
                    <span preloader-text="H" class="characters">H</span>
                </div>
            </div>
        </div>
    </div>
    <div class="sidemenu-wrapper sidemenu-info">
        <div class="sidemenu-content"><button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <div class="widget">
                <div class="th-widget-about">
                    <div class="about-logo"><a href="{{ route('home') }}"><img
                                src="{{ asset('front/assets/img/logo2.svg') }}" alt="Yatrakosh"></a>
                    </div>
                    <p class="about-text">Rapidiously myocardinate cross-platform intellectual capital model.
                        Appropriately create interactive infrastructures</p>
                    <div class="th-social"><a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a> <a
                            href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a> <a
                            href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a> <a
                            href="https://www.whatsapp.com/"><i class="fab fa-whatsapp"></i></a></div>
                </div>
            </div>
            <div class="widget">
                <h3 class="widget_title">Recent Posts</h3>
                <div class="recent-post-wrap">
                    <div class="recent-post">
                        <div class="media-img"><a href="{{ url('blog-details') }}"><img
                                    src="{{ asset('front/assets/img/blog/recent-post-1-1.jpg') }}" alt="Blog Image"></a>
                        </div>
                        <div class="media-body">
                            <div class="recent-post-meta"><a href="{{ url('blog') }}"><i class="far fa-calendar"></i>24
                                    Jun ,
                                    2025</a></div>
                            <h4 class="post-title"><a class="text-inherit" href="{{ url('blog-details') }}">Where Vision
                                    Meets
                                    Concrete Reality</a></h4>
                        </div>
                    </div>
                    <div class="recent-post">
                        <div class="media-img"><a href="{{ url('blog-details') }}"><img
                                    src="{{ asset('front/assets/img/blog/recent-post-1-2.jpg') }}" alt="Blog Image"></a>
                        </div>
                        <div class="media-body">
                            <div class="recent-post-meta"><a href="{{ url('blog') }}"><i class="far fa-calendar"></i>22
                                    Jun ,
                                    2025</a></div>
                            <h4 class="post-title"><a class="text-inherit" href="{{ url('blog-details') }}">Raising the
                                    Bar in
                                    Construction.</a></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="widget">
                <h3 class="widget_title">Get In Touch</h3>
                <div class="th-widget-contact">
                    <div class="info-box_text">
                        <div class="icon"><img src="{{ asset('front/assets/img/icon/phone.svg') }}" alt="img"></div>
                        <div class="details">
                            <p><a href="tel:+01234567890" class="info-box_link">+01 234 567 890</a></p>
                            <p><a href="tel:+09876543210" class="info-box_link">+09 876 543 210</a></p>
                        </div>
                    </div>
                    <div class="info-box_text">
                        <div class="icon"><img src="{{ asset('front/assets/img/icon/envelope.svg') }}" alt="img"></div>
                        <div class="details">
                            <p><a href="mailto:mailinfo00@Yatrakosh.com"
                                    class="info-box_link">mailinfo00@Yatrakosh.com</a></p>
                            <p><a href="mailto:support24@Yatrakosh.com"
                                    class="info-box_link">support24@Yatrakosh.com</a></p>
                        </div>
                    </div>
                    <div class="info-box_text">
                        <div class="icon"><img src="{{ asset('front/assets/img/icon/location-dot.svg') }}" alt="img">
                        </div>
                        <div class="details">
                            <p>789 Inner Lane, Holy park, California, USA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="popup-search-box"><button class="searchClose"><i class="fal fa-times"></i></button>
        <form action="#"><input type="text" placeholder="What are you looking for?"> <button type="submit"><i
                    class="fal fa-search"></i></button></form>
    </div>
    <div class="th-menu-wrapper onepage-nav">
        <div class="th-menu-area text-center"><button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo"><a href="{{ route('home') }}"><img src="{{ asset('front/assets/img/logo2.svg') }}"
                        alt="Yatrakosh"></a></div>
            <div class="th-mobile-menu">
                <ul>
                    <li class="menu-item-has-children mega-menu-wrap"><a class="active"
                            href="{{ route('home') }}">Home</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('home') }}">Home Travel</a></li>
                            <li><a href="{{ route('home') }}">Home Tour</a></li>
                            <li><a href="{{ route('home') }}">Home Agency</a></li>
                            <li><a href="{{ route('home') }}">Home Yacht</a></li>
                            <li><a href="{{ route('home') }}">Home Beach</a></li>
                            <li><a href="{{ route('home') }}">Home Resort</a></li>
                            <li><a href="{{ route('home') }}">Home Countryside Hotel</a></li>
                            <li><a href="{{ route('home') }}">Home Forest</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li class="menu-item-has-children"><a href="#">Destination</a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('destination') }}">Destination</a></li>
                            <li><a href="{{ url('destination-details') }}">Destination Details</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children"><a href="#">Service</a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('service') }}">Services</a></li>
                            <li><a href="{{ url('service-details') }}">Service Details</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children"><a href="#">Activities</a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('activities') }}">activities</a></li>
                            <li><a href="{{ url('activities-details') }}">activities Details</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children"><a href="#">Pages</a>
                        <ul class="sub-menu">
                            <li class="menu-item-has-children"><a href="#">Shop</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ url('shop') }}">Shop</a></li>
                                    <li><a href="{{ url('shop-details') }}">Shop Details</a></li>
                                    <li><a href="{{ url('cart') }}">Cart Page</a></li>
                                    <li><a href="{{ url('checkout') }}">Checkout</a></li>
                                    <li><a href="{{ url('wishlist') }}">Wishlist</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ url('gallery') }}">Gallery</a></li>
                            <li><a href="{{ url('tour') }}">Our Tour</a></li>
                            <li><a href="{{ url('tour-details') }}">Tour Details</a></li>
                            <li><a href="{{ url('resort') }}">Resort page</a></li>
                            <li><a href="{{ url('resort-details') }}">Resort Details</a></li>
                            <li><a href="{{ url('tour-details') }}">Tour Details</a></li>
                            <li><a href="{{ url('tour-guide') }}">Tour Guider</a></li>
                            <li><a href="{{ url('tour-guider-details') }}">Tour Guider Details</a></li>
                            <li><a href="{{ url('faq') }}">Faq Page</a></li>
                            <li><a href="{{ url('price') }}">Price Package</a></li>
                            <li><a href="{{ url('error') }}">Error Page</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children"><a href="#">Blog</a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('blog') }}">Blog</a></li>
                            <li><a href="{{ url('blog-details') }}">Blog Details</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ url('contact') }}">Contact us</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Header -->
    @include('front.partials.header')

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    @include('front.partials.footer')

    <div class="scroll-top"><svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg></div>
    <div id="login-form" class="popup-login-register mfp-hide">
        <ul class="nav" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation"><button class="nav-menu" id="pills-home-tab" data-bs-toggle="pill"
                    data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                    aria-selected="false">Login</button></li>
            <li class="nav-item" role="presentation"><button class="nav-menu active" id="pills-profile-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab"
                    aria-controls="pills-profile" aria-selected="true">Register</button></li>
        </ul>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <h3 class="box-title mb-30">Sign in to your account</h3>
                <div class="th-login-form">
                    <form action="#" method="POST" class="login-form">
                        @csrf
                        <div class="row">
                            <div class="form-group col-12"><label>Username or email</label> <input type="text"
                                    class="form-control" name="email" id="email" required="required"></div>
                            <div class="form-group col-12"><label>Password</label> <input type="password"
                                    class="form-control" name="password" id="password" required="required"></div>
                            <div class="form-btn mb-20 col-12"><button class="th-btn btn-fw th-radius2">Login</button>
                            </div>
                        </div>
                        <div id="forgot_url"><a href="{{ url('my-account') }}">Forgot password?</a></div>
                        <p class="form-messages mb-0 mt-3"></p>
                    </form>
                </div>
            </div>
            <div class="tab-pane fade active show" id="pills-profile" role="tabpanel"
                aria-labelledby="pills-profile-tab">
                <h3 class="th-form-title mb-30">Sign up to your account</h3>
                <form action="#" method="POST" class="login-form">
                    @csrf
                    <div class="row">
                        <div class="form-group col-12"><label>Username*</label> <input type="text" class="form-control"
                                name="username" id="username" required="required"></div>
                        <div class="form-group col-12"><label>First name*</label> <input type="text"
                                class="form-control" name="firstname" id="firstname" required="required"></div>
                        <div class="form-group col-12"><label>Last name*</label> <input type="text" class="form-control"
                                name="lastname" id="lastname" required="required"></div>
                        <div class="form-group col-12"><label for="new_email">Your email*</label> <input type="email"
                                class="form-control" name="new_email" id="new_email" required="required"></div>
                        <div class="form-group col-12"><label for="new_email_confirm">Confirm email*</label> <input
                                type="email" class="form-control" name="new_email_confirm" id="new_email_confirm"
                                required="required"></div>
                        <div class="statement"><span class="register-notes">A password will be emailed to you.</span>
                        </div>
                        <div class="form-btn mt-20 col-12"><button class="th-btn btn-fw th-radius2">Sign up</button>
                        </div>
                    </div>
                    <p class="form-messages mb-0 mt-3"></p>
                </form>
            </div>
        </div>
    </div>
    <script src="{{ asset('front/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/circle-progress.js') }}"></script>
    <script src="{{ asset('front/assets/js/matter.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/matterjs-custom.js') }}"></script>
    <script src="{{ asset('front/assets/js/nice-select.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/main.js') }}"></script>

    @stack('scripts')
</body>
<!-- Mirrored from html.themehour.net/Yatrakosh/demo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 05 Jul 2026 07:05:54 GMT -->

</html>