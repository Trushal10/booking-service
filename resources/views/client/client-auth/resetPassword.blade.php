@extends('layouts.client')

@section('content')
    <!-- Auth Section Start -->
    <div class="container-fluid py-5 bg-light">
        <dvi class="container">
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
                                            <form action="{{route('client.reset-pasword')}}" method="Post">
                                                @csrf
                                                @method('put')
                                                <input type="hidden" id="token" name="token" value="{{ $token }}">
                                                <div class="mb-3">
                                                    <label for="otp" class="form-label">OTP*</label>
                                                    <input type="text" class="form-control" placeholder="OPT*" name="otp" value="{{old('otp')}}">
                                                    @error ('otp')
                                                        <div class="text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">Password</label>
                                                    <input type="password" class="form-control"  placeholder="Password*" name="password" id="password">
                                                    @error ('password')
                                                        <div class="text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                                    <input type="password" class="form-control"  placeholder="Confirm Password*" name="password_confirmation" id="password_confirmation">
                                                    @error ('password_confirmation')
                                                        <div class="text-danger">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                 <div class="d-flex justify-content-between py-1">
                                                    <div class="d-flex">
                                                        OTP is Expired after: - 
                                                         <div id="timer-display"></div>
                                                    </div>
                                                    <a id="send-otp" class="float-end">
                                                        <span class="text text-button">Send New OTP</span>
                                                    </a>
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
        </dvi>
    </div>
    <!-- Auth Section End -->
@endsection

@section('script')
<script>
        $(document).ready(function () {
            timer();
            
            $('#send-otp').on('click', function() {
                let url = '{{route("client.send-otp")}}';

                let data = {
                    'token': '{{request('token')}}',
                }
                $.ajax({
                    url: url,
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: data,
                    success: function(response) {
                        console.log(response);
                        if(response.success){
                            showSweetAlert('success', response.success);
                        }
                        timer();
                    },
                    error: function(error) {
                        if(error.responseJSON.error){
                            showSweetAlert('error', error.responseJSON.error);
                            return false;
                        }
                        console.log(error);
                    }
                });
            })
        })

        function timer() {
            let time = 300; // 300sec | 5 minutes
            const $display = $('#timer-display')
            const $button = $('#send-otp').hide();

            const updateDisplay = () => {
                const minutes = Math.floor(time / 60), seconds = time % 60;
                $display.text(`${minutes}:${seconds.toString().padStart(2, '0')}`);
            };

            updateDisplay();

            const timer = setInterval(() => {
                if (--time <= 0) {
                    clearInterval(timer);
                    $button.show().prop('disabled', false);
                }
                updateDisplay();
            }, 1000);
        }
    </script>
@endsection