@extends('layouts.client')

@section('title') Checkout | Secure Your Home Service Booking Today @endsection

@section('description')Complete your home service booking with our secure and easy checkout. Get professional help delivered to your doorstep.@endsection

@section('style')@endsection

@section('content')
@php
    use App\Models\Booking;
@endphp
    <!-- Checkout Start -->
    <div class="container-fluid service py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-12">
                    <div class="text-start mx-auto wow fadeInLeft" data-wow-delay="0.2s">
                        <h4 class="text-primary">Confirm Your Services</h4>
                        <h1 class="display-4 mb-4 fs-1">Pending Payment Information</h1>
                        <p>Secure your booking by completing the payment process.</p>
                    </div>

                </div>
                <!-- Left Column - Order Summary -->
               <div class="col-12 col-lg-7 mb-4 wow fadeInLeft" data-wow-delay="0.2s">
                    @if(!empty($carts) && count($carts) > 0)
                        <div class="card border-0 shadow-sm rounded-3 h-100">
                            <div class="card-body p-4">
                                <h3 class="card-title mb-4">Your Service Cart</h3>

                                <div class="table-responsive">
                                    <table class="table" id="servicesTable">
                                        <thead>
                                            <tr>
                                                <th scope="col">Selected Service</th>
                                                <th scope="col" class="text-end">Price</th>
                                                <th scope="col" width="40px"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- Cart items will be loaded here dynamically --}}
                                        </tbody>
                                        <tfoot class="border-top">
                                            <tr>
                                                <th>Subtotal</th>
                                                <td class="text-end" id="subtotal">₹0</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th>Tax (10%)</th>
                                                <td class="text-end" id="tax">₹0</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td class="text-end fw-bold" id="total">₹0</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="border border-2 rounded-3 p-3 mt-3 wow fadeInUp" data-wow-delay="0.2s">
                            <h3>Your Service Cart is Empty</h3>
                            <p class="mb-3">No worries! Find trusted home services and make your life easier. Your perfect service is just a click away.</p>
                            <a class="btn btn-primary rounded-pill py-2 px-4 mt-4" href="{{ route('client.services') }}">Browse Services</a>
                        </div>
                    @endif
                </div>

                @if (auth('web')->check())
                    <!-- Right Column - Payment & Info -->
                    <div class=" col-lg-5 mb-4 wow fadeInRight" data-wow-delay="0.2s">
                        <form >
                            <div class="accordion" id="checkoutAccordion">

                                <!-- Address Selection -->
                                <div class="accordion-item rounded-3 shadow-sm mb-3">
                                    <h2 class="accordion-header" id="headingAddress">
                                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAddress" aria-expanded="true" aria-controls="collapseAddress">
                                            1. Select Address
                                        </button>
                                    </h2>
                                    <div id="collapseAddress" class="accordion-collapse collapse show" aria-labelledby="headingAddress" data-bs-parent="#checkoutAccordion">
                                        <div class="accordion-body">
                                            @foreach ($addresses as $address)
                                                <div class="d-flex align-items-center mb-2">
                                                    <input type="radio" name="address" value="{{ $address['id'] }}" id="address-{{ $address['id'] }}" class="form-check-input me-2" checked>
                                                    <label class="form-check-label" for="address-{{ $address['id'] }}">
                                                        {{ $address['name'] }}, {{ $address['city'] }}, {{ $address['state'] }} - {{ $address['pincode'] }}
                                                    </label>
                                                    <button type="button" class="btn btn-sm btn-link ms-auto text-decoration-none edit-address" data-bs-toggle="modal" data-bs-target=".loadModal" data-action="Edit Address" data-url="{{ route('client.userAddress.edit', ['address' => $address->id, 'modal' => 'yes']) }}">
                                                        Edit
                                                    </button>
                                                </div>
                                            @endforeach
                                            <div class="d-flex align-items-center mt-3" data-action="Add New Address" data-bs-toggle="modal" data-url="{{ route('client.userAddress.create', ['modal' => 'yes']) }}" data-bs-target=".loadModal">
                                                <input type="radio" name="address" value="" id="new-address" class="form-check-input me-2">
                                                <label class="form-check-label" for="new-address" data-action="Add New Address" data-bs-toggle="modal" data-url="{{ route('client.userAddress.create', ['modal' => 'yes']) }}" data-bs-target=".loadModal">
                                                    Add New Address
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Date & Time Selection -->
                                <div class="accordion-item rounded-3 shadow-sm mb-3">
                                    <h2 class="accordion-header" id="headingDatetime">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDatetime" aria-expanded="false" aria-controls="collapseDatetime">
                                            2. Select Date & Time
                                        </button>
                                    </h2>
                                    <div id="collapseDatetime" class="accordion-collapse collapse show" aria-labelledby="headingDatetime" data-bs-parent="#checkoutAccordion">
                                        <div class="accordion-body">
                                            <div class="d-flex gap-2">
                                                <input type="date" name="date" class="form-control">
                                                <select name="slot" class="form-select">
                                                    <option value="">Select Slot</option>
                                                    @foreach (Booking::SCHEDULED_DATE as $key => $type)
                                                        <option value="{{ $key }}">{{ ucfirst($type) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Type -->
                                <div class="accordion-item rounded-3 shadow-sm mb-3">
                                    <h2 class="accordion-header" id="headingPaymentType">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePaymentType" aria-expanded="false" aria-controls="collapsePaymentType">
                                            3. Choose Payment Type
                                        </button>
                                    </h2>
                                    <div id="collapsePaymentType" class="accordion-collapse collapse show" aria-labelledby="headingPaymentType" data-bs-parent="#checkoutAccordion">
                                        <div class="accordion-body">
                                            <form action="">
                                                <div class="form-check">
                                                    <input type="radio" name="payment-method" value="cod" class="form-check-input" id="payment-cod">
                                                    <label for="payment-cod" class="form-check-label fs-5">Cash on Delivery (COD)</label>
                                                </div>
                                                <button type="submit" class="btn btn-primary w-100 py-3 mt-3 rounded-pill payment-form-button" data-url="{{route('client.order.save')}}">
                                                    Complete Payment (₹<span id="totalAmount">0</span>)
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Support -->
                        <div class="text-center mt-4">
                            <span>Need help?</span>
                            <a href="#" class="ms-2 text-decoration-none">Contact Support</a>
                        </div>
                    </div>
                @else
                    <div class="col-12 col-lg-5 mb-4 wow fadeInRight" data-wow-delay="0.2s">
                        <div class="card border-0 shadow-sm rounded-3 h-100">
                            <div class="card-body p-4">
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
                @endif
            </div>
        </div>
    </div>
    <!-- Service End -->
@endsection

@section('script')
<script type="text/javascript" src="{{asset('client/js/login.js')}}"></script>
<script>
    var services = @json($carts);
    $(document).ready(function() {
        renderServices(services);
        updateTotals();
        displayEditAddressButton();
        
        $(document).off('click', '.remove-from-cart').on('click', '.remove-from-cart', function(e) {
            const button = $(this);
            let url = $(button).data('url');
            let serviceId = $(button).data('service-id');
            let data = {
                _token: $('meta[name="csrf-token"]').attr('content'),
                serviceId: serviceId,
                method:'delete'
            }
            button.attr('disabled', 'disabled');

            $.ajax({
                url: url,
                method: 'post',
                dataType: 'json',
                data: data,
                success: function(response) {
                    if(response.success) {
                        button.removeAttr('disabled', 'disabled');
                        renderServices(response.carts);
                        updateTotals();
                        showSweetAlert('success', response.message);
                    }
                    button.removeAttr('disabled', 'disabled');
                },
                error: function(xhr, status, errors) {
                    console.log(xhr);
                    if(xhr.status == 422) {
                        showSweetAlert('error', xhr.responseJSON.message)
                    }
                    button.removeAttr('disabled', 'disabled');
                }
            });
        });
       
        $(document).on('click', '.payment-form-button', function(e) {
            e.preventDefault();
            const button = $(this);
            let url = button.data('url');
            let paymentMethod = button.closest('form').find('input[name="payment-method"]:checked').val();
            let addressId = $(document).find('input[name="address"]:checked').val();
            let date = $(document).find('input[name="date"]').val();
            let slot = $('select[name="slot"]').val();
            button.attr('disabled', true);
            $.ajax({
                url: url,
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    payment_method: paymentMethod,
                    address_id: addressId,
                    date: date,
                    slot: slot
                },
                success: function(response) {
                    console.log(response);
                    if(response.success) {
                        showSweetAlert('success', response.message);
                        button.attr('disabled', false);
                        setTimeout(() => {
                            window.location.href = response.redirectUrl;
                        }, 2000);
                    }
                    button.attr('disabled', false);
                },
                error: function(xhr, status) {
                    console.log(xhr);
                    button.attr('disabled', false);
                    if(xhr.status == 422) {
                        showSweetAlert('error', xhr.responseJSON.message);
                    } else if (xhr.status) {
                        showSweetAlert('error', xhr.responseJSON.message);
                    }
                }
            })
        })

        $(document).on('change', 'input[name="address"]', function(e) {
            displayEditAddressButton();
        })
    });

    function renderServices(services) {
        const $tbody = $('#servicesTable tbody');
        $tbody.empty();
        $('.total-item').text(services.length);
        services.forEach(service => {
            const defaultImg = service.image && service.image !== 'null' && service.image !== 'undefined' ? `/storage/service/${service.image}`  : '/client/img/default.webp';
            const row = `
                <tr data-id="${service.id}">
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="${defaultImg}" class="rounded-2 me-3"  width="60"  height="60" style="object-fit: cover;" alt="${service.name}">
                            <div>
                                <h6 class="mb-1">${service.name}</h6>
                            </div>
                        </div>
                    </td>
                    <td class="text-end">$${service.price}</td>
                    <td class="text-end">
                        <button class="btn btn-sm text-danger remove-from-cart" data-service-id="${service.id}" data-url="{{route('client.removeCartItem')}}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            $tbody.append(row);
        });
    }
   
    function updateTotals() {
        const subtotal = services.reduce((sum, service) => sum + parseFloat(service.price), 0);
        const tax = subtotal * 0.1;
        const total = subtotal + tax;

        $('#subtotal').text(`$${subtotal.toFixed(2)}`);
        $('#tax').text(`$${tax.toFixed(2)}`);
        $('#total').text(`$${total.toFixed(2)}`);
        $('#totalAmount').text(total.toFixed(2));

        $('#checkoutButton').prop('disabled', services.length === 0);
    }

    function displayEditAddressButton() {
        let checkedInput = $('input[name="address"]:checked');
        $(document).find('.edit-address').addClass('d-none');
        checkedInput.siblings('.edit-address').removeClass('d-none');
    }
</script>
@endsection