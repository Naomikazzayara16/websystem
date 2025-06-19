<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthApi\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthenticatedController extends Controller
{
    public function Store(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        $token = Auth::guard('api')->attempt($credentials);

        if (!$token) {
            return ResponseController::makeResponse(null, 401, 'Invalid Credentials');
        }

        $response = [
            'access_token' => $token,
        ];

        return ResponseController::makeResponse($response, 200, 'Login Successfully');
    }

    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return ResponseController::makeResponse(null, 200, 'Logout Successfully');
            
        } catch (\Exception $e) {
            return ResponseController::makeResponse(null, 500, 'Failed to logout');
        }
    }
}
