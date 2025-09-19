@extends('layouts.client')

@section('title')My Account | Manage Your Home Service Bookings @endsection

@section('description')View and manage your bookings, profile details, and service history. Take control of your home care services in one place. @endsection

@section('style')
<style>
    .image {
        position: relative;
        display: inline-block;
    }

    #editButton {
        position: absolute;
        bottom: 40%;
        right: 35%;
        background-color: #015fc9;
        color: white;
        border: none;
        border-radius: 50%;
        padding: 5px 10px;
        cursor: pointer;
        display: none;
    }

    /* Show the button when hovering over .image */
    .image:hover #editButton {
        display: block;
    }
    .booking-img{
        width: 75px;
        height: 75px;
    }
</style>
@endsection

@section('content')
    @php
        use Illuminate\Support\Carbon;
    @endphp
    <!-- My Account Section Start -->
    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-4">
                        <h1 class="display-6 mb-0">My Account</h1>
                    </div>
                </div>
                
                <!-- Sidebar Navigation -->
                <div class="col-lg-3">
                    <div class="account-sidebar">
                        <div class="text-center mb-4">
                            <div class="image">
                                <img id="imageEdit" src="{{!empty($user->image) ? asset('storage/user/'.$user->image) : asset('client/img/default.webp') }}" class="profile-pic rounded-circle mb-3" alt="{{$user->name ?? 'profile img'}}">
                                <button id="editButton">
                                    <svg fill="#fff" width="15" height="15" xmlns="http://www.w3.org/2000/svg" id="Outline" viewBox="0 0 24 24" width="24" height="24">
                                        <path d="M22.853,1.148a3.626,3.626,0,0,0-5.124,0L1.465,17.412A4.968,4.968,0,0,0,0,20.947V23a1,1,0,0,0,1,1H3.053a4.966,4.966,0,0,0,3.535-1.464L22.853,6.271A3.626,3.626,0,0,0,22.853,1.148ZM5.174,21.122A3.022,3.022,0,0,1,3.053,22H2V20.947a2.98,2.98,0,0,1,.879-2.121L15.222,6.483l2.3,2.3ZM21.438,4.857,18.932,7.364l-2.3-2.295,2.507-2.507a1.623,1.623,0,1,1,2.295,2.3Z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('image')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <input type="file" id="imageInput" name="image" style="display: none;">
                            <h5 class="mb-1">{{$user->name}}</h5>
                            <h6>+91 {{$user->phone}}</h6>
                        </div>
                        
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link rounded-pill active" href="#profile" data-bs-toggle="tab">
                                    <i class="fas fa-user me-2"></i> Profile Settings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link rounded-pill" href="#orders" data-bs-toggle="tab">
                                    <i class="fas fa-credit-card me-2"></i> Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link rounded-pill" href="#address" data-bs-toggle="tab">
                                    <i class="fas fa-user me-2"></i> My Address
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link rounded-pill" href="#changepassword" data-bs-toggle="tab">
                                    <i class="fas fa-key me-2"></i> Change Password
                                </a>
                            </li>
                            <li class="nav-item mt-3">
                                <form action="{{route('client.logout.user')}}" method="post">
                                    @csrf
                                    <button type="submit" class="nav-link text-danger border-0 rounded-pill w-100"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                                    @method('delete')
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="col-lg-9">
                    <div class="tab-content">
                        
                        <!-- Profile Settings Tab -->
                        <div class="tab-pane fade show active" id="profile">
                            <div class="card account-card p-3">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0">Profile Information</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{route('client.profile.update')}}" method="POST">
                                        @csrf
                                        @method('put')
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-6">
                                                <label class="form-label">Name</label>
                                                <input type="text" class="form-control" name="name" value="{{old('name') ?? $user->name}}" placeholder="name*">
                                                 @error ('name')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" value="{{old('email') ?? $user->email}}" placeholder="email*">
                                                 @error ('email')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" name="phone" value="{{old('phone') ?? $user->phone}}" placeholder="phone*">
                                                 @error ('phone')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">City</label>
                                                <input type="text" class="form-control" name="city" value="{{old('city') ?? $user->city}}" placeholder="city*">
                                                @error ('city')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Address</label>
                                                <textarea type="text" class="form-control" name="address" placeholder="address*">{{old('address') ?? $user->address}}</textarea>
                                                @error ('address')
                                                    <div class="text-danger">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary rounded-pill w-100">Update Profile</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Change passwordTab -->
                        <div class="tab-pane fade show" id="changepassword">
                            <div class="card account-card mt-4 p-3">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0">Change Password</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{route('client.profile.password')}}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label class="form-label">Current Password</label>
                                            <input type="password" class="form-control" name="current_password" placeholder="current password*">
                                            @error ('current_password')
                                                <div class="text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">New Password</label>
                                            <input type="password" class="form-control" name="password" placeholder="new password*">
                                             @error ('password')
                                                <div class="text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label">Confirm New Password</label>
                                            <input type="password" class="form-control" name="password_confirmation" placeholder="confirm password*">
                                             @error ('password_confirmation')
                                                <div class="text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary rounded-pill w-100">Update Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- orders Tab -->
                        <div class="tab-pane fade" id="orders">
                            @if(!empty('bookingHistorys')) 
                                <div class="card account-card">
                                    <div class="card-header bg-white border-0">
                                        <h5 class="mb-0">Bookings History</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Booking No</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Total</th>
                                                        <th>Services</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($bookingHistorys as $booking)
                                                    <tr data-bs-toggle="collapse" data-bs-target="#booking-{{$booking->booking_no}}" aria-expanded="false" aria-controls="booking-{{$booking->booking_no}}">
                                                        <td>{{$booking->booking_no}}</td>
                                                        <td>{{Carbon::parse($booking->created_at)->format('d-m-Y')}}</td>
                                                        <td>
                                                            <span class="badge bg-{{ 
                                                                    $booking->status == 'completed' ? 'success' : 
                                                                    ($booking->status == 'cancelled' ? 'danger' : 
                                                                    ($booking->status == 'confirmed' ? 'primary' : 
                                                                    ($booking->status == 'pending' ? 'warning' : 'secondary'))) 
                                                                }}">
                                                                {{ ucfirst($booking->status) }}
                                                            </span>
                                                        </td>
                                                        <td>₹{{$booking->total}}</td>
                                                        <td>{{$booking->bookingservices_count}}</td>
                                                    </tr>
                                                    <tr class="collapse" id="booking-{{$booking->booking_no}}">
                                                        <td colspan="5">
                                                            <div class="p-3 bg-light">
                                                                <h6 class="fw-bold mb-3">Services Booked</h6>
                                                                
                                                                @foreach ($booking->bookingservices as $service)
                                                                <div class="d-flex mb-3 border-bottom pb-3">
                                                                    <div class="me-3">
                                                                       <img class="booking-img" src="{{!empty($service['service']['image']) ? asset('storage/service/'.$service['service']['image']) : asset('client/img/default.webp') }}" alt="">
                                                                    </div>
                                                                    <div>
                                                                        <h6 class="fw-bold">{{$service->service->name}}</h6>
                                                                        <div>Price: ₹{{$service->price}}</div>
                                                                        @if($service->duration)
                                                                            <div>Duration: {{$service->duration}} mins</div>
                                                                        @endif
                                                                        @if($service->notes)
                                                                            <div class="mt-2">
                                                                                <small class="text-muted">Notes: {{$service->notes}}</small>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                @endforeach
                                                                
                                                                <div class="row mt-3">
                                                                    <div class="col-md-6 offset-md-6">
                                                                        <div class="d-flex justify-content-between">
                                                                            <span>Subtotal:</span>
                                                                            <span>₹{{$booking->sub_total}}</span>
                                                                        </div>
                                                                        @if($booking->discount > 0)
                                                                        <div class="d-flex justify-content-between">
                                                                            <span>Discount:</span>
                                                                            <span>-₹{{$booking->discount}}</span>
                                                                        </div>
                                                                        @endif
                                                                        <div class="d-flex justify-content-between fw-bold mt-2 pt-2 border-top">
                                                                            <span>Total:</span>
                                                                            <span>₹{{$booking->total}}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- address Tab -->
                        <div class="tab-pane fade" id="address">
                            <button type="button" class="btn btn-primary rounded-pill py-2 px-4" data-bs-toggle="modal" data-bs-target=".loadModal" data-action="Add New Address" data-url="{{ route('client.userAddress.create', ['modal' => 'yes']) }}">
                                <i class="fa fa-plus"></i> Add New Address
                            </button>
                            
                            <div class="row g-4 pt-2" id="addressList">
                                @foreach ($addresses as $address)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $address['name'] }}</h5>
                                            <div class="card-text">
                                                <p class="mb-1">{{ $address['address'] }}</p>
                                                <p class="mb-1">{{ $address['city'] }}, {{ $address['state'] }} {{ $address['pincode'] }}</p>
                                                <p class="mb-1"><i class="bi bi-envelope"></i> {{ $address['email'] }}</p>
                                                <p class="mb-3"><i class="bi bi-telephone"></i> {{ $address['phone'] }}</p>
                                                
                                                @php
                                                    $typeBadgeClass = [
                                                        'home' => 'bg-primary',
                                                        'office' => 'bg-success',
                                                    ][$address['type']] ?? 'bg-info';
                                                @endphp
                                                <span class="badge {{ $typeBadgeClass }} mb-3">{{ ucfirst($address['type']) }}</span>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-transparent border-top-0">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button class="btn btn-sm btn-outline-primary btn-edit-address rounded-pill" 
                                                        data-action="Edit Address"
                                                        data-url="{{ route('client.userAddress.edit', ['address' => $address->id, 'modal' => 'yes']) }}"
                                                        data-bs-toggle="modal" data-bs-target=".loadModal">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger btn-delete-address rounded-pill" 
                                                        data-id="{{ $address['id'] }}">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- My Account Section End -->
@endsection

@section('script')
<script type="text/javascript" src="{{asset('client/js/login.js')}}"></script>
<script>
    $(document).ready(function() {
         $("#editButton").on("click", function () {
        $("#imageInput").click();
    });

    $("#imageInput").on("change", function () {
        const file = this.files[0];

        if (file) {
            const formData = new FormData();
            formData.append("image", file);
            formData.append("_method", "put");

            $.ajax({
                url: "{{route('client.profileImage.update')}}",
                type: "post",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                success: async function (xhr, status) {
                    console.log(xhr);
                    console.log(status);
                    if (xhr.reload) {
                        await showSweetAlert("success", xhr.success);
                        location.reload();
                    }
                },
                error: function (xhr, status, error) {
                    if (xhr.status == 422) {
                        showSweetAlert("error", xhr.responseJSON.errors.image);
                    }
                },
            });
        }
    });

    const hash = window.location.hash;
    if (hash) {
        const tabLink = $(`a[href="${hash}"]`);
        if (tabLink.length) {
            tabLink.tab('show');
        }
    }
    history.replaceState(null, null, window.location.pathname + window.location.search);
    })
</script>
@endsection