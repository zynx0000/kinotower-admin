<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends ApiController
{
    public function signup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(6)->max(65536)],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
        ]);

        $user = User::create($data);
        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'id' => $user->id,
            'fio' => $user->fio,
        ], 201);
    }

    public function signin(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ]);
    }

    public function signout(Request $request): JsonResponse
    {
        if ($plainTextToken = $request->bearerToken()) {
            PersonalAccessToken::findToken($plainTextToken)?->delete();
        } else {
            $request->user()->currentAccessToken()?->delete();
        }

        Auth::forgetGuards();

        return response()->json(['status' => 'success']);
    }
}
