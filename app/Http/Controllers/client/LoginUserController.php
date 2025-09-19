<?php

namespace App\Http\Controllers\client;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\client\LoginUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginUserController extends Controller
{
    public function index()
    {
        return view('client.client-auth.login');
    }

    public function loginUser(LoginUserRequest $request)
    {
        $user = User::query()->where('email', $request['email'])->first();

        if (! empty($user)) {
            if ($user->is_active != 1) {
                Auth::guard('web')->logout();

                return response()->json(['error' => true, 'message' => 'Your account is inactive.'], 409);
            }

            if (empty($user->email_verified_at)) {
                $token = CommonHelper::sendOtpEmail($user['email'], $user->name);

                return response()->json(['token' => $token, 'message' => 'Please verify your email. OTP sent to your email address.'], 200);
            }

            $request->authenticate();
            $request->session()->regenerate();

            return response()->json(['success' => true, 'message' => 'You are successfully logged in.'], 200);

        } else {
            return response()->json(['info' => true, 'message' => 'Account not found create new account'], 200);
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('client.home')->with('success', 'User logout successfully');
    }
}
