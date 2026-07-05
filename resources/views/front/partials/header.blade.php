<header class="th-header header-layout1">
    <div class="header-top">
        <div class="container th-container">
            <div class="row justify-content-center justify-content-xl-between align-items-center">
                <div class="col-auto d-none d-md-block">
                    <div class="header-links">
                        <ul>
                            <li class="d-none d-xl-inline-block"><i class="fa-sharp fa-regular fa-location-dot"></i>
                                <span>45 New Eskaton Road, Austria</span>
                            </li>
                            <li class="d-none d-xl-inline-block"><i class="fa-regular fa-clock"></i> <span>Sun to
                                    Friday: 8.00 am - 7.00 pm</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-right">
                        <div class="currency-menu"><select class="form-select nice-select">
                                <option selected="">language</option>
                                <option>CNY</option>
                                <option>EUR</option>
                                <option>AUD</option>
                            </select></div>
                        <div class="header-links">
                            <ul>
                                <li class="d-none d-md-inline-block"><a href="{{ url('faq') }}">FAQ</a></li>
                                <li class="d-none d-md-inline-block"><a href="{{ url('contact') }}">Support</a></li>
                                <li><a href="#login-form" class="popup-content">Sign In / Register<i
                                            class="fa-regular fa-user"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sticky-wrapper">
        <div class="menu-area">
            <div class="container th-container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('front/assets/img/Uttarakhand-logo.png') }}" alt="Yatrakosh"
                                    style="width: 92px; height: auto;">
                            </a>
                        </div>
                    </div>
                    <div class="col-auto me-xl-auto">
                        <nav class="main-menu d-none d-xl-inline-block">
                            <ul>
                                <li><a class="active" href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}">About Us</a></li>
                                <li><a href="{{ route('destination') }}">Destination</a></li>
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
                                <li><a href="{{ route('tours') }}">Tours</a></li>
                                <li class="menu-item-has-children"><a href="#">Blog</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('blog') }}">Blog</a></li>
                                        <li><a href="{{ url('blog-details') }}">Blog Details</a></li>
                                    </ul>
                                </li>
                                <li><a href="{{ url('contact') }}">Contact us</a></li>
                            </ul>
                        </nav><button type="button" class="th-menu-toggle d-block d-xl-none"><i
                                class="far fa-bars"></i></button>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-button"><a href="{{ url('contact') }}" class="th-btn style3 th-icon">Book
                                Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="logo-bg" data-mask-src="{{ asset('front/assets/img/logo_bg_mask.png') }}"></div>
        </div>
    </div>
</header>