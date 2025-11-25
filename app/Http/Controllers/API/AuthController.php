<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\CustomerSignupRequest;
use App\Http\Requests\CustomerLoginRequest;


class AuthController extends Controller
{

    public function signup(CustomerSignupRequest $request)
    {
        logger('START');

        $validated = $request->validated();

        $customer = Customer::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // send verification email immediately
        $customer->sendEmailVerificationNotification();

        $token = $customer->createToken('CustomerApp')->accessToken;

        return response()->json([
            'customer' => $customer,
            'token'    => $token,
        ], 201);
        logger('END');
    }

    public function login(CustomerLoginRequest $request)
    {
        $validated = $request->validated();

        $customer = Customer::where('email', $validated['email'])->first();

        if (!$customer || !Hash::check($validated['password'], $customer->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $customer->createToken('CustomerApp')->accessToken;

        return response()->json([
            'customer' => $customer,
            'token'    => $token,
        ], 200);
    }


    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
