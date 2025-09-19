@php
    use App\Models\UserAddress;
    $actionUrl = route('client.userAddress.save');
@endphp
<div class="p-3">
    <form id="addressForm" onsubmit="return false;" method="POST">
        @csrf
        @if(!empty($address))
            @php $actionUrl = route('client.userAddress.update', [$address->id]); @endphp
            @method('PUT')
        @endif
        <input type="hidden" name="id" value="">
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <label for="name" class="form-label">Full Name*</label>
                <input type="text" class="form-control" id="name" name="name" value="{{$address->name ?? ''}}">
            </div>
            <div class="text-danger mt-0" id="error-name"></div>
        </div>
        
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="email" class="form-label">Email*</label>
                <input type="email" class="form-control" id="email" name="email" value="{{$address->email ?? ''}}">
                <div class="text-danger mt-0" id="error-email"></div>
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone*</label>
                <input type="tel" class="form-control" id="phone" name="phone" value="{{$address->phone ?? ''}}">
                <div class="text-danger mt-0" id="error-phone"></div>
            </div>
        </div>
    
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <label for="address" class="form-label">Address*</label>
                <input type="text" class="form-control" id="address" name="address" value="{{$address->address ?? ''}}">
                <div class="text-danger mt-0" id="error-address"></div>
            </div>
        </div>
        
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" value="{{$address->city ?? ''}}">
                <div class="text-danger mt-0" id="error-city"></div>
            </div>
            <div class="col-md-6">
                <label for="state" class="form-label">State/Province</label>
                <input type="text" class="form-control" id="state" name="state" value="{{$address->state ?? ''}}">
                <div class="text-danger mt-0" id="error-state"></div>
            </div>
        </div>
        
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="pincode" class="form-label">Postal/Zip Code</label>
                <input type="text" class="form-control" id="pincode" name="pincode" value="{{$address->pincode ?? ''}}">
                <div class="text-danger mt-0" id="error-pincode"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Address Type</label>
                <div class="d-flex gap-3">
                    @foreach (UserAddress::TYPES as $key => $type)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="{{$type}}" value="{{$type}}"  @if (!empty($address) && $address->type === $type) checked @endif>
                            <label class="form-check-label" for="{{$type}}">{{$key}}</label>
                        </div>
                    @endforeach
                </div>
                <div class="text-danger mt-0" id="error-type"></div>
            </div>
        </div>
        
        <div class="d-flex justify-content-start gap-2 mt-4">
            <a type="button" class="btn btn-danger rounded-pill py-2 px-3" data-bs-dismiss="modal">Back</a>
            <input type="button" id="" class="btn btn-primary rounded-pill py-2 px-4 address-submitBtn" data-url="{{ $actionUrl }}" value="Save"/>
        </div>
    </form>
</div>