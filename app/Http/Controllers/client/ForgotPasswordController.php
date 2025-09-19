<?php

namespace App\Http\Controllers\client;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ResetPasswordRequest;
use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        return view('client.client-auth.forgotpassword');
    }

    public function forgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:50'],
        ]);

        $userExist = User::query()->where('email', $validated['email'])->first();
        if (! empty($userExist)) {

            $token = CommonHelper::sendOtpEmail($validated['email'], $userExist->name);

            return Redirect()->route('client.reset-password-form', ['token' => $token])->with('info', 'We have sent the OTP to your registered email address. Please check your inbox.');
        } else {
            return Redirect()->route('client.login', ['form' => 'register'])->with('error', 'Account not found. Please create a new account to proceed.');
        }
    }

    public function resetPasswordForm(Request $request)
    {
        return view('client.client-auth.resetPassword', [
            'token' => $request->token,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $validated = $request->validated();
        $passwordReset = PasswordReset::query()->where('token', $validated['token'])->first();
        $createdAt = Carbon::parse($passwordReset['updated_at']);
        $currentTime = Carbon::now();
        if ($createdAt->diffInMinutes($currentTime) <= 5) {
            if (! empty($passwordReset) && $passwordReset->otp == $validated['otp']) {
                $user = User::query()->where('email', $passwordReset['email'])->first();
                $user->password = Hash::make($validated['password']);
                $user->save();
                PasswordReset::query()->where('email', $passwordReset['email'])->delete();

                return redirect()->route('client.login')->with('success', 'Password Reset successfully');
            }

            return back()->with('error', 'Invalid OTP. Please check the code and try again.');
        }

        return back()->with('error', 'The token or OTP has expired. Please request a new OTP.');
    }
}
