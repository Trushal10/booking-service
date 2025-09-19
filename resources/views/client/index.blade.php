@extends('layouts.client')

@section('title') Best Home Services Near You | Professional House Care Experts @endsection

@section('meta_keywords', 'Home Services, Affordable Cleaning, Plumbing, Electrical Repairs, Local Home Service Experts, Trusted Providers Near Me')

@section('description')Discover reliable home services including cleaning, repairs, and maintenance. Trusted professionals, affordable pricing, and quality service – book now.@endsection

@section('style')@endsection

@section('content')
    <!-- hero section -->
    <div class="header-carousel-container position-relative">
        <!-- Carousel - Below search overlay -->
        <div class="header-carousel owl-carousel">
            <div class="header-carousel-item bg-primary">
                <div class="carousel-caption">
                    <div class="col-lg-12 h-100 container">
                        <div class="row align-items-center">
                            <div class="col-lg-7 animated fadeInRight">
                                <div class="text-sm-center hero-content text-lg-start">
                                    <h4 class="text-white text-uppercase fw-bold mb-lg-4">Welcome To Home Services</h4>
                                    <h1 class="display-1 text-white mb-lg-4">Reliable Home Solutions</h1>
                                    <p class="mb-lg-5 fs-5">From cooling systems to solar power, plumbing repairs to full construction projects – we deliver trusted, affordable, and professional services for every corner of your home. Explore our 3 core service areas and let our experts handle the rest.</p>
                                </div>
                            </div>
                            <div class="col-lg-5 animated fadeInLeft">
                                <div class="carousel-img">
                                    <img src="{{asset('client/img/hero-2.webp')}}" class="img-fluid w-100" alt="hero image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-carousel-item bg-primary">
                <div class="carousel-caption">
                    <div class="col-lg-12 h-100 container">
                        <div class="row align-items-center">
                            <div class="col-lg-7 animated fadeInRight">
                                <div class="text-sm-center hero-content text-lg-start">
                                    <h4 class="text-white text-uppercase fw-bold mb-lg-4">Financial Security</h4>
                                    <h1 class="display-1 text-white mb-lg-4">Solar Solutions for Your Home</h1>
                                    <p class="mb-lg-5 fs-5">Power your home with clean, affordable energy. From solar panel installation to maintenance and upgrades, we provide trusted, professional solar services designed to help you save more and live sustainably.</p>
                                </div>
                            </div>
                            <div class="col-lg-5 animated fadeInLeft">
                                <div class="carousel-img">
                                    <img src="{{asset('client/img/hero-5.webp')}}" class="img-fluid w-100" alt="hero-2 image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="search-overlay d-flex gap-3 py-4 px-4 shadow">
                <!-- Coverage Type -->
                <h2 class="w-100 p-0">Search Home Services by City or Location</h2>

                <!-- Categories Dropdown -->
                <div class="dropdown position-relative md:w-100">
                    <i class="fas fa-tools position-absolute top-50 start-0 translate-middle-y ms-3 text-primary"></i>
                    <input type="text" class="form-control dropdown-toggle py-3 ps-5 main-input" placeholder="Search Our services..." autocomplete="off">
                    <ul class="dropdown-menu w-100 px-2">
                        <li><input type="text" class="form-control search-input" data-target=".category-item" placeholder="Search services..."></li>
                        <li><hr class="dropdown-divider"></li>
                        @foreach ($categories as $category)
                            <li><a class="dropdown-item category-item" href="#">{{$category->name}}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Cities Dropdown -->
                <div class="dropdown position-relative">
                    <i class="fas fa-map-marker-alt position-absolute top-50 start-0 translate-middle-y ms-3 text-primary me-5"></i>
                    <input type="text" class="form-control dropdown-toggle py-3 ps-5 main-input" placeholder="Search your near city..." autocomplete="off">
                    <ul class="dropdown-menu w-100  px-2">
                        <li><input type="text" class="form-control search-input" data-target=".city-item" placeholder="Search city..."></li>
                        <li><hr class="dropdown-divider"></li>
                        @foreach ($cities as $city)
                            <li><a class="dropdown-item city-item" href="#">{{$city->name}}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <!-- Search Overlay - Fixed position at top -->
    </div>
    <!-- End hero section -->

    <!-- Service Start -->
    <div class="container-fluid service py-5">
        <div class="container">
            @if(!empty($categories) && $categories->count() > 0)
            <div class="row justify-content-between align-items-center text-center text-md-start mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="col-12 col-md-8 mb-3 mb-md-0">
                        <h4 class="text-primary">Our Services</h4>
                        <h1 class="display-5 fw-bold">We Provide Best Services</h1>
                    </div>
                    <div class="col-12 col-md-4 text-center text-md-end pt-2 pt-md-4">
                        <a class="btn btn-outline-primary rounded-pill" href="{{route('client.services')}}">
                            See All Services
                        </a>
                    </div>
                </div>
            <div class="row g-4 justify-content-center">
                @foreach ($categories->slice(0, 4) as $category)
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="service-item">
                            <a href="{{route('client.service.detail',['slug' => $category->slug])}}">
                                <div class="service-img">
                                    <img src="{{!empty($category->image) ? asset('storage/category/'.$category->image) : asset('client/img/default.webp') }}" class="img-fluid rounded-top w-100" alt="{{$category->name}}">
                                    <div class="service-icon p-3">
                                        <i class="icon-wrapper">
                                            <img src="{{ !empty($category->icon_img) ? asset('storage/category/'.$category->icon_img) : asset('client/img/default.webp') }}" alt="{{$category->name}} icon" class="img-fluid">
                                        </i>
                                    </div>
                                </div>
                                <div class="service-content p-4">
                                    <div class="service-content-inner">
                                        <span class="d-inline-block h4 mb-4">{{$category->name}}</span>
                                    </div>
                                </div>
                            </a>
                        </div> 
                    </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    <!-- Service End -->

    <!-- About Start -->
   <div class="container-fluid bg-light about py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="about-item-content bg-white rounded p-lg-5 p-3 h-100">
                        <h4 class="text-primary">About Our Company</h4>
                        <h1 class="display-4 fs-1">Complete Home Services You Can Trust</h1>
                        <p>We specialize in solar installations, AC solutions, and expert welding services, helping you power, cool, and protect your home with ease. Our skilled team delivers reliable and affordable services tailored to your needs.</p>
                        <p>From energy savings to home comfort and custom metalwork, we focus on quality workmanship and customer satisfaction in every project.</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Save energy and cut costs with our solar systems.</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Stay cool year-round with professional AC services.</p>
                        <p class="text-dark mb-4"><i class="fa fa-check text-primary me-3"></i>Quality welding for repairs and structural strength.</p>
                        <a class="btn btn-primary rounded-pill py-lg-3 px-lg-5" href="{{route('client.about')}}">More Information</a>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="bg-white rounded p-lg-5 p-3 h-100">
                        <div class="row g-4 justify-content-center">
                            <div class="col-12">
                                <div class="rounded bg-light">
                                    <img src="{{asset('client/img/hero-2.webp')}}" class="img-fluid rounded w-100" alt="about">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">250</span>
                                        <span class="h1 fw-bold text-primary">+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Solar Projects Completed</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">180</span>
                                        <span class="h1 fw-bold text-primary">+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">AC Installations</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">320</span>
                                        <span class="h1 fw-bold text-primary">+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Welding Jobs Completed</h4>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="counter-item bg-light rounded p-3 h-100">
                                    <div class="counter-counting">
                                        <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">500</span>
                                        <span class="h1 fw-bold text-primary">+</span>
                                    </div>
                                    <h4 class="mb-0 text-dark">Happy Customers</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    {{-- all category services --}}
    @if(!empty($categories))
        @foreach ($categories as $category)
        <!-- Sub-Services Start -->
        @if(!empty($category->services) && $category->services->count() > 0)
        <div class="container-fluid blog py-5">
            <div class="container">
                <div class="row justify-content-between align-items-center text-center text-md-start mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="col-12 col-md-8 mb-3 mb-md-0">
                        <h4 class="text-primary">Our Services</h4>
                        <h1 class="display-5 fw-bold">{{$category->name}}</h1>
                        <p>{{$category->summary}}</p>
                    </div>
                    <div class="col-12 col-md-4 text-center text-md-end pt-2 pt-md-4">
                        <a class="btn btn-outline-primary rounded-pill" href="{{route('client.service.detail',['slug' => $category->slug])}}">
                            See All
                        </a>
                    </div>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach ($category->services->slice(0, 4) as $service)
                    <div class="col-lg-6 col-xl-3  wow fadeInUp" data-wow-delay="0.2s">
                        <div class="blog-item border rounded h-100 shadow-sm">
                            <div class="blog-img">
                                <img src="{{!empty($service->image) ? asset('storage/service/'.$service->image) :  asset('client/img/default.webp') }}" class="img-fluid rounded-top w-100" alt="{{$service->name}}">
                            </div>
                            <div class="blog-content p-3">
                                <h2 class="p-0 fs-4">{{$service->name}}</h2>
                                <span class="star text-warning fs-5">★</span>
                                <span class="rating-text text-muted">4/5 based on 24 reviews</span>
                                <p class="mb-3 small">{{$service->summary}}</p>
                                <p class="mb-3 fw-bold">{{ !empty($service->price) ? '₹' . $service->price : '' }} 
                                    <span class="text-decoration-line-through fw-normal text-muted">{{ !empty($service->compare_price) ? '₹' . $service->compare_price : '' }} </span>
                                </p>
                                <button type="button" class="btn btn-primary rounded-pill px-3 py-2 text-white add-to-cart" data-service-id="{{$service['id']}}" data-url="{{route('client.addToCart')}}">Book Now</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        <!-- Sub-Services End -->
        @endforeach
    @endif
    {{-- End all category services --}}

    <!-- Testimonial Start -->
    <div class="container-fluid bg-light testimonial py-5">
        <div class="container">
            <div class="text-start mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s">
                <h4 class="text-primary">Testimonial</h4>
                <h1 class="display-4 fs-1">What Our Customers Are Saying</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">
                <div class="testimonial-item bg-light rounded">
                    <div class="row g-0">
                        <div class="col-4  col-lg-4 col-xl-3">
                            <div class="h-100">
                                <img src="{{asset('client/img/testimonial-1.jpg')}}" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
                            </div>
                        </div>
                        <div class="col-8 col-lg-8 col-xl-9">
                            <div class="d-flex flex-column my-auto text-start p-4">
                                <h4 class="text-dark mb-0">Client Name</h4>
                                <p class="mb-3">Profession</p>
                                <div class="d-flex text-primary mb-3">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam,
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded">
                    <div class="row g-0">
                        <div class="col-4  col-lg-4 col-xl-3">
                            <div class="h-100">
                                <img src="{{asset('client/img/testimonial-2.jpg')}}" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
                            </div>
                        </div>
                        <div class="col-8 col-lg-8 col-xl-9">
                            <div class="d-flex flex-column my-auto text-start p-4">
                                <h4 class="text-dark mb-0">Client Name</h4>
                                <p class="mb-3">Profession</p>
                                <div class="d-flex text-primary mb-3">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star text-body"></i>
                                </div>
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam,
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded">
                    <div class="row g-0">
                        <div class="col-4  col-lg-4 col-xl-3">
                            <div class="h-100">
                                <img src="{{asset('client/img/testimonial-3.jpg')}}" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
                            </div>
                        </div>
                        <div class="col-8 col-lg-8 col-xl-9">
                            <div class="d-flex flex-column my-auto text-start p-4">
                                <h4 class="text-dark mb-0">Client Name</h4>
                                <p class="mb-3">Profession</p>
                                <div class="d-flex text-primary mb-3">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star text-body"></i>
                                    <i class="fas fa-star text-body"></i>
                                </div>
                                <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam,
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
@endsection

@section('script')
<script>
    $(document).ready(function() {

        $('.search-input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            var targetClass = $(this).data('target');
            
            $(targetClass).each(function() {
                var text = $(this).text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $('.dropdown').on('click', '.dropdown-item', function() {
            var selectedText = $(this).text();
            var parentDropdown = $(this).closest('.dropdown');
            parentDropdown.find('.main-input').val(selectedText);

            parentDropdown.find('.dropdown-menu').removeClass('show');
        });

        // Force dropdown open on input focus
        $('.main-input').on('focus', function () {
            var input = $(this);
            var dropdownMenu = input.siblings('.dropdown-menu');
            dropdownMenu.addClass('show');
        });

        // Close dropdown when clicking outside
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.dropdown').length) {
                $('.dropdown-menu').removeClass('show');
            }
        });

    });
</script>
@endsection