@extends('layouts.client')

@section('content')
    <!-- Auth Section Start -->
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-12">
                    <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s">
                        <h4 class="text-primary">Account Access</h4>
                        <h1 class="display-6 mb-4">Login or Create an Account</h1>
                        <p class="mb-0">Manage your insurance policies and get personalized services</p>
                    </div>
                </div>
                
                <!-- Auth Card -->
                <div class="col-lg-10 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="card auth-card border-0 overflow-hidden">
                        <div class="row g-0">
                            <!-- Left Side - Image/Info -->
                            <div class="col-lg-5 d-none d-lg-flex auth-image">
                                <div class="text-center text-lg-start">
                                    <h2 class="text-white mb-4">Welcome to LifeSure</h2>
                                    <p class="text-white-50 mb-4">Join thousands of satisfied customers who trust us with their insurance needs.</p>
                                    <ul class="list-unstyled text-white-50">
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> Manage all your policies in one place</li>
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> Get instant quotes and claims</li>
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> 24/7 customer support</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Right Side - Forms -->
                            <div class="col-lg-7 bg-white">
                                <div class="auth-form">
                                    <div>
                                        <!-- Forgot Password Form -->
                                        <div id="forgotPasswordForm">
                                            <h3 class="mb-4">Reset Password</h3>
                                            <form action="{{route('client.forgot-password')}}" method="POST">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Email</label>
                                                    <input type="email" class="form-control py-2" name="email" placeholder="Email">
                                                    <div class="text-danger mb-2 error" id="error-email"></div>
                                                </div>
                                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 login-form-button">Submit</button>
                                            </form>
                                            <div class="form-toggle">
                                                <a href="{{route('client.login')}}">Back to login</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Auth Section End -->
@endsection

@section('script')@endsection