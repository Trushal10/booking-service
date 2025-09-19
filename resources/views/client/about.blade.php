@extends('layouts.client')

@section('title') About Us | Your Trusted Home Service Provider @endsection

@section('meta_keywords', 'About Us, Home Services Company, Trusted Service Provider, Professional Team, Local Home Services')

@section('description')Learn about our mission to deliver top-quality home services with a professional team dedicated to making your life easier and your home better.@endsection

@section('style')@endsection

@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">About Us</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{route('client.home')}}">Home</a></li>
                <li class="breadcrumb-item active text-primary">About</li>
            </ol>    
        </div>
    </div>
    <!-- Header End -->
    <!-- About Start -->
    <div class="container-fluid bg-light about py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-item-content bg-white rounded p-lg-5 p-3 h-100">
                        <h4 class="text-primary">About Our Company</h4>
                        <h1 class="display-4 fs-1">Complete Home Services You Can Trust</h1>
                        <p>We specialize in solar installations, AC solutions, and expert welding services, helping you power, cool, and protect your home with ease. Our skilled team delivers reliable and affordable services tailored to your needs.</p>
                        <p>From energy savings to home comfort and custom metalwork, we focus on quality workmanship and customer satisfaction in every project.</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Save energy and cut costs with our solar systems.</p>
                        <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>Stay cool year-round with professional AC services.</p>
                        <p class="text-dark mb-4"><i class="fa fa-check text-primary me-3"></i>Quality welding for repairs and structural strength.</p>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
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

    <!-- Service Start -->
    @if(!empty($categories) && $categories->count() > 0)
    <div class="container-fluid service py-5">
        <div class="container">
            <div class="text-start mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s">
                <h4 class="text-primary">Our Popular Services</h4>
                <h1 class="display-4 fs-1">Explore Our Home Solutions</h1>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($categories as $category)
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="service-item">
                            <a href="{{route('client.service.detail',['slug' => $category->slug])}}">
                                <div class="service-img">
                                    <img src="{{!empty($category->image) ? asset('storage/category/'.$category->image) :  asset('client/img/default.webp') }}" class="img-fluid rounded-top w-100" alt="{{$category->name}}">
                                <div class="service-icon p-3">
                                        <i class="icon-wrapper">
                                            <img src="{{ !empty($category->icon_img) ? asset('storage/category/'.$category->icon_img) :  asset('client/img/default.webp') }}" alt="{{$category->name}} icon" class="img-fluid">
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
        </div>
    </div>
    @endif
    <!-- Service End -->
@endsection

@section('script')@endsection