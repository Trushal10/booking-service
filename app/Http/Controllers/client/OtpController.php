<?php

namespace App\Http\Controllers\client;

use App\Helper\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function index(Request $request)
    {
        $token = $request->get('token');
        if (! empty($token)) {
            $data = PasswordReset::query()->where('token', $token)->first();
            $token = CommonHelper::sendOtpEmail($data['email'], 'User', $token);

            return response()->json(['success' => 'New OTP sent at your email address check Inbox'], 200);
        }

        return response()->json(['error' => 'Token not Found'], 404);
    }
}
