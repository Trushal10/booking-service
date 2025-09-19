<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', $settings->name ?? 'Home Services') |</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords" content=" @yield('meta_keywords', 'Home Services, Professional Home Services, Affordable Home Services, Cleaning Services, Repair Services, Plumbing Services, Electrician Services, Trusted Service Providers, Best Home Services Near Me')">
    <meta name="description" content="@yield('description', 'Best Home Services Provider – Cleaning, repairs, maintenance, and professional household solutions near you. Book trusted home service experts today.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Inter:slnt,wght@-10..0,100..900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{asset('client/lib/animate/animate.min.css')}}"/>
    <link href="{{asset('client/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('client/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{asset('client/css/style.css')}}" rel="stylesheet">
    <link href="{{asset('client/css/custom.css')}}" rel="stylesheet">
    @yield('style')
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid topbar px-0 px-lg-4 bg-light py-2 d-none d-lg-block">
        <div class="container">
            <div class="row gx-0 align-items-center">
                <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                    <div class="d-flex flex-wrap">
                        <div class="border-end border-primary pe-3">
                            <span class="text-muted small"><i class="fas fa-map-marker-alt text-primary me-2"></i>{{ $settings->address ?? ''}}</span>
                        </div>
                        <div class="ps-3">
                            <a href="mailto:{{$settings->email ?? ''}}" class="text-muted small"><i class="fas fa-envelope text-primary me-2"></i>{{ $settings->email ?? ''}}</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-flex justify-content-end">
                        <div class="d-flex border-end border-primary pe-3">
                            @if(!empty($settings->facebook))
                                <a class="btn p-0 text-primary me-3" href="{{ $settings->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(!empty($settings->instagram))
                                <a class="btn p-0 text-primary me-3"href="{{ $settings->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

   @php use Illuminate\Support\Str; @endphp

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <!-- Brand -->
                <a href="{{route('client.home')}}" class="navbar-brand p-0">
                    <h1 class="text-primary mb-0"><i class="fab fa-slack me-2"></i>House Services</h1>
                    <!-- <img src="img/logo.png" alt="Logo"> -->
                </a>

                <!-- Toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>

                <!-- Collapsible Menu -->
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-0 mx-lg-auto">
                        <a href="{{ route('client.home') }}" class="nav-item nav-link {{ Request::routeIs('client.home') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('client.about') }}" class="nav-item nav-link {{ Request::routeIs('client.about') ? 'active' : '' }}">About Us</a>
                        <a href="{{ route('client.services') }}" class="nav-item nav-link {{ Request::routeIs('client.services') ? 'active' : '' }}">Services</a>
                        <a href="{{ route('client.contact') }}" class="nav-item nav-link {{ Request::routeIs('client.contact') ? 'active' : '' }}">Contact Us</a>
                    </div>
                </div>

                <!-- Mobile Bottom Navigation (fixed at bottom on small screens) -->
                <div class="d-block d-xl-none fixed-bottom bg-white shadow-sm border-top mt-5">
                    <div class="container">
                        <div class="d-flex justify-content-around py-2">
                            <!-- Home -->
                            <a href="{{ route('client.home') }}" class="text-center text-decoration-none">
                                <div class="text-dark">
                                    <i class="fas fa-home fs-5 {{ Request::routeIs('client.home') ? 'text-primary' : '' }}"></i>
                                </div>
                                <div class="small text-muted">Home</div>
                            </a>
                            
                            <!-- Categories -->
                            <a href="{{route('client.services')}}" class="text-center text-decoration-none" data-bs-toggle="offcanvas" data-bs-target="#categoriesOffcanvas">
                                <div class="text-dark">
                                    <i class="fas fa-list fs-5 {{ Request::routeIs('client.services') ? 'text-primary' : '' }}"></i>
                                </div>
                                <div class="small text-muted">Categories</div>
                            </a>
                            
                            <!-- Cart -->
                            <a href="{{ route('client.checkout') }}" class="text-center text-decoration-none position-relative">
                                <div class="text-dark">
                                    <i class="fas fa-shopping-cart fs-5 {{ Request::routeIs('client.checkout') ? 'text-primary' : '' }}"></i>
                                </div>
                                <div class="small text-muted">Cart</div>
                            </a>

                            <!-- Profile -->
                            <a href="{{route('client.profile')}}" class="text-center text-decoration-none">
                                <div class="text-dark">
                                    <i class="fas fa-user fs-5 {{ Request::routeIs('client.profile') ? 'text-primary' : '' }}"></i>
                                </div>
                                <div class="small text-muted">Profile</div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Categories Offcanvas (for mobile) -->
                <div class="offcanvas offcanvas-start" tabindex="-1" id="categoriesOffcanvas">
                    <div class="offcanvas-header border-bottom">
                        <h5 class="offcanvas-title">Categories</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <!-- Your categories list here -->
                        <div class="list-group list-group-flush">
                            @foreach($categories as $category)
                                <a href="{{ route('client.service.detail', $category->slug) }}" class="list-group-item list-group-item-action">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Desktop Right Side -->
                <div class="d-none d-xl-flex align-items-center flex-shrink-0 ps-4">
                    <div class="me-3 cart-count position-relative">
                        <a href="{{ route('client.checkout') }}" class="btn btn-outline-primary btn-lg-square rounded-circle">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                        <span class="position-absolute top-0 start-50 fs-6 fw-bolder translate-middle badge rounded-pill bg-danger total-item">
                            0
                        </span>
                    </div>
                    <!-- Phone Icon Button -->
                    <div class="position-relative me-3 wow tada" data-wow-delay=".9s">
                        <a href="tel:{{$settings->contact_on ?? ''}}" class="btn btn-light btn-lg-square rounded-circle">
                            <i class="fa fa-phone-alt fa-lg"></i>
                        </a>
                        <span class="position-absolute top-0 start-100 translate-middle p-1">
                            <i class="fa fa-comment-dots text-primary"></i>
                        </span>
                    </div>

                    <!-- Desktop Auth Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownLogin" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (auth()->check())
                                <!-- Avatar -->
                                <div class="avatar-wrapper">
                                    @if (!empty(auth()->user()->image)) 
                                        <img src="{{ asset('storage/user/' . auth()->user()->image) }}" alt="Avatar" class="avatar-img bg-white">
                                    @else
                                        <div class="avatar-fallback">
                                            {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <!-- Name -->
                                <div class="d-flex flex-column ms-2">
                                    <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span>
                                </div>
                            @else
                                <div class="d-flex flex-column ms-2">
                                    <span class="small text-muted">Account</span>
                                    <span class="fw-semibold text-dark">Login / Register</span>
                                </div>
                            @endif
                        </a>

                        <!-- Dropdown Menu -->
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="dropdownLogin">
                            @if (auth()->check())
                                <li><a class="dropdown-item" href="{{ route('client.profile') }}"><i class="fas fa-user-circle me-2"></i>My Account</a></li>
                                <li>
                                    <form id="logout-form" action="{{ route('client.logout.user') }}" method="POST">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('client.login') }}"><i class="fas fa-user-circle me-2"></i>Login / SignUp</a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    @yield('content')

    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-xl-8">
                    <div class="mb-5">
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-5 col-xl-5">
                                <div class="footer-item">
                                    <a href="index.html" class="p-0">
                                        <h3 class="text-white"><i class="fab fa-slack me-3"></i>House Services</h3>
                                    </a>
                                    <p class="text-white mb-4">
                                        Reliable home services including cleaning, repairs, maintenance, and more delivered by skilled professionals at your convenience.
                                    </p>

                                    @if(!empty($settings))
                                    <div class="footer-btn d-flex">
                                        @if(!empty($settings->facebook))
                                            <a class="btn btn-md-square rounded-circle me-3" href="{{ $settings->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
										@endif
                                        @if(!empty($settings->instagram))
                                            <a class="btn btn-md-square rounded-circle me-3" target="_blank" href="{{ $settings->instagram ?? '' }}"><i class="fab fa-instagram"></i></a>
										@endif
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                @if(!empty($categories))
                                <div class="footer-item">
                                    <h4 class="text-white mb-4">Useful Links</h4>
                                    <a href="{{route('client.about')}}"><i class="fas fa-angle-right me-2"></i>About Us</a>
                                    <a href="{{route('client.contact')}}"><i class="fas fa-angle-right me-2"></i>Contact Us</a>
                                    <a href="{{route('client.services')}}"><i class="fas fa-angle-right me-2"></i>Services</a>
                                </div>
                                @endif
                            </div>
                            <div class="col-md-6 col-lg-4 col-xl-4">
                                @if(!empty($categories))
                                <div class="footer-item">
                                    <h4 class="text-white mb-4">Our service</h4>
                                    @foreach ($categories as $category)
                                    <a href="{{route('client.service.detail',['slug' => $category-> slug])}}"><i class="fas fa-angle-right me-2"></i>{{$category->name}}</a>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4">
                   <div class="footer-item">
                        <h4 class="text-white mb-4">Contact Us</h4>
                        <p class="text-white mb-3">
                            Need expert home services? From repairs to installations, our professional team is ready to assist you. Call us directly at <a href="tel:{{$settings->contact_no ?? ''}}">{{$settings->contact_no ?? ''}}</a> for quick and reliable support at your doorstep.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid copyright py-4 mb-5 mb-md-5 mb-xl-0">
        <div class="container">
            <div class="row g-4 align-items-center">
                <span class="text-body text-center">© Copyright {{$settings->created_at->year}} QuickHome Services Pvt. Ltd. All rights reserved. Making home services easy and reliable. | Made with <i class="far fa-heart"></i> by<a href="https://cmwebsolution.com/" target="_blank"> CM Websolution</a></span>
            </div>
        </div>
    </div>
    <!-- Footer End -->
    
    {{-- adderss model --}}
    <div class="modal fade loadModal" role="dialog" id="loadModal" data-keyboard="true" aria-labelledby="loadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="loadModalLabel"></h4>
                    <input type="hidden" id="modal_type">
                    <button type="button" class="close text-dander border-0 bg-white" data-bs-dismiss="modal">
                        <span aria-hidden="true" class="fs-4">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal -->
    <div class="cart-icon cart-count top-20 {{ Request::routeIs('client.checkout') ? 'd-none' : '' }}">
        <button type="button" class="btn btn-outline-primary btn-lg-square rounded-circle" data-bs-toggle="modal" data-bs-target="#cartModal">
            <i class="fas fa-shopping-cart"></i>
        </button>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger total-item">
            0
        </span>
    </div>

    {{-- cart model --}}
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Your Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body" id="cart">
                    <!-- Cart items will be dynamically loaded here -->
                </div>
                
                <div class="modal-footer d-block border-top">
                    <p class="text-center mb-2 text-muted">Ready to checkout?</p>
                    <a href="{{ route('client.checkout') }}" class="btn btn-primary w-100 rounded-pill px-3 py-2">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

    
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('client/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset('client/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('client/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('client/lib/counterup/counterup.min.js')}}"></script>
    <script src="{{asset('client/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    

    <!-- Template Javascript -->
    <script src="{{asset('client/js/main.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        var carts = @json($carts);
        function showSweetAlert(type, message) {
            if (message) {
                Swal.fire({
                    text: message,
                    icon: type,
                });
            }
        }

        $(document).ready(function() {
            shoeCartModel(carts)
            if("{{Session::has('success')}}"){
                let type = "success";
                let message = "{{Session::get('success')}}";
                showSweetAlert(type, message);
            } else if("{{Session::has('error')}}") {
                let type = "error";
                let message = "{{Session::get('error')}}";
                showSweetAlert(type, message);
            }else {
                let type = "info";
                let message = "{{Session::get('info')}}";
                showSweetAlert(type, message);
            }

            $('[aria-hidden="false"] .cart-icon').show();
        })

        function shoeCartModel(carts) {
            const $tbody = $('#cart');
            $tbody.empty();
            $('.total-item').text(carts.length)

            carts.forEach((service, index) => {
                const defaultImg = service.image && service.image !== 'null' && service.image !== 'undefined' ? `/storage/service/${service.image}`  : '/client/img/default.webp';
                const row = `
                    <tr data-id="${service.id}" class="d-flex justify-content-between">
                        <td>
                            <div class="d-flex align-items-start py-1">
                                <img src="${defaultImg}" class="rounded-2 me-3" width="60" height="60" style="object-fit: cover;" alt="${service.name}">
                                <div>
                                    <h6 class="mb-1">${service.name}</h6>
                                </div>
                            </div>
                        </td>
                        <td class="text-end py-1">$${parseFloat(service.price).toFixed(2)}</td>
                    </tr>
                `;
                $tbody.append(row);
            });
        }
    </script>
    @yield('script')
</body>
</html>