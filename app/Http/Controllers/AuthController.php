<?php

namespace App\Http\Controllers;

use App\Http\Resources\userResource;
use App\Models\User;
use Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class AuthController extends Controller
{

    public function signup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => "required|string|min:4|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6|max:255"
        ]);

        $user = User::create([
            "name" => $validated['name'],
            "email" => $validated['email'],
            "password" => Hash::make($validated['password'])
        ]);

        if (!$user):
            return response()->json([
                "type" => "error",
                "message" => "Failed to create user try again!",
            ]);
        endif;

        return response()->json([
            "type" => "success",
            'message' => 'User created successfully'
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required|min:6|max:255"
        ]);

        $user = User::where("email", $credentials["email"])->first();

        if (!$user || !Hash::check($credentials["password"], $user->password)):
            return response()->json([
                "type" => "error",
                "message" => "Invalid credentials"
            ]);
        endif;

        $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json([
            "type" => "success",
            "message" => "Login success",
            "user" => new userResource($user),
            "token" => $token,
        ]);
    }

}
