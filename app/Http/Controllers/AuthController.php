<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
         $data = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        $author = Author::query()
            ->where('email', $data['email'])
            ->firstOrFail();

        if (!Hash::check($data['password'], $author->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $author->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $token]);

    }

    public function register(StoreAuthorRequest $request)
    {
        $data = $request->validated();

        $author = Author::query()
            ->create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
            ]);

        $token = $author->createToken('api-token')->plainTextToken;

        return response()->json(['author' => $author, 'token' => $token], 201);
    }
}
