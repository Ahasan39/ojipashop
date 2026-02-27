<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Tymon\JWTAuth\Exceptions\JWTException;

class SocialController extends Controller
{
    function __construct()
    {
        $this->middleware("auth.jwt", [
            "except" => [
                "googleRedirect",
                "googleCallback",
            ],
        ]);
    }

    public function googleRedirect(){
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback()
    {
        try {
            // Get Google user
            $googleUser = Socialite::driver('google')->stateless()->user();


            // Create or update user
            $user = Customer::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'slug' => Str::slug($googleUser->getName()),    
                    'phone' => '01700000000',                         
                    'status' => 'active',   
                    'image' => $googleUser->getAvatar() ?? 'public/uploads/default/user.png',
                    'password' => bcrypt('google-login3523'),       
                ]
            );

            // Prepare credentials to mimic normal login
            $credentials = [
                'phone' => $user->phone,
                'password' => 'google-login3523', 
            ];

            try {
                // Generate JWT token using your guard
                if (!($token = Auth::guard('customerapi')->attempt($credentials))) {
                    return response()->json([
                        'error' => 'Invalid Credentials',
                    ], 401);
                }
            } catch (JWTException $e) {
                return response()->json([
                    'error' => 'Could not create token',
                ], 500);
            }

           
            return response()->json([
                'token' => $token,
                'user' => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Google login failed',
                'message' => $e->getMessage(),
            ], 500);
        }
}
}
