<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
/*     public function register(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|unique:users,phone',
            'role'  => 'required|in:owner,tenant',
            'password' => 'nullable|min:6' // اجعلها مطلوبة إذا لن تستخدم OTP
        ]);

        $user = User::create([
            'phone' => $data['phone'],
            'role'  => $data['role'],
            'password' => isset($data['password']) ? bcrypt($data['password']) : null,
        ]);

        $token = auth('api')->login($user);

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => 'required',
            'password' => 'required'
        ]);

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'user' => auth('api')->user(),
            'token' => $token
        ]);
    }

    public function logout()
    {
        auth('api')->logout();
        return response()->json(['message' => 'Logged out']);
    }

    // اختيارية: طلب OTP
    public function requestOtp(Request $request)
    {
        $data = $request->validate(['phone' => 'required']);
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        PhoneOtp::create([
            'phone' => $data['phone'],
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
        ]);

        // أرسل الـ SMS عبر مزود خدمة (Twilio/Nexmo...) هنا
        return response()->json(['message' => 'OTP sent']);
    }

    // اختيارية: تحقق OTP وتوليد توكن
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required',
            'code'  => 'required'
        ]);

        $otp = PhoneOtp::where('phone', $data['phone'])
            ->where('code', $data['code'])
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['message' => 'Invalid or expired code'], 422);
        }

        $user = User::firstOrCreate(
            ['phone' => $data['phone']],
            ['role' => 'tenant'] // افتراضيًا مستأجر؛ يمكن استبداله لاحقًا من التطبيق
        );

        $otp->update(['used' => true]);

        $token = auth('api')->login($user);
        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    } */
}
