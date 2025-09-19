<?php

namespace App\Http\Controllers\client;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ProfileRequest;
use App\Models\Booking;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('web')->user();
        $addresses = UserAddress::query()->where('user_id', Auth::guard('web')->user()->id)->get();
        $bookingHistorys = Booking::query()
            ->select('id', 'booking_no', 'sub_total', 'discount', 'total', 'status', 'created_at')
            ->where('user_id', $user['id'])
            ->with(['bookingservices.service:name,id,image'])
            ->withCount('bookingservices')
            ->latest()
            ->get();

        return view('client.client-auth.profile', [
            'user' => $user,
            'addresses' => $addresses,
            'bookingHistorys' => $bookingHistorys,
        ]);
    }

    public function updateProfile(ProfileRequest $request)
    {
        $inputs = $request->validated();
        $request->user('web')->fill($inputs);

        if ($request->user('web')->isDirty('email')) {
            $request->user('web')->email_verified_at = null;
        }

        $request->user('web')->save();

        return redirect()->route('client.profile')->with('success', 'Profile updated successfully');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user('web')->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('client.profile')->with('success', 'Password updated successfully');
    }

    public function updateProfileImage(Request $request)
    {
        $user = Auth::guard('web')->user();
        $inputs = $request->validate([
            'image' => ['nullable', File::types(['jpg', 'png', 'webp'])->max(1 * 200)],
        ]);
        if ($request->file('image')) {
            $inputs['image'] = CommonHelper::uploadFile($request->file('image'), 'user', $user->image);
        }
        $user->update($inputs);

        return response()->json(['success' => 'Image updated successfully', 'reload' => true], 200);
    }
}
