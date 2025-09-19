@extends('layouts.client')

@section('title') Our Home Services | Cleaning, Repairs & Maintenance Solutions @endsection

@section('meta_keywords', 'Our Services, House Cleaning, Repair Services, Plumbing, Electrical Work, Home Maintenance, Book Services Online')

@section('description')Explore our wide range of home services including cleaning, electrical, plumbing, repairs, and more. Quality solutions delivered by experts.@endsection

@section('style')@endsection

@section('content')
    <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Services</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="{{route('client.home')}}">Home</a></li>
                    <li class="breadcrumb-item active text-primary">Services</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->
    <!-- Service Start -->
    <div class="container-fluid service py-5">
        @if(!empty($categories) && $categories->count() > 0)
        <div class="container">
            <div class="text-start mx-auto wow fadeInUp" data-wow-delay="0.2s">
                <h4 class="text-primary">Our Services</h4>
                <h1 class="display-4 mb-4 fs-1">We Provide Best Services</h1>
            </div>
            <div class="row g-5 justify-content-center">
                <div class="row g-4 justify-content-center">
                    @foreach ($categories as $category)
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
            </div>
        </div>
        @endif
    </div>
    <!-- Service End -->
@endsection

@section('script')@endsection