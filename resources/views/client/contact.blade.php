@extends('layouts.client')

@section('title') Contact Us | Book or Enquire About Home Services @endsection

@section('meta_keywords', 'Contact Home Services, Customer Support, Book Service, Enquire Home Services, Local Services Help')

@section('description')Get in touch with our support team for bookings, queries, or assistance. We’re here to help you with all your home service needs.@endsection

@section('style')@endsection

@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Contact Us</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{route('client.home')}}">Home</a></li>
                <li class="breadcrumb-item active text-primary">Contact</li>
            </ol>    
        </div>
    </div>
    <!-- Header End -->
    <!-- Contact Start -->
    <div class="container-fluid contact bg-light py-5">
        <div class="container">
            <div class="text-start mx-auto wow fadeInUp" data-wow-delay="0.2s">
                <h4 class="text-primary">Contact Us</h4>
                <h1 class="display-4 mb-4 fs-1">We Provide Best Services</h1>
            </div>
            <div class="row g-3">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.4s">
                    <div>
                        <form action="{{route('client.contact.save')}}" method="POST">
                            @csrf
                            <input type="hidden" name="recaptcha" id="recaptcha">
                            @error('recaptcha')
                                <div class="error text-danger">{{ $message }}</div>
                            @enderror
                            <div class="row g-3">
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="name" name="name" placeholder="Your Name">
                                        <label for="name">Your Name</label>
                                    </div>
                                    <div class="help-block with-errors text-danger">
                                        @error('name') {{ $message }} @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-0" id="email" name="email" placeholder="Your Email">
                                        <label for="email">Your Email</label>
                                    </div>
                                    <div class="help-block with-errors text-danger">
                                        @error('email') {{ $message }} @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="phone" class="form-control border-0" id="phone" name="phone" placeholder="Phone">
                                        <label for="phone">Your Phone</label>
                                    </div>
                                    <div class="help-block with-errors text-danger">
                                        @error('phone') {{ $message }} @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="city" class="form-control border-0" id="city" name="city" placeholder="City">
                                        <label for="city">Your City</label>
                                    </div>
                                    <div class="help-block with-errors text-danger">
                                        @error('city') {{ $message }} @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" name="subject" id="subject" placeholder="Subject">
                                        <label for="subject">Subject</label>
                                    </div>
                                    <div class="help-block with-errors text-danger">
                                        @error('subject') {{ $message }} @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-0" placeholder="Leave a message here" id="message" name="message" style="height: 120px"></textarea>
                                        <label for="message">Message</label>
                                    </div>
                                    <div class="help-block with-errors text-danger">
                                        @error('message') {{ $message }} @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="d-flex flex-column justify-content-center">

                        <div class="border-2 border rounded-3 p-4 mb-4">
                            <h2 class="mb-2">Still Facing Issues?</h2>
                            <p>If you've already tried chatting with us and are not satisfied with the resolution, please email us at <a href="mailto:{{$settings->email ?? ''}}" class="text-primary fw-semibold">{{$settings->email ?? ''}}</a>. We’ll get back to you within 24-48 hours.</p>
                        </div>

                        <div class="border-2 border rounded-3 p-4 mb-4">
                            <h2 class="mb-2">Need Immediate Help?</h2>
                            <p>For urgent assistance regarding your bookings, please log in and visit our Help Center. Our chat support team is ready to assist you instantly.</p>
                            <p>For immediate assistance, you can reach us directly at:</p>
                            <p class="fs-5 fw-bold mb-0">
                                <a href="tel:{{$settings->contact_no}}" class="text-primary">{{$settings->contact_no}}</a>
                            </p>
                        </div>

                        <div class="border-2 border rounded-3 p-4 mb-4">
                            <h2 class="mb-2">Visit Our Office</h2>
                            <p>{{$settings->address ?? Rajkot}}</p>
                            {{-- <p class="mb-0">
                                <a href="https://maps.google.com" target="_blank" class="text-primary fw-semibold">
                                    View on Map
                                </a>
                            </p> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection

@section('script')
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.v3-recaptcha-site-key') }}"></script>
	<script>
		grecaptcha.ready(function() {
            grecaptcha.execute('{{ config('services.recaptcha.v3-recaptcha-site-key') }}', {action: 'submit'}).then(function(token) {
                if (token) {
                    document.getElementById('recaptcha').value = token;
                }
            });
        });
		$(document).ready(function() {
			var message = "{{ !empty(Session::has('message')) ? Session::get('message') : ''}}";
			if(message) {
				Swal.fire({
				text: message,
				icon: "success"
				});
			}
		});
	</script>
@endsection