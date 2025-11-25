<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, $id, $hash)
    {
        $user = Customer::findOrFail($id);

        if (! hash_equals((string)$hash, sha1($user->email))) {
            return response()->json(['message' => 'Invalid or expired link'], 403);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Already verified']);
        }

        Log::info('VERIFY ATTEMPT', [
            'expected_hash' => sha1($user->email),
            'given_hash' => $hash,
        ]);


        $user->markEmailAsVerified();
        event(new Verified($user));

        return response()->json(['message' => 'Email verified!']);
    }


    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['message' => 'Already verified']);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Verification email sent!']);
    }
}
