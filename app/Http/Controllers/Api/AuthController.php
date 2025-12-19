<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // API/singup
    public function singup(request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:50'],
            'email'=> ['required','max:50','email' ,'unique:users,email'],
            'password'=> ['required','confirmed',password::min(8)],
            ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'email_verified_at' =>now(),
            'password' =>Hash::make($data['password']),
        ]);
        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'message'=> 'Account created successfully',
            'user' => $user,
            'token' => $token,
        ], 201);
    }
        // API/signin
        public function signin(request $request){
            $data = $request->validate([
                'email'=> ['required','email'],
                'password'=> ['required','string'],
                ]);
                $user = User::where('email', $data['email'])->first();
                if (!$user || !Hash::check($data['password'], $user->password)){
                    return response()->json([
                        'message'=> 'Invalid credentials',
                    ], 422);
                
                }

                // Check if user is already signed in
                if ($user->tokens()->exists()) {
                    return response()->json([
                        'message' => 'User is already signed in. Please logout first.',
                    ], 403);
                }

                $token = $user->createToken('api')->plainTextToken;
                return response()->json([
                    'message'=> 'Signed in successfully',
                    'user' => $user,
                    'token' => $token,
                ]);
        }
        // API/logout
        public function logout(request $request)
        {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message'=> 'Logged out successfully',
            ]);
        }

    
    }
    


