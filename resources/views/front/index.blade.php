@extends('front.layout.main')

@section('title', 'Yatrakosh - Travel & Tour Booking Agency HTML Template - Home Travel')

@section('content')

    <!-- Hero Section -->
    <div class="th-hero-wrapper hero-1" id="hero">
        <div class="swiper th-slider hero-slider-1" id="heroSlide1"
            data-slider-options='{"effect":"fade","menu": ["", "", ""],"heroSlide1": {"swiper-container": {"pagination": {"el": ".swiper-pagination", "clickable": true }}}}'>
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="hero-inner">
                        <div class="th-hero-bg" data-bg-src="{{ asset('front/assets/img/hero/hero_bg_1_1.jpg') }}"></div>
                        <div class="container">
                            <div class="hero-style1"><span class="sub-title style1" data-ani="slideinup"
                                    data-ani-delay="0.2s">Get unforgetable pleasure with us</span>
                                <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">Natural Wonder of the
                                    world</h1>
                                <div class="btn-group" data-ani="slideinup" data-ani-delay="0.6s"><a href="{{ url('tour') }}"
                                        class="th-btn th-icon">Explore Tours</a> <a href="{{ url('service') }}"
                                        class="th-btn style2 th-icon">Our Services</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="hero-inner">
                        <div class="th-hero-bg" data-bg-src="{{ asset('front/assets/img/hero/hero_bg_1_2.jpg') }}"></div>
                        <div class="container">
                            <div class="hero-style1"><span class="sub-title style1" data-ani="slideinup"
                                    data-ani-delay="0.2s">Get unforgetable pleasure with us</span>
                                <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">Let’s make your best
                                    trip with us</h1>
                                <div class="btn-group" data-ani="slideinup" data-ani-delay="0.6s"><a href="{{ url('tour') }}"
                                        class="th-btn th-icon">Explore Tours</a> <a href="{{ url('service') }}"
                                        class="th-btn style2 th-icon">Our Services</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="hero-inner">
                        <div class="th-hero-bg" data-bg-src="{{ asset('front/assets/img/hero/hero_bg_1_3.jpg') }}"></div>
                        <div class="container">
                            <div class="hero-style1"><span class="sub-title style1" data-ani="slideinup"
                                    data-ani-delay="0.2s">Get unforgetable pleasure with us</span>
                                <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.4s">Explore beauty of the
                                    whole world</h1>
                                <div class="btn-group" data-ani="slideinup" data-ani-delay="0.6s"><a href="{{ url('tour') }}"
                                        class="th-btn th-icon">Explore Tours</a> <a href="{{ url('service') }}"
                                        class="th-btn style2 th-icon">Our Services</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="th-swiper-custom"><button data-slider-prev="#heroSlide1" class="slider-arrow slider-prev"><img
                        src="{{ asset('front/assets/img/icon/right-arrow.svg') }}" alt=""></button>
                <div class="slider-pagination"></div><button data-slider-next="#heroSlide1"
                    class="slider-arrow slider-next"><img src="{{ asset('front/assets/img/icon/left-arrow.svg') }}" alt=""></button>
            </div>
        </div>
    </div>

    <!-- Booking Section -->
    <div class="booking-sec">
        <div class="container">
            <form action="#" method="POST" class="booking-form">
                @csrf
                <div class="input-wrap">
                    <div class="row align-items-center justify-content-between">
                        <div class="form-group col-md-6 col-lg-auto">
                            <div class="icon"><i class="fa-light fa-route"></i></div>
                            <div class="search-input"><label>Destination</label> <select name="subject" id="subject"
                                    class="form-select nice-select">
                                    <option value="Select Destination" selected="selected" disabled="disabled">Select
                                        Destination</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Dubai">Dubai</option>
                                    <option value="England">England</option>
                                    <option value="Sweden">Sweden</option>
                                    <option value="Thailand">Thailand</option>
                                    <option value="Egypt">Egypt</option>
                                    <option value="Saudi Arab">Saudi Arab</option>
                                    <option value="Switzerland">Switzerland</option>
                                    <option value="Scandinavia">Scandinavia</option>
                                    <option value="Western Europe">Western Europe</option>
                                    <option value="Indonesia">Indonesia</option>
                                    <option class="Italy">Italy</option>
                                </select></div>
                        </div>
                        <div class="form-group col-md-6 col-lg-auto">
                            <div class="icon"><i class="fa-regular fa-person-hiking"></i></div>
                            <div class="search-input"><label>Type</label> <select class="nice-select" name="Adventure"
                                    id="Adventure">
                                    <option value="Adventure" selected="selected" disabled="disabled">Adventure</option>
                                    <option value="Beach">Beach</option>
                                    <option value="Group Tour">Group Tour</option>
                                    <option value="Couple Tour">Couple Tour</option>
                                    <option value="Family Tour">Family Tour</option>
                                </select></div>
                        </div>
                        <div class="form-group col-md-6 col-lg-auto">
                            <div class="icon"><i class="fa-light fa-clock"></i></div>
                            <div class="search-input"><label>Duration</label> <select class="form-select nice-select"
                                    name="Duration" id="Duration">
                                    <option value="Normal" selected="selected" disabled="disabled">Duration</option>
                                    <option value="1">1 days</option>
                                    <option value="2">2 days</option>
                                    <option value="3">3 days</option>
                                    <option value="4">4 days</option>
                                    <option value="5">5 days</option>
                                    <option value="6">6 days</option>
                                    <option value="7">7 days</option>
                                </select></div>
                        </div>
                        <div class="form-group col-md-6 col-lg-auto">
                            <div class="icon"><i class="fa-light fa-map-location-dot"></i></div>
                            <div class="search-input"><label>Tour Category</label> <select name="subject" id="category"
                                    class="form-select nice-select">
                                    <option value="Normal" selected="selected" disabled="disabled">Luxury</option>
                                    <option value="1">Delux</option>
                                    <option value="2">Economy</option>
                                </select></div>
                        </div>
                        <div class="form-btn col-md-12 col-lg-auto"><button class="th-btn"><img
                                    src="{{ asset('front/assets/img/icon/search.svg') }}" alt="">Search</button></div>
                    </div>
                    <p class="form-messages mb-0 mt-3"></p>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Section -->
    <section class="category-area bg-top-center" data-bg-src="{{ asset('front/assets/img/bg/category_bg_1.png') }}">
        <div class="container th-container">
            <div class="title-area text-center"><span class="sub-title">Wornderful Place For You</span>
                <h2 class="sec-title">Tour Categories</h2>
            </div>
            <div class="swiper th-slider has-shadow categorySlider" data-bg-src="{{ asset('front/assets/img/bg/category_bg_1.png') }}"
                data-slider-options='{"spaceBetween": 50,"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"},"1400":{"slidesPerView":"5"}}}'>
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="category-card single">
                            <div class="box-img global-img"><img src="{{ asset('front/assets/img/category/category_1_1.jpg') }}" alt="Image">
                            </div>
                            <h3 class="box-title"><a href="{{ url('destination') }}">Cruises</a></h3><a class="line-btn"
                                href="{{ url('destination') }}">See more</a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="category-card single">
                            <div class="box-img global-img"><img src="{{ asset('front/assets/img/category/category_1_2.jpg') }}" alt="Image">
                            </div>
                            <h3 class="box-title"><a href="{{ url('destination') }}">Hiking</a></h3><a class="line-btn"
                                href="{{ url('destination') }}">See more</a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="category-card single">
                            <div class="box-img global-img"><img src="{{ asset('front/assets/img/category/category_1_3.jpg') }}" alt="Image">
                            </div>
                            <h3 class="box-title"><a href="{{ url('destination') }}">Airbirds</a></h3><a class="line-btn"
                                href="{{ url('destination') }}">See more</a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="category-card single">
                            <div class="box-img global-img"><img src="{{ asset('front/assets/img/category/category_1_4.jpg') }}" alt="Image">
                            </div>
                            <h3 class="box-title"><a href="{{ url('destination') }}">Wildlife</a></h3><a class="line-btn"
                                href="{{ url('destination') }}">See more</a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="category-card single">
                            <div class="box-img global-img"><img src="{{ asset('front/assets/img/category/category_1_5.jpg') }}" alt="Image">
                            </div>
                            <h3 class="box-title"><a href="{{ url('destination') }}">Walking</a></h3><a class="line-btn"
                                href="{{ url('destination') }}">See more</a>
                        </div>
                    </div>
                </div>
                <div class="slider-pagination"></div>
            </div>
        </div>
    </section>

    <!-- Destination Section -->
    <div class="position-relative overflow-hidden">
        <div class="container">
            <div class="title-area text-center"><span class="sub-title">Top Destination</span>
                <h2 class="sec-title">Popular Destination</h2>
            </div>
            <div class="swiper th-slider destination-slider slider-drag-wrap" id="aboutSlider1"
                data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"}},"effect":"coverflow","coverflowEffect":{"rotate":"0","stretch":"95","depth":"212","modifier":"1"},"centeredSlides":"true"}'>
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="destination-box gsap-cursor">
                            <div class="destination-img"><img src="{{ asset('front/assets/img/destination/destination_1_1.jpg') }}"
                                    alt="destination image">
                                <div class="destination-content">
                                    <div class="media-left">
                                        <h4 class="box-title"><a href="{{ url('destination-details') }}">Maldives</a></h4><span
                                            class="destination-subtitle">15 Listing</span>
                                    </div>
                                    <div class=""><a href="{{ url('destination-details') }}" class="th-btn style2 th-icon">View
                                            All</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="destination-box gsap-cursor">
                            <div class="destination-img"><img src="{{ asset('front/assets/img/destination/destination_1_2.jpg') }}"
                                    alt="destination image">
                                <div class="destination-content">
                                    <div class="media-left">
                                        <h4 class="box-title"><a href="{{ url('destination-details') }}">Thailand</a></h4><span
                                            class="destination-subtitle">22 Listing</span>
                                    </div>
                                    <div class=""><a href="{{ url('destination-details') }}" class="th-btn style2 th-icon">View
                                            All</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="destination-box gsap-cursor">
                            <div class="destination-img"><img src="{{ asset('front/assets/img/destination/destination_1_3.jpg') }}"
                                    alt="destination image">
                                <div class="destination-content">
                                    <div class="media-left">
                                        <h4 class="box-title"><a href="{{ url('destination-details') }}">Belgium</a></h4><span
                                            class="destination-subtitle">25 Listing</span>
                                    </div>
                                    <div class=""><a href="{{ url('destination-details') }}" class="th-btn style2 th-icon">View
                                            All</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="destination-box gsap-cursor">
                            <div class="destination-img"><img src="{{ asset('front/assets/img/destination/destination_1_4.jpg') }}"
                                    alt="destination image">
                                <div class="destination-content">
                                    <div class="media-left">
                                        <h4 class="box-title"><a href="{{ url('destination-details') }}">Island</a></h4><span
                                            class="destination-subtitle">28 Listing</span>
                                    </div>
                                    <div class=""><a href="{{ url('destination-details') }}" class="th-btn style2 th-icon">View
                                            All</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="destination-box gsap-cursor">
                            <div class="destination-img"><img src="{{ asset('front/assets/img/destination/destination_1_5.jpg') }}"
                                    alt="destination image">
                                <div class="destination-content">
                                    <div class="media-left">
                                        <h4 class="box-title"><a href="{{ url('destination-details') }}">Maldives</a></h4><span
                                            class="destination-subtitle">30 Listing</span>
                                    </div>
                                    <div class=""><a href="{{ url('destination-details') }}" class="th-btn style2 th-icon">View
                                            All</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="about-area position-relative overflow-hidden space" id="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="img-box1">
                        <div class="img1"><img src="{{ asset('front/assets/img/normal/about_1_1.jpg') }}" alt="About"></div>
                        <div class="img2"><img src="{{ asset('front/assets/img/normal/about_1_2.jpg') }}" alt="About"></div>
                        <div class="img3"><img src="{{ asset('front/assets/img/normal/about_1_3.jpg') }}" alt="About"></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="ps-xl-4 ms-xl-2">
                        <div class="title-area mb-20 pe-xl-5 me-xl-5"><span class="sub-title style1">Let’s Go
                                Together</span>
                            <h2 class="sec-title mb-20 pe-xl-5 me-xl-5">Plan Your Trip With us</h2>
                            <p class="sec-text mb-30">There are many variations of passages of available but the
                                majority have suffered alteration in some form, by injected hum randomised words which
                                don't look even slightly.</p>
                        </div>
                        <div class="about-item-wrap">
                            <div class="about-item">
                                <div class="about-item_img"><img src="{{ asset('front/assets/img/icon/map3.svg') }}" alt=""></div>
                                <div class="about-item_centent">
                                    <h5 class="box-title">Exclusive Trip</h5>
                                    <p class="about-item_text">There are many variations of passages of available but
                                        the majority.</p>
                                </div>
                            </div>
                            <div class="about-item">
                                <div class="about-item_img"><img src="{{ asset('front/assets/img/icon/guide.svg') }}" alt=""></div>
                                <div class="about-item_centent">
                                    <h5 class="box-title">Professional Guide</h5>
                                    <p class="about-item_text">There are many variations of passages of available but
                                        the majority.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-35"><a href="{{ route('about') }}" class="th-btn style3 th-icon">Learn More</a></div>
                    </div>
                </div>
            </div>
            <div class="shape-mockup shape1 d-none d-xl-block" data-top="12%" data-left="-16%"><img
                    src="{{ asset('front/assets/img/shape/shape_1.png') }}" alt="shape"></div>
            <div class="shape-mockup shape2 d-none d-xl-block" data-top="20%" data-left="-16%"><img
                    src="{{ asset('front/assets/img/shape/shape_2.png') }}" alt="shape"></div>
            <div class="shape-mockup shape3 d-none d-xl-block" data-top="14%" data-left="-10%"><img
                    src="{{ asset('front/assets/img/shape/shape_3.png') }}" alt="shape"></div>
            <div class="shape-mockup about-shape movingX d-none d-xxl-block" data-bottom="0%" data-right="-11%"><img
                    src="{{ asset('front/assets/img/normal/about-slide-img.png') }}" alt="shape"></div>
            <div class="shape-mockup about-rating d-none d-xxl-block" data-bottom="50%" data-right="-20%"><i
                    class="fa-sharp fa-solid fa-star"></i><span>4.9k</span></div>
            <div class="shape-mockup about-emoji d-none d-xxl-block" data-bottom="25%" data-right="5%"><img
                    src="{{ asset('front/assets/img/icon/emoji.png') }}" alt=""></div>
        </div>
    </div>

    <!-- Tour Section -->
    <section class="tour-area position-relative bg-top-center overflow-hidden space" id="service-sec"
        data-bg-src="{{ asset('front/assets/img/bg/tour_bg_1.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="title-area text-center"><span class="sub-title">Best Place For You</span>
                        <h2 class="sec-title">Most Popular Tour</h2>
                        <p class="sec-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
            </div>
            <div class="slider-area tour-slider">
                <div class="swiper th-slider has-shadow slider-drag-wrap"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"},"1300":{"slidesPerView":"4"}}}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img"><img src="{{ asset('front/assets/img/tour/tour_box_1.jpg') }}"
                                        alt="image"></div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('tour-details') }}">Greece Tour Package</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5"><span
                                                style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.8</span>(4.8 Rating)</span></div><a
                                            href="{{ url('tour-details') }}" class="woocommerce-review-link">(<span
                                                class="count">4.8</span> Rating)</a>
                                    </div>
                                    <h4 class="tour-box_price"><span class="currency">$980.00</span>/Person</h4>
                                    <div class="tour-action"><span><i class="fa-light fa-clock"></i>7 Days</span> <a
                                            href="{{ url('contact') }}" class="th-btn style4 th-icon">Book Now</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img"><img src="{{ asset('front/assets/img/tour/tour_box_2.jpg') }}"
                                        alt="image"></div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('tour-details') }}">Italy Tour package</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5"><span
                                                style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.8</span>(4.8 Rating)</span></div><a
                                            href="{{ url('tour-details') }}" class="woocommerce-review-link">(<span
                                                class="count">4.8</span> Rating)</a>
                                    </div>
                                    <h4 class="tour-box_price"><span class="currency">$980.00</span>/Person</h4>
                                    <div class="tour-action"><span><i class="fa-light fa-clock"></i>7 Days</span> <a
                                            href="{{ url('contact') }}" class="th-btn style4 th-icon">Book Now</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img"><img src="{{ asset('front/assets/img/tour/tour_box_3.jpg') }}"
                                        alt="image"></div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('tour-details') }}">Dubai Tour Package</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5"><span
                                                style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.8</span>(4.8 Rating)</span></div><a
                                            href="{{ url('tour-details') }}" class="woocommerce-review-link">(<span
                                                class="count">4.8</span> Rating)</a>
                                    </div>
                                    <h4 class="tour-box_price"><span class="currency">$980.00</span>/Person</h4>
                                    <div class="tour-action"><span><i class="fa-light fa-clock"></i>7 Days</span> <a
                                            href="{{ url('contact') }}" class="th-btn style4 th-icon">Book Now</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img"><img src="{{ asset('front/assets/img/tour/tour_box_4.jpg') }}"
                                        alt="image"></div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('tour-details') }}">Switzerland</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5"><span
                                                style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.8</span>(4.8 Rating)</span></div><a
                                            href="{{ url('tour-details') }}" class="woocommerce-review-link">(<span
                                                class="count">4.8</span> Rating)</a>
                                    </div>
                                    <h4 class="tour-box_price"><span class="currency">$980.00</span>/Person</h4>
                                    <div class="tour-action"><span><i class="fa-light fa-clock"></i>7 Days</span> <a
                                            href="{{ url('contact') }}" class="th-btn style4 th-icon">Book Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hotel Section -->
    <section class="hotel-area position-relative overflow-hidden space" id="hotel-sec"
        data-bg-src="{{ asset('front/assets/img/bg/hotel_bg_1.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="title-area text-center">
                        <span class="sub-title">Luxury Stays For You</span>
                        <h2 class="sec-title">Popular Hotels</h2>
                        <p class="sec-text">Discover the finest hotels with premium amenities and exceptional services for your perfect stay.</p>
                    </div>
                </div>
            </div>
            <div class="slider-area hotel-slider">
                <div class="swiper th-slider has-shadow slider-drag-wrap"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"},"1300":{"slidesPerView":"4"}}}'>
                    <div class="swiper-wrapper">
                        <!-- Hotel 1 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&h=400&fit=crop" alt="Hotel Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('hotel-details') }}">Grand Plaza Hotel</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.8</span>(4.8 Rating)</span>
                                        </div>
                                        <a href="{{ url('hotel-details') }}" class="woocommerce-review-link">(<span class="count">4.8</span> Rating)</a>
                                    </div>
                                    <div class="hotel-location"><i class="fa-light fa-location-dot"></i> New York, USA</div>
                                    <h4 class="tour-box_price"><span class="currency">$250</span>/Night</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-bed"></i> 5 Star</span>
                                        <a href="{{ url('hotel-details') }}" class="th-btn style4 th-icon">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hotel 2 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=600&h=400&fit=crop" alt="Hotel Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('hotel-details') }}">Royal Palace Resort</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.9</span>(4.9 Rating)</span>
                                        </div>
                                        <a href="{{ url('hotel-details') }}" class="woocommerce-review-link">(<span class="count">4.9</span> Rating)</a>
                                    </div>
                                    <div class="hotel-location"><i class="fa-light fa-location-dot"></i> Dubai, UAE</div>
                                    <h4 class="tour-box_price"><span class="currency">$350</span>/Night</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-bed"></i> 5 Star</span>
                                        <a href="{{ url('hotel-details') }}" class="th-btn style4 th-icon">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hotel 3 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=600&h=400&fit=crop" alt="Hotel Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('hotel-details') }}">Ocean View Hotel</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.7</span>(4.7 Rating)</span>
                                        </div>
                                        <a href="{{ url('hotel-details') }}" class="woocommerce-review-link">(<span class="count">4.7</span> Rating)</a>
                                    </div>
                                    <div class="hotel-location"><i class="fa-light fa-location-dot"></i> Maldives</div>
                                    <h4 class="tour-box_price"><span class="currency">$420</span>/Night</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-bed"></i> 4 Star</span>
                                        <a href="{{ url('hotel-details') }}" class="th-btn style4 th-icon">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hotel 4 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?w=600&h=400&fit=crop" alt="Hotel Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('hotel-details') }}">Mountain View Lodge</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.6</span>(4.6 Rating)</span>
                                        </div>
                                        <a href="{{ url('hotel-details') }}" class="woocommerce-review-link">(<span class="count">4.6</span> Rating)</a>
                                    </div>
                                    <div class="hotel-location"><i class="fa-light fa-location-dot"></i> Switzerland</div>
                                    <h4 class="tour-box_price"><span class="currency">$290</span>/Night</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-bed"></i> 4 Star</span>
                                        <a href="{{ url('hotel-details') }}" class="th-btn style4 th-icon">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cabs Section -->
    <section class="cab-area position-relative overflow-hidden space-bottom" id="cab-sec"
        data-bg-src="{{ asset('front/assets/img/bg/cab_bg_1.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="title-area text-center">
                        <span class="sub-title">Ride With Comfort</span>
                        <h2 class="sec-title">Premium Cab Services</h2>
                        <p class="sec-text">Experience luxury travel with our premium cab services. Comfortable, reliable, and affordable rides for every journey.</p>
                    </div>
                </div>
            </div>
            <div class="slider-area cab-slider">
                <div class="swiper th-slider has-shadow slider-drag-wrap"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"},"1300":{"slidesPerView":"4"}}}'>
                    <div class="swiper-wrapper">
                        <!-- Cab 1 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1550355291-bbee04a92027?w=600&h=400&fit=crop" alt="Cab Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('cab-details') }}">Mercedes Benz S-Class</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.9</span>(4.9 Rating)</span>
                                        </div>
                                        <a href="{{ url('cab-details') }}" class="woocommerce-review-link">(<span class="count">4.9</span> Rating)</a>
                                    </div>
                                    <div class="cab-info"><i class="fa-light fa-users"></i> 4 Seats</div>
                                    <h4 class="tour-box_price"><span class="currency">$2.5</span>/Km</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-car"></i> Luxury</span>
                                        <a href="{{ url('cab-details') }}" class="th-btn style4 th-icon">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cab 2 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1556189250-72ba954cfc2b?w=600&h=400&fit=crop" alt="Cab Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('cab-details') }}">BMW 7 Series</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.8</span>(4.8 Rating)</span>
                                        </div>
                                        <a href="{{ url('cab-details') }}" class="woocommerce-review-link">(<span class="count">4.8</span> Rating)</a>
                                    </div>
                                    <div class="cab-info"><i class="fa-light fa-users"></i> 4 Seats</div>
                                    <h4 class="tour-box_price"><span class="currency">$2.2</span>/Km</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-car"></i> Luxury</span>
                                        <a href="{{ url('cab-details') }}" class="th-btn style4 th-icon">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cab 3 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1533473359331-fd887f7d5641?w=600&h=400&fit=crop" alt="Cab Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('cab-details') }}">Toyota Camry</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.7</span>(4.7 Rating)</span>
                                        </div>
                                        <a href="{{ url('cab-details') }}" class="woocommerce-review-link">(<span class="count">4.7</span> Rating)</a>
                                    </div>
                                    <div class="cab-info"><i class="fa-light fa-users"></i> 4 Seats</div>
                                    <h4 class="tour-box_price"><span class="currency">$1.8</span>/Km</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-car"></i> Standard</span>
                                        <a href="{{ url('cab-details') }}" class="th-btn style4 th-icon">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Cab 4 -->
                        <div class="swiper-slide">
                            <div class="tour-box th-ani gsap-cursor">
                                <div class="tour-box_img global-img">
                                    <img src="https://images.unsplash.com/photo-1511919884226-fd3cad34687c?w=600&h=400&fit=crop" alt="Cab Image">
                                </div>
                                <div class="tour-content">
                                    <h3 class="box-title"><a href="{{ url('cab-details') }}">Range Rover Vogue</a></h3>
                                    <div class="tour-rating">
                                        <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                            <span style="width:100%">Rated <strong class="rating">5.00</strong> out of 5
                                                based on <span class="rating">4.9</span>(4.9 Rating)</span>
                                        </div>
                                        <a href="{{ url('cab-details') }}" class="woocommerce-review-link">(<span class="count">4.9</span> Rating)</a>
                                    </div>
                                    <div class="cab-info"><i class="fa-light fa-users"></i> 5 Seats</div>
                                    <h4 class="tour-box_price"><span class="currency">$3.0</span>/Km</h4>
                                    <div class="tour-action">
                                        <span><i class="fa-light fa-car"></i> Luxury SUV</span>
                                        <a href="{{ url('cab-details') }}" class="th-btn style4 th-icon">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Gallery Section -->
    <div class="gallery-area">
        <div class="container th-container">
            <div class="title-area text-center"><span class="sub-title">Make Your Tour More Pleasure</span>
                <h2 class="sec-title">Recent Gallery</h2>
            </div>
            <div class="row gy-10 gx-10 justify-content-center align-items-center">
                <div class="col-md-6 col-lg-2">
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_1.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_1.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-2">
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_2.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_2.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_3.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_3.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-2">
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_4.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_4.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-2">
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_5.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_5.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_6.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_6.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-2">
                    <div class="gallery-card">
                        <div class="box-img global-img"><a href="{{ asset('front/assets/img/gallery/gallery_1_7.jpg') }}"
                                class="popup-image">
                                <div class="icon-btn"><i class="fal fa-magnifying-glass-plus"></i></div><img
                                    src="{{ asset('front/assets/img/gallery/gallery_1_7.jpg') }}" alt="gallery image">
                            </a></div>
                    </div>
                </div>
            </div>
            <div class="shape-mockup d-none d-xl-block" data-top="-25%" data-left="0%"><img
                    src="{{ asset('front/assets/img/shape/line.png') }}" alt="shape"></div>
            <div class="shape-mockup movingX d-none d-xl-block" data-top="30%" data-left="-3%"><img class="gmovingX"
                    src="{{ asset('front/assets/img/shape/shape_4.png') }}" alt="shape"></div>
        </div>
    </div>

    <!-- Counter Section -->
    <div class="counter-area space">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-xl-3 counter-card-wrap">
                    <div class="counter-card">
                        <div class="counter-shape"><span></span></div>
                        <div class="media-body">
                            <h3 class="box-number"><span class="counter-number">12</span></h3>
                            <h6 class="counter-title">Years Experience</h6>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3 counter-card-wrap">
                    <div class="counter-card">
                        <div class="counter-shape"><span></span></div>
                        <div class="media-body">
                            <h3 class="box-number"><span class="counter-number">97</span>%</h3>
                            <h6 class="counter-title">Retention Rate</h6>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3 counter-card-wrap">
                    <div class="counter-card">
                        <div class="counter-shape"><span></span></div>
                        <div class="media-body">
                            <h3 class="box-number"><span class="counter-number">8</span>k</h3>
                            <h6 class="counter-title">Tour Completed</h6>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3 counter-card-wrap">
                    <div class="counter-card">
                        <div class="counter-shape"><span></span></div>
                        <div class="media-body">
                            <h3 class="box-number"><span class="counter-number">19</span>k</h3>
                            <h6 class="counter-title">Happy Travellers</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-mockup shape1 d-none d-xl-block" data-top="30%" data-left="-15%"><img
                    src="{{ asset('front/assets/img/shape/shape_1.png') }}" alt="shape"></div>
            <div class="shape-mockup shape2 d-none d-xl-block" data-top="45%" data-left="-13%"><img
                    src="{{ asset('front/assets/img/shape/shape_2.png') }}" alt="shape"></div>
            <div class="shape-mockup shape3 d-none d-xl-block" data-top="32%" data-left="-7%"><img
                    src="{{ asset('front/assets/img/shape/shape_3.png') }}" alt="shape"></div>
            <div class="shape-mockup d-none d-xl-block" data-bottom="-24%" data-left="-15%"><img
                    src="{{ asset('front/assets/img/shape/shape_6.png') }}" alt="shape"></div>
            <div class="shape-mockup jump d-none d-xl-block" data-top="5%" data-right="-10%"><img
                    src="{{ asset('front/assets/img/shape/shape_5.png') }}" alt="shape"></div>
        </div>
    </div>

    <!-- Team Section -->
    <section class="bg-smoke space overflow-hidden" data-bg-src="{{ asset('front/assets/img/bg/team_bg_1.png') }}">
        <div class="container z-index-common">
            <div class="title-area text-center"><span class="sub-title">Meet with Guide</span>
                <h2 class="sec-title">Tour Guide</h2>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider teamSlider1 has-shadow" id="teamSlider1"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"}}}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="th-team team-box">
                                <div class="team-img"><img src="{{ asset('front/assets/img/team/team_1_1.jpg') }}" alt="Team"></div>
                                <div class="team-content">
                                    <div class="media-body">
                                        <h3 class="box-title"><a href="{{ url('tour-guider-details') }}">Jacob Jones</a></h3>
                                        <span class="team-desig">Tourist Guide</span>
                                        <div class="th-social"><a target="_blank" href="https://facebook.com/"><i
                                                    class="fab fa-facebook-f"></i></a> <a target="_blank"
                                                href="https://twitter.com/"><i class="fab fa-twitter"></i></a> <a
                                                target="_blank" href="https://instagram.com/"><i
                                                    class="fab fa-instagram"></i></a> <a target="_blank"
                                                href="https://linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="th-team team-box">
                                <div class="team-img"><img src="{{ asset('front/assets/img/team/team_1_2.jpg') }}" alt="Team"></div>
                                <div class="team-content">
                                    <div class="media-body">
                                        <h3 class="box-title"><a href="{{ url('tour-guider-details') }}">Jane Cooper</a></h3>
                                        <span class="team-desig">Tourist Guide</span>
                                        <div class="th-social"><a target="_blank" href="https://facebook.com/"><i
                                                    class="fab fa-facebook-f"></i></a> <a target="_blank"
                                                href="https://twitter.com/"><i class="fab fa-twitter"></i></a> <a
                                                target="_blank" href="https://instagram.com/"><i
                                                    class="fab fa-instagram"></i></a> <a target="_blank"
                                                href="https://linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="th-team team-box">
                                <div class="team-img"><img src="{{ asset('front/assets/img/team/team_1_3.jpg') }}" alt="Team"></div>
                                <div class="team-content">
                                    <div class="media-body">
                                        <h3 class="box-title"><a href="{{ url('tour-guider-details') }}">Guy Hawkins</a></h3>
                                        <span class="team-desig">Tourist Guide</span>
                                        <div class="th-social"><a target="_blank" href="https://facebook.com/"><i
                                                    class="fab fa-facebook-f"></i></a> <a target="_blank"
                                                href="https://twitter.com/"><i class="fab fa-twitter"></i></a> <a
                                                target="_blank" href="https://instagram.com/"><i
                                                    class="fab fa-instagram"></i></a> <a target="_blank"
                                                href="https://linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="th-team team-box">
                                <div class="team-img"><img src="{{ asset('front/assets/img/team/team_1_4.jpg') }}" alt="Team"></div>
                                <div class="team-content">
                                    <div class="media-body">
                                        <h3 class="box-title"><a href="{{ url('tour-guider-details') }}">Jenny Wilson</a></h3>
                                        <span class="team-desig">Tourist Guide</span>
                                        <div class="th-social"><a target="_blank" href="https://facebook.com/"><i
                                                    class="fab fa-facebook-f"></i></a> <a target="_blank"
                                                href="https://twitter.com/"><i class="fab fa-twitter"></i></a> <a
                                                target="_blank" href="https://instagram.com/"><i
                                                    class="fab fa-instagram"></i></a> <a target="_blank"
                                                href="https://linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider-pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testi-area overflow-hidden space" id="testi-sec">
        <div class="container-fluid p-0">
            <div class="title-area mb-20 text-center"><span class="sub-title text-anime-style-2">Testimonial</span>
                <h2 class="sec-title text-anime-style-3">What Client Say About us</h2>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider testiSlider1 has-shadow" id="testiSlider1"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"767":{"slidesPerView":"2","centeredSlides":"true"},"992":{"slidesPerView":"2","centeredSlides":"true"},"1200":{"slidesPerView":"2.5","centeredSlides":"true"},"1400":{"slidesPerView":"2.5","centeredSlides":"true"}}}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="testi-card">
                                <div class="testi-card_wrapper">
                                    <div class="testi-card_profile">
                                        <div class="testi-card_avater"><img src="{{ asset('front/assets/img/testimonial/testi_1_1.jpg') }}"
                                                alt="testimonial"></div>
                                        <div class="media-body">
                                            <h3 class="box-title">Maria Doe</h3><span
                                                class="testi-card_desig">Traveller</span>
                                        </div>
                                    </div>
                                    <div class="testi-card_review"><i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i></div>
                                </div>
                                <p class="testi-card_text">“A home that perfectly blends sustainability with luxury
                                    until I discovered Ecoland Residence. From the moment I stepped into this community,
                                    I knew it was where I wanted to live. The commitment to eco-friendly living”</p>
                                <div class="testi-card-quote"><img src="{{ asset('front/assets/img/icon/testi-quote.svg') }}" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-card">
                                <div class="testi-card_wrapper">
                                    <div class="testi-card_profile">
                                        <div class="testi-card_avater"><img src="{{ asset('front/assets/img/testimonial/testi_1_2.jpg') }}"
                                                alt="testimonial"></div>
                                        <div class="media-body">
                                            <h3 class="box-title">Andrew Simon</h3><span
                                                class="testi-card_desig">Traveller</span>
                                        </div>
                                    </div>
                                    <div class="testi-card_review"><i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i></div>
                                </div>
                                <p class="testi-card_text">“A home that perfectly blends sustainability with luxury
                                    until I discovered Ecoland Residence. From the moment I stepped into this community,
                                    I knew it was where I wanted to live. The commitment to eco-friendly living”</p>
                                <div class="testi-card-quote"><img src="{{ asset('front/assets/img/icon/testi-quote.svg') }}" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-card">
                                <div class="testi-card_wrapper">
                                    <div class="testi-card_profile">
                                        <div class="testi-card_avater"><img src="{{ asset('front/assets/img/testimonial/testi_1_1.jpg') }}"
                                                alt="testimonial"></div>
                                        <div class="media-body">
                                            <h3 class="box-title">Alex Jordan</h3><span
                                                class="testi-card_desig">Traveller</span>
                                        </div>
                                    </div>
                                    <div class="testi-card_review"><i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i></div>
                                </div>
                                <p class="testi-card_text">“A home that perfectly blends sustainability with luxury
                                    until I discovered Ecoland Residence. From the moment I stepped into this community,
                                    I knew it was where I wanted to live. The commitment to eco-friendly living”</p>
                                <div class="testi-card-quote"><img src="{{ asset('front/assets/img/icon/testi-quote.svg') }}" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-card">
                                <div class="testi-card_wrapper">
                                    <div class="testi-card_profile">
                                        <div class="testi-card_avater"><img src="{{ asset('front/assets/img/testimonial/testi_1_2.jpg') }}"
                                                alt="testimonial"></div>
                                        <div class="media-body">
                                            <h3 class="box-title">Maria Doe</h3><span
                                                class="testi-card_desig">Traveller</span>
                                        </div>
                                    </div>
                                    <div class="testi-card_review"><i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i></div>
                                </div>
                                <p class="testi-card_text">“A home that perfectly blends sustainability with luxury
                                    until I discovered Ecoland Residence. From the moment I stepped into this community,
                                    I knew it was where I wanted to live. The commitment to eco-friendly living”</p>
                                <div class="testi-card-quote"><img src="{{ asset('front/assets/img/icon/testi-quote.svg') }}" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testi-card">
                                <div class="testi-card_wrapper">
                                    <div class="testi-card_profile">
                                        <div class="testi-card_avater"><img src="{{ asset('front/assets/img/testimonial/testi_1_1.jpg') }}"
                                                alt="testimonial"></div>
                                        <div class="media-body">
                                            <h3 class="box-title">Angelina Rose</h3><span
                                                class="testi-card_desig">Traveller</span>
                                        </div>
                                    </div>
                                    <div class="testi-card_review"><i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i
                                            class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i></div>
                                </div>
                                <p class="testi-card_text">“A home that perfectly blends sustainability with luxury
                                    until I discovered Ecoland Residence. From the moment I stepped into this community,
                                    I knew it was where I wanted to live. The commitment to eco-friendly living”</p>
                                <div class="testi-card-quote"><img src="{{ asset('front/assets/img/icon/testi-quote.svg') }}" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider-pagination"></div>
                </div>
            </div>
        </div>
        <div class="shape-mockup d-none d-xl-block" data-bottom="-2%" data-right="0%"><img
                src="{{ asset('front/assets/img/shape/line2.png') }}" alt="shape"></div>
        <div class="shape-mockup movingX d-none d-xl-block" data-top="30%" data-left="5%"><img
                src="{{ asset('front/assets/img/shape/shape_7.png') }}" alt="shape"></div>
    </section>

    <!-- Brand Section -->
    <div class="brand-area overflow-hidden space-bottom">
        <div class="container th-container">
            <div class="swiper th-slider brandSlider1" id="brandSlider1"
                data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"2"},"768":{"slidesPerView":"3"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"6"},"1400":{"slidesPerView":"8"}}}'>
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_1.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_1.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_2.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_2.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_3.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_3.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_4.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_4.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_5.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_5.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_6.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_6.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_7.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_7.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-box"><a href="#"><img class="original" src="{{ asset('front/assets/img/brand/brand_1_8.svg') }}"
                                    alt="Brand Logo"> <img class="gray" src="{{ asset('front/assets/img/brand/brand_1_8.svg') }}"
                                    alt="Brand Logo"></a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Section -->
    <section class="bg-smoke overflow-hidden space overflow-hidden" id="blog-sec">
        <div class="container">
            <div class="mb-30 text-center text-md-start">
                <div class="row align-items-center justify-content-between">
                    <div class="col-md-7">
                        <div class="title-area mb-md-0"><span class="sub-title">About Us Restaurant</span>
                            <h2 class="sec-title">News & Articles From Yatrakosh</h2>
                        </div>
                    </div>
                    <div class="col-md-auto"><a href="{{ url('blog') }}" class="th-btn style4 th-icon">See More Articles</a>
                    </div>
                </div>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider has-shadow" id="blogSlider1"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"}}}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="blog-box th-ani">
                                <div class="blog-img global-img"><img src="{{ asset('front/assets/img/blog/blog_1_1.jpg') }}"
                                        alt="blog image"></div>
                                <div class="blog-box_content">
                                    <div class="blog-meta"><a class="author" href="{{ url('blog') }}">July 05 2024</a> <a
                                            href="{{ url('blog') }}">6 min read</a></div>
                                    <h3 class="box-title"><a href="{{ url('blog-details') }}">10 Reason why you should visit New
                                            Jersy</a></h3><a href="{{ url('blog-details') }}" class="th-btn style4 th-icon">Read
                                        More</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="blog-box th-ani">
                                <div class="blog-img global-img"><img src="{{ asset('front/assets/img/blog/blog_1_2.jpg') }}"
                                        alt="blog image"></div>
                                <div class="blog-box_content">
                                    <div class="blog-meta"><a class="author" href="{{ url('blog') }}">July 06 2024</a> <a
                                            href="{{ url('blog') }}">7 min read</a></div>
                                    <h3 class="box-title"><a href="{{ url('blog-details') }}">The best time to visit japan &
                                            enjoy the cherry blossoms</a></h3><a href="{{ url('blog-details') }}"
                                        class="th-btn style4 th-icon">Read More</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="blog-box th-ani">
                                <div class="blog-img global-img"><img src="{{ asset('front/assets/img/blog/blog_1_3.jpg') }}"
                                        alt="blog image"></div>
                                <div class="blog-box_content">
                                    <div class="blog-meta"><a class="author" href="{{ url('blog') }}">July 07 2024</a> <a
                                            href="{{ url('blog') }}">8 min read</a></div>
                                    <h3 class="box-title"><a href="{{ url('blog-details') }}">The 7 amazing destinations for
                                            adventure seekers</a></h3><a href="{{ url('blog-details') }}"
                                        class="th-btn style4 th-icon">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-mockup shape1 d-none d-xxl-block" data-bottom="20%" data-left="-17%"><img
                    src="{{ asset('front/assets/img/shape/shape_1.png') }}" alt="shape"></div>
            <div class="shape-mockup shape2 d-none d-xl-block" data-bottom="5%" data-left="-17%"><img
                    src="{{ asset('front/assets/img/shape/shape_2.png') }}" alt="shape"></div>
            <div class="shape-mockup shape3 d-none d-xxl-block" data-bottom="12%" data-left="-10%"><img
                    src="{{ asset('front/assets/img/shape/shape_3.png') }}" alt="shape"></div>
        </div>
    </section>

@endsection