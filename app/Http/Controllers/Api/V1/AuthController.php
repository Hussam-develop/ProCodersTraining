<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Traits\HandleResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    use HandleResponseTrait;

    public function login(LoginRequest $request)
    {

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return $this->sendError([], 'الايميل غير صحيح او غير موجود', 404);
        }

        if (!Hash::check($request->password, $user->password)) {
            return $this->sendError([], 'كلمة المرور غير صحيحة', 401);
        }

        $user = Auth::user();

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->sendResponse(['user' => $user, 'token' => $token], 'تم تسجيل الدخول بنجاح');
    }
    
}
