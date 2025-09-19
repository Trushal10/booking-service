<?php

namespace App\Http\Controllers\client;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\client\RegisterUserRequest;
use App\Http\Requests\Client\VerifyOtpRequest;
use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class RegisterUserController extends Controller
{
    public function save(RegisterUserRequest $request)
    {
        $inputs = $request->validated();

        $inputs['password'] = Hash::make($inputs['password']);
        $user = User::query()->create($inputs);
        if (! empty($user)) {
            $token = CommonHelper::sendOtpEmail($user['email'], $user->name);

            return response()->json(['token' => $token, 'message' => 'Please verify the otp. OTP sent to your email address'], 200);
        }

        return response()->json(['error' => 'User registration failed, try again'], 200);
    }

    public function verifyOtp(VerifyOtpRequest $request)
    {
        $validated = $request->validated();
        $passwordReset = PasswordReset::query()->where('token', $validated['token'])->first();
        $createdAt = Carbon::parse($passwordReset['updated_at']);
        $currentTime = carbon::now();
        if ($createdAt->diffInMinutes($currentTime) <= 5) {
            if (! empty($passwordReset) && $passwordReset->otp == $validated['otp']) {
                $customer = user::query()->where('email', $passwordReset['email'])->first();
                $customer->email_verified_at = now();
                $customer->save();
                PasswordReset::query()->where('email', $passwordReset['email'])->delete();

                return response()->json(['success' => true], 200);
            }

            return response()->json(['error' => true, 'message' => 'Invalid OTP. Please check the code and try again.'], 200);
        }

        return response()->json(['error' => true, 'message' => 'The token or OTP has expired. Please request a new OTP.'], 200);
    }
}
