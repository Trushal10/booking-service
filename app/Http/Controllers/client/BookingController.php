<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Http\Requests\client\BookingRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Services\CartService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class BookingController extends Controller
{
    public function __construct(public CartService $cartService) {}

    public function save(BookingRequest $request)
    {
        $inputs = $request->all();

        try {
            DB::beginTransaction();

            $cart = collect(Session::get('cart', []));
            if (count($cart) <= 0) {
                return response()->json(['error' => true, 'message' => 'Add at least one Service.'], 400);
            }
            $serviceIds = $cart->pluck('id')->all();
            $services = Service::query()->whereIn('id', $serviceIds)->get();
            $nextBookingNumber = Booking::query()->select('id')->latest()->first();
            $nextBookingNumber = Carbon::now()->timezone('Asia/Kolkata')->format('dmYHis').($nextBookingNumber->id ?? 1);

            $bookingData = [
                'booking_no' => $nextBookingNumber,
                'user_address_id' => $inputs['address_id'],
                'date' => $inputs['date'],
                'slot' => $inputs['slot'],
                'user_id' => Auth::guard('web')->user()->id,
                'status' => Booking::PENDING,
                'discount' => 0,
            ];
            $subTotal = 0;
            $total = 0;
            $bookingservice = [];

            foreach ($services as $key => $service) {
                $subTotal += ($cart[$service['id']]['quantity'] * $service['price']);
                $bookingservice[$key] = [
                    'service_id' => $service['id'],
                    'quantity' => $cart[$service['id']]['quantity'],
                    'price' => $service['price'],
                ];
            }
            $total += $subTotal;
            $bookingData['sub_total'] = $subTotal;
            $bookingData['total'] = $total;
            $booking = Booking::query()->create($bookingData);
            $booking->bookingservices()->createMany($bookingservice);
            Session::forget('cart');
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Booking Created Successfully', 'redirectUrl' => route('client.profile', '#orders')], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Sale Order Exception: '.$e->getMessage());

            return response()->json(['error' => true, 'message' => 'Something wrong. Refresh and try again'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
