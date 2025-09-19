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
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="card auth-card border-0 overflow-hidden">
                        <div class="row g-0">
                            <!-- Left Side - Image/Info -->
                            <div class="col-lg-5 d-none d-lg-flex auth-image">
                               <div class="text-center text-lg-start">
                                    <h2 class="text-white mb-4">Welcome to QuickHome Services</h2>
                                    <p class="text-white-50 mb-4">Join thousands of happy customers who trust us for reliable and professional home services.</p>
                                    <ul class="list-unstyled text-white-50">
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> Book top-rated professionals easily</li>
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> Transparent pricing with no hidden costs</li>
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> On-time service guaranteed</li>
                                        <li class="mb-2"><i class="fas fa-check-circle me-2 text-white"></i> 24/7 customer support</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Right Side - Forms -->
                            <div class="col-lg-7 bg-white">
                                <div class="auth-form">
                                    <div id="authForms">
                                        <!-- Login Form (default visible) -->
                                        <div id="login-form" class="collapse  @if(request('form') != 'register') show @endif" data-bs-parent="#authForms">
                                            <h3 class="mb-4">Login</h3>
                                            <form id="loginUserForm" action="{{route('client.login.user')}}" method="post">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="loginEmail" class="form-label">Email Address</label>
                                                    <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Enter your email">
                                                    <div class="text-danger mb-2 error" id="error-email"></div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="loginPassword" class="form-label">Password</label>
                                                    <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter your password" >
                                                    <div class="text-danger mb-2 error" id="error-password"></div>
                                                </div>
                                                
                                                <div class="form-toggle text-start pb-2">
                                                    <a href="{{route('client.forgot-password')}}">Forgot password?</a>
                                                </div>
                                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 login-form-button">Login</button>
                                            </form>
                                            <div class="form-toggle">
                                                Don't have an account?
                                                <a href="#" data-bs-toggle="collapse" data-bs-target="#registerForm">Register</a>
                                            </div>
                                        </div>
    
    
                                        <!-- Register Form -->
                                        <div id="registerForm" class="collapse  @if(request('form') == 'register') show @endif" data-bs-parent="#authForms">
                                            <div id="register-user">
                                                <h3 class="mb-4">Create Account</h3>
                                                <form id="registerUserForm" action="{{route('client.register.user')}}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="type" value="user">
                                                    <div class="mb-3">
                                                    <label for="name" class="form-label">Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" placeholder="name">
                                                    <div class="text-danger mb-2 error" id="error-name"></div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="registerEmail" class="form-label">Email Address</label>
                                                    <input type="email" class="form-control" id="registerEmail" name="email" placeholder="Enter your email">
                                                    <div class="text-danger mb-2 error" id="error-email"></div>
                                                </div>
            
                                                <div class="mb-3">
                                                    <label for="registerphone" class="form-label">Phone Number</label>
                                                    <input type="text" class="form-control" id="registerphone" name="phone" placeholder="Enter your phone number">
                                                    <div class="text-danger mb-2 error" id="error-phone"></div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="registerPassword" class="form-label">Password</label>
                                                    <input type="password" class="form-control" id="registerPassword" name="password" placeholder="Create a password">
                                                    <div class="text-danger mb-2 error" id="error-password"></div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                                    <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" placeholder="Confirm your password">
                                                    <div class="text-danger mb-2 error" id="error-password_confirmation"></div>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill register-form-button">Create Account</button>
                                                </form>
                                                <div class="form-toggle">
                                                    Already have an account?
                                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#login-form">Login</a>
                                                </div>
                                            </div>
                                        </div>
    
                                        {{-- Verifying Otp --}}
                                        <div id="otp-form" class="collapse show d-none" data-bs-parent="#authForms">
                                            <h3 class="mb-4">Verifying Otp</h3>
                                            <form action="{{route('client.verify-otp')}}" method="post">
                                                @csrf
                                                <input type="hidden" name="token" value="">
                                                <div class="text-danger mb-2 error" id="error-token"></div>
                                                <div class="mb-3">
                                                    <label for="otp" class="form-label">OTP</label>
                                                    <input type="number" class="form-control" name="otp" placeholder="OTP">
                                                    <div class="text-danger mb-2 error" id="error-otp"></div>
                                                </div>
                                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill otp-form-button">Submit</button>
                                                <div class="form-toggle">
                                                    <a href="{{route('client.login')}}">Back to login</a>
                                                </div>
                                            </form>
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

@section('script')
    <script src="{{asset('client/js/login.js')}}"></script>
@endsection