@extends('front.layout.main')

@section('title', 'Yatrakosh - Travel & Tour Booking Agency HTML Template - Tour Details')

@section('content')

    <!-- Breadcumb Section -->
    <div class="breadcumb-wrapper" data-bg-src="{{ asset('front/assets/img/bg/breadcumb-bg.jpg') }}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">Tour Details</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('tours') }}">Tours</a></li>
                    <li>Tour Details</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Details Section -->
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-lg-7">
                    <div class="tour-page-single">
                        <!-- Tour Slider -->
                        <div class="slider-area tour-slider1">
                            <div class="swiper th-slider mb-4" id="tourSlider4"
                                data-slider-options='{"effect":"fade","loop":true,"thumbs":{"swiper":".tour-thumb-slider"},"autoplayDisableOnInteraction":"true"}'>
                                <div class="swiper-wrapper">
                                    @for($i = 1; $i <= 3; $i++)
                                    <div class="swiper-slide">
                                        <div class="tour-slider-img">
                                            <img src="{{ asset('front/assets/img/tour/tour_inner_' . $i . '.jpg') }}" alt="img">
                                        </div>
                                    </div>
                                    @endfor
                                    @for($i = 1; $i <= 3; $i++)
                                    <div class="swiper-slide">
                                        <div class="tour-slider-img">
                                            <img src="{{ asset('front/assets/img/tour/tour_inner_' . $i . '.jpg') }}" alt="img">
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                            </div>
                            <div class="swiper th-slider tour-thumb-slider"
                                data-slider-options='{"effect":"slide","loop":true,"breakpoints":{"0":{"slidesPerView":2},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"}},"autoplayDisableOnInteraction":"true"}'>
                                <div class="swiper-wrapper">
                                    @for($i = 1; $i <= 3; $i++)
                                    <div class="swiper-slide">
                                        <div class="tour-slider-img">
                                            <img src="{{ asset('front/assets/img/tour/tour_inner_' . $i . '.jpg') }}" alt="Image">
                                        </div>
                                    </div>
                                    @endfor
                                    @for($i = 1; $i <= 3; $i++)
                                    <div class="swiper-slide">
                                        <div class="tour-slider-img">
                                            <img src="{{ asset('front/assets/img/tour/tour_inner_' . $i . '.jpg') }}" alt="Image">
                                        </div>
                                    </div>
                                    @endfor
                                </div>
                            </div>
                            <button data-slider-prev="#tourSlider4" class="slider-arrow style3 slider-prev">
                                <img src="{{ asset('front/assets/img/icon/hero-arrow-left.svg') }}" alt="">
                            </button>
                            <button data-slider-next="#tourSlider4" class="slider-arrow style3 slider-next">
                                <img src="{{ asset('front/assets/img/icon/hero-arrow-right.svg') }}" alt="">
                            </button>
                        </div>

                        <div class="page-content">
                            <div class="page-meta mb-45">
                                <a class="page-tag" href="{{ route('tours') }}">Featured</a>
                                <span class="ratting"><i class="fa-sharp fa-solid fa-star"></i><span>4.8</span></span>
                            </div>
                            <h2 class="box-title">Explore the Beauty of {{ ucfirst(str_replace('-', ' ', $slug)) }} and enjoy</h2>
                            <h4 class="tour-price"><span class="currency">$189,25</span>/Person</h4>
                            <p class="box-text mb-30">voluptatem accusantium doloremque laudantium, totam rem aperiam,
                                eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt
                                explicabo. Dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non
                                numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat
                                voluptatem. Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam
                                nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla
                                pariatur</p>
                            <p class="box-text mb-50">Ut enim ad minima veniam, quis nostrum exercitationem ullam
                                corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel
                                eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur,
                                vel illum qui dolorem eum fugiat quo voluptas nulla pariatur</p>
                            <h2 class="box-title">Highlights</h2>
                            <p class="box-text mb-30">voluptatem accusantium doloremque laudantium, totam rem aperiam,
                                eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt
                                explicabo. Dolorem ipsum quia dolor sit amet, consectetur, adipisci.</p>
                            <div class="checklist mb-50">
                                <ul>
                                    <li>Visit most popular location of {{ ucfirst(str_replace('-', ' ', $slug)) }}</li>
                                    <li>Buffet Breakfast for all traveler with good quality.</li>
                                    <li>Expert guide always guide you and give informations.</li>
                                    <li>Best Hotel for all also great food.</li>
                                    <li>Helping all traveler for Money Exchange.</li>
                                    <li>Buffet Breakfast for all traveler with good quality.</li>
                                    <li>Buffet Breakfast for all traveler with good quality.</li>
                                </ul>
                            </div>
                            <h2 class="box-title">Basic Information</h2>
                            <p class="blog-text mb-35">voluptatem accusantium doloremque laudantium, totam rem aperiam,
                                eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt
                                explicabo. Dolorem ipsum quia dolor sit amet, consectetur, adipisci.</p>
                            <div class="destination-checklist mb-50">
                                <div class="checklist style2">
                                    <ul>
                                        <li>Destination</li>
                                        <li>Departure</li>
                                        <li>Language</li>
                                        <li>Reture Date</li>
                                        <li>Departure Date</li>
                                        <li>No. of Guide</li>
                                    </ul>
                                </div>
                                <div class="checklist style2">
                                    <ul>
                                        <li>{{ ucfirst(str_replace('-', ' ', $slug)) }}</li>
                                        <li>Singapore Airport, Singapore</li>
                                        <li>English</li>
                                        <li>August 12, 2024</li>
                                        <li>Netherland</li>
                                        <li>25 Tour Places</li>
                                        <li>2 Person</li>
                                    </ul>
                                </div>
                            </div>
                            <h2 class="box-title">Included and Excluded</h2>
                            <p class="blog-text mb-35">voluptatem accusantium doloremque laudantium, totam rem aperiam,
                                eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt
                                explicabo. Dolorem ipsum quia dolor sit amet, consectetur, adipisci.</p>
                            <div class="destination-checklist">
                                <div class="checklist style2 style4">
                                    <ul>
                                        <li>Hotel Fair</li>
                                        <li>Transportation</li>
                                        <li>Breakfast</li>
                                        <li>Sightseeing</li>
                                        <li>Travel Tax</li>
                                        <li>Seasonal Food</li>
                                    </ul>
                                </div>
                                <div class="checklist style5">
                                    <ul>
                                        <li>WIFI</li>
                                        <li>Swimming Pool</li>
                                        <li>GYM</li>
                                        <li>Travel Insurance</li>
                                        <li>Family Expenses</li>
                                        <li>Family Expenses</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Tour Plan Tabs -->
                            <h3 class="page-title mt-50 mb-0">Tour Plan</h3>
                            <ul class="nav nav-tabs tour-tab mt-10" role="tablist">
                                @for($i = 1; $i <= 7; $i++)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $i == 1 ? 'active' : '' }}" id="day-tab{{ $i }}"
                                        data-bs-toggle="tab" data-bs-target="#day-tab{{ $i }}-pane"
                                        type="button" role="tab" aria-controls="day-tab{{ $i }}-pane"
                                        aria-selected="{{ $i == 1 ? 'true' : 'false' }}">
                                        Day 0{{ $i }}
                                    </button>
                                </li>
                                @endfor
                            </ul>
                            <div class="tab-content">
                                @for($i = 1; $i <= 7; $i++)
                                <div class="tab-pane fade {{ $i == 1 ? 'show active' : '' }}" id="day-tab{{ $i }}-pane"
                                    role="tabpanel" aria-labelledby="day-tab{{ $i }}" tabindex="0">
                                    <div class="tour-grid-plan">
                                        <div class="checklist">
                                            <ul>
                                                <li>As the Eiffel Tower is to Paris, the silhouette of the</li>
                                                <li>Curabitur pellentesque nibh nibh, at maximus ante</li>
                                                <li>United commitment toour excellence patent protection.</li>
                                                <li>As the Eiffel Tower is to Paris, the silhouette of the</li>
                                                <li>Maecenas vitae mattis tellus. Nullam quis imperdiet</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-xxl-4 col-lg-5">
                    <aside class="sidebar-area">
                        <div class="widget widget_search">
                            <form class="search-form">
                                <input type="text" placeholder="Search">
                                <button type="submit"><i class="far fa-search"></i></button>
                            </form>
                        </div>
                        <div class="widget widget_categories">
                            <h3 class="widget_title">Categories</h3>
                            <ul>
                                <li><a href="{{ url('blog') }}"><img src="{{ asset('front/assets/img/theme-img/map.svg') }}" alt="">City Tour</a> <span>(8)</span></li>
                                <li><a href="{{ url('blog') }}"><img src="{{ asset('front/assets/img/theme-img/map.svg') }}" alt="">Beach Tours</a> <span>(6)</span></li>
                                <li><a href="{{ url('blog') }}"><img src="{{ asset('front/assets/img/theme-img/map.svg') }}" alt="">Wildlife Tours</a> <span>(2)</span></li>
                                <li><a href="{{ url('blog') }}"><img src="{{ asset('front/assets/img/theme-img/map.svg') }}" alt="">News & Tips</a> <span>(7)</span></li>
                                <li><a href="{{ url('blog') }}"><img src="{{ asset('front/assets/img/theme-img/map.svg') }}" alt="">Adventure Tours</a> <span>(9)</span></li>
                                <li><a href="{{ url('blog') }}"><img src="{{ asset('front/assets/img/theme-img/map.svg') }}" alt="">Mountain Tours</a> <span>(10)</span></li>
                            </ul>
                        </div>
                        <div class="widget">
                            <h3 class="widget_title">Recent Posts</h3>
                            <div class="recent-post-wrap">
                                <div class="recent-post">
                                    <div class="media-img"><a href="{{ url('blog-details') }}"><img src="{{ asset('front/assets/img/blog/recent-post-1-1.jpg') }}" alt="Blog Image"></a></div>
                                    <div class="media-body">
                                        <h4 class="post-title"><a class="text-inherit" href="{{ url('blog-details') }}">Exploring The Green Spaces Of the island maldives</a></h4>
                                        <div class="recent-post-meta"><a href="{{ url('blog') }}"><i class="fa-regular fa-calendar"></i>22/6/ 2025</a></div>
                                    </div>
                                </div>
                                <div class="recent-post">
                                    <div class="media-img"><a href="{{ url('blog-details') }}"><img src="{{ asset('front/assets/img/blog/recent-post-1-2.jpg') }}" alt="Blog Image"></a></div>
                                    <div class="media-body">
                                        <h4 class="post-title"><a class="text-inherit" href="{{ url('blog-details') }}">Harmony With Nature Of Belgium Tour and travle</a></h4>
                                        <div class="recent-post-meta"><a href="{{ url('blog') }}"><i class="fa-regular fa-calendar"></i>25/6/ 2025</a></div>
                                    </div>
                                </div>
                                <div class="recent-post">
                                    <div class="media-img"><a href="{{ url('blog-details') }}"><img src="{{ asset('front/assets/img/blog/recent-post-1-3.jpg') }}" alt="Blog Image"></a></div>
                                    <div class="media-body">
                                        <h4 class="post-title"><a class="text-inherit" href="{{ url('blog-details') }}">Exploring The Green Spaces Of Realar Residence</a></h4>
                                        <div class="recent-post-meta"><a href="{{ url('blog') }}"><i class="fa-regular fa-calendar"></i>27/6/ 2025</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="widget widget_tag_cloud">
                            <h3 class="widget_title">Popular Tags</h3>
                            <div class="tagcloud">
                                <a href="{{ url('blog') }}">Tour</a>
                                <a href="{{ url('blog') }}">Adventure</a>
                                <a href="{{ url('blog') }}">Rent</a>
                                <a href="{{ url('blog') }}">Innovate</a>
                                <a href="{{ url('blog') }}">Hotel</a>
                                <a href="{{ url('blog') }}">Modern</a>
                                <a href="{{ url('blog') }}">Luxury</a>
                                <a href="{{ url('blog') }}">Travel</a>
                            </div>
                        </div>
                        <div class="widget widget_offer" data-bg-src="{{ asset('front/assets/img/bg/widget_bg_1.jpg') }}">
                            <div class="offer-banner">
                                <div class="offer">
                                    <h6 class="box-title">Need Help? We Are Here To Help You</h6>
                                    <div class="banner-logo"><img src="{{ asset('front/assets/img/logo2.svg') }}" alt="Yatrakosh"></div>
                                    <div class="offer">
                                        <h6 class="offer-title">You Get Online support</h6>
                                        <a class="offter-num" href="tel:+256214203215">+256 214 203 215</a>
                                    </div>
                                    <a href="{{ url('contact') }}" class="th-btn style2 th-icon">Read More</a>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>

            <!-- Gallery -->
            <div class="tour-gallery-wrapper">
                <h3 class="page-title mt-50 mb-30">From our gallery</h3>
                <div class="row gy-4 gallery-row filter-active">
                    @for($i = 1; $i <= 5; $i++)
                    <div class="col-md-6 col-xl-auto filter-item">
                        <div class="tour-gallery-card">
                            <div class="gallery-img global-img">
                                <img src="{{ asset('front/assets/img/gallery/gallery_5_' . $i . '.jpg') }}" alt="gallery image">
                                <a href="{{ asset('front/assets/img/gallery/gallery_5_' . $i . '.jpg') }}" class="icon-btn popup-image">
                                    <i class="fal fa-magnifying-glass-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            <!-- Location Map -->
            <div class="location-map">
                <h3 class="page-title mt-45 mb-30">Location</h3>
                <div class="contact-map style3">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3644.7310056272386!2d89.2286059153658!3d24.00527418490799!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39fe9b97badc6151%3A0x30b048c9fb2129bc!2sAngfuztheme!5e0!3m2!1sen!2sbd!4v1651028958211!5m2!1sen!2sbd"
                        allowfullscreen="" loading="lazy"></iframe>
                    <div class="contact-icon"><img src="{{ asset('front/assets/img/icon/location-dot3.svg') }}" alt=""></div>
                </div>
            </div>

            <div class="shape-mockup about-shape movingX d-none d-xxl-block" data-bottom="40%" data-right="0%">
                <img src="{{ asset('front/assets/img/normal/about-slide-img.png') }}" alt="shape">
            </div>
            <div class="shape-mockup about-rating d-none d-xxl-block" data-bottom="48%" data-right="-12%">
                <i class="fa-sharp fa-solid fa-star"></i><span>4.9k</span>
            </div>
            <div class="shape-mockup about-emoji d-none d-xxl-block" data-bottom="45%" data-right="20%">
                <img src="{{ asset('front/assets/img/icon/emoji.png') }}" alt="">
            </div>
            <div class="shape-mockup shape1 d-none d-xxl-block" data-bottom="55%" data-right="-12%">
                <img src="{{ asset('front/assets/img/shape/shape_1.png') }}" alt="shape">
            </div>
            <div class="shape-mockup shape2 d-none d-xl-block" data-bottom="51%" data-right="-8%">
                <img src="{{ asset('front/assets/img/shape/shape_2.png') }}" alt="shape">
            </div>
            <div class="shape-mockup shape3 d-none d-xxl-block" data-bottom="53%" data-right="-5%">
                <img src="{{ asset('front/assets/img/shape/shape_3.png') }}" alt="shape">
            </div>
        </div>
    </section>

@endsection