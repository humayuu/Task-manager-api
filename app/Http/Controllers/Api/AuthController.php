<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserLoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * For user Login
     */
    public function userLogin(UserLoginRequest $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = User::where('email', $request->email)->first();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'User Login Successfully',
                'token_type' => 'bearer',
                'token' => $token,
                'user' => new UserResource($user),
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Wrong email or password',
            ], 401);
        }
    }

    /**
     * For User Logout
     */
    public function userLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => true,
            'message' => 'User Logout Successfully',
        ], 204);
    }
}