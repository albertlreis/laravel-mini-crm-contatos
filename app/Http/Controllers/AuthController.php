<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json(['message' => 'User registered'], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $clientId     = config('passport.password_client_id');
        $clientSecret = config('passport.password_client_secret');

        // 🔥 Envio para oauth/token
        $response = Http::asForm()->post(url('/oauth/token'), [
            'grant_type'    => 'password',
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'username'      => $validated['email'],
            'password'      => $validated['password'],
            'scope'         => '',
        ]);

        if ($response->failed()) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return $response->json();
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->token();

        if ($token && $token->id) {
            $token->revoke();
        }

        return response()->json(['message' => 'Logged out']);
    }
}
