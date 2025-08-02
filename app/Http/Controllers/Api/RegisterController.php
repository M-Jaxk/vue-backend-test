<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['string', 'required', 'min:1', 'max:255'],
            'email' => ['email', 'required', 'unique:users,email'],
            'password' => ['string', 'required']
        ]);

        // dd($validatedData);
        $validatedData['password'] = Hash::make($request->string('password'));
        User::create($validatedData);
        return response()->json([
            'message' => 'User created successfully'
        ], 201);
    }
}
