@extends('layouts.client')

@section('title') {{$category->name ?? 'Home'}} | Expert {{$category->name ?? 'Home'}} Solutions Near You @endsection

@section('keywords')
    {{ $category->name ?? 'Home Services' }}, Affordable {{ $category->name ?? 'Home Services' }}, Professional {{ $category->name ?? 'Home Services' }}, Expert {{ $category->name ?? 'Home Services' }}, Best {{ $category->name ?? 'Home Services' }}, {{ $category->name ?? 'Home Services' }} Near Me, Book {{ $category->name ?? 'Home Services' }}, Trusted {{ $category->name ?? 'Home Services' }} Providers
@endsection

@section('description')Detailed information about our {{$category->name ?? 'Home'}}. Get professional, fast, and affordable {{$category->name ?? 'Home'}} services from trusted experts in your area.@endsection

@section('style')
<style>
    .img-fluid{
        height: 70%;
    }
</style>
@endsection

@section('content')
    <!-- Service Start -->
    <div class="container-fluid service py-5">
        <div class="container">
            @if(!empty($category))
            <div class="row">
                <!-- Left Column (Services) - Moves to top on mobile -->
                <div class="col-12 col-lg-4 order-2 order-lg-1 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <h1 class="h3">{{$category->name}}</h1>
                    <h6 class="mb-3 fs-normal">Explore professional {{ strtolower($category->name) }} services tailored for your needs.</h6>
                    @if(!empty($category->services && $category->services->count() > 0))
                    <div class="border border-2 rounded-3 p-3 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="row g-3">
                            @foreach ($category->services as $service)
                                <div class="col-6 col-sm-4 col-lg-6 col-xl-4 text-center">
                                    <span class="add-to-cart" data-service-id="{{$service['id']}}" data-url="{{route('client.addToCart')}}">
                                        <img src="{{!empty($service->image) ? asset('storage/service/'.$service->image ) :  asset('client/img/default.webp')}}" class="img-fluid rounded-2" alt="{{$service->name}}">
                                        <p class="small mt-1 text-dark lh-1">{{$service->name}}</p>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="border border-2 rounded-3 p-3 mt-3 wow fadeInUp" data-wow-delay="0.3s">
                        <h3>Our Promise</h3>
                        <ul>
                            <li>Trained and Verified Professionals</li>
                            <li>High-Quality Home Services</li>
                            <li>On-Time Service Guarantee</li>
                            <li>Transparent Pricing</li>
                            <li>Customer Satisfaction First</li>
                        </ul>
                    </div>

                    <div class="border border-2 rounded-3 p-3 mt-3 wow fadeInUp" data-wow-delay="0.2s">
                        <h3>Ready to Book?</h3>
                        <p>Secure your expert home service in just a few clicks. Trusted professionals at your doorstep.</p>
                        <a class="btn btn-primary rounded-pill py-2 px-4 mt-4" href="{{ route('client.checkout') }}">Proceed to Checkout</a>
                    </div>
                </div>
    
                <!-- Right Column (Content) - Moves to bottom on mobile -->
                <div class="col-12 col-lg-8 order-1 order-lg-2 mb-4 service-left-box wow fadeInUp" data-wow-delay="0.1s">
                    @if(!empty($category->image))
                        <img src="{{asset('storage/category/'.$category->image )}}" class="service-img rounded-3 w-100" alt="{{$category->name}}">
                    @endif
                    <div class="border border-2 rounded-3 p-3 mt-3 wow fadeInUp" data-wow-delay="0.2s">
                        <h1>{{$category->name}}</h1>
                        <div class="rating fs-6">
                            <span class="star text-danger fs-5">★</span>
                            <span class="rating-text text-dark">4/5 based on 24 ratings</span>
                        </div>
                        {{$category->description}}
                        
                        <!-- Cards - Responsive with consistent sizing -->
                        @if(!empty($category->services))
                            <div class="row gy-3 mt-2">
                                @foreach ($category->services as $service)
                                <div class="col-12 wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="card shadow-sm h-100 uniform-card">
                                            <div class="d-flex flex-column flex-sm-row align-items-center p-2 h-100">
                                                <div class="flex-shrink-0 me-sm-3 mb-2 mb-sm-0 uniform-card-img">
                                                    <img src="{{!empty($service->image) ? asset('storage/service/'.$service->image ) :  asset('client/img/default.webp')}}" class="w-100 h-100 rounded-2 object-fit-cover" alt="{{$service->name}}">
                                                </div>
                                                
                                                <div class="flex-grow-1 me-sm-3 text-center text-sm-start uniform-card-content">
                                                    <h5 class="card-title mb-1">{{$service->name}}</h5>
                                                    <span class="star text-danger fs-5">★</span>
                                                    <span class="rating-text text-dark">4/5 based on 24 ratings</span>
                                                    <p class="card-text mb-2 uniform-card-desc">{{ $service->summary }}</p>

                                                    <div class="mb-2">
                                                        <span class="card-text text-dark fw-bold">
                                                            {{ !empty($service->price) ? '₹' . $service->price : '' }}
                                                        </span>
                                                        <span class="text-decoration-line-through">
                                                            {{ !empty($service->compare_price) ? '₹' . $service->compare_price : '' }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="flex-shrink-0 mt-2 mt-sm-0">
                                                    <button type="button" class="btn btn-primary rounded-pill px-3 py-2 add-to-cart" data-service-id="{{$service['id']}}" data-url="{{route('client.addToCart')}}">Book Now</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
         </div>
    </div>
    <!-- Service End -->
@endsection

@section('script')@endsection