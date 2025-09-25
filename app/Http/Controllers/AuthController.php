<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\models\User;
use Illuminate\Support\Facades\Auth;
use Filament\Events\Auth\Registered;

class AuthController extends Controller
{
     public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        $token = $user->createToken('auth_token')->plainTextToken;

        // Return token dan redirect URL
        return response()->json([
            'status' => 'success',
            'message' => 'Register success',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'redirect_url' =>'/page/login' // URL tujuan setelah register
        ], 201);
    }
     public function login(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ],
        [
            'email.requierd' => "email wajib diisi",
            'password.required' => 'password wajib diisi',
        ]
        );
        // jika validasi gagal
        if ($validator->fails()){
            return response()->json([
            'status' => 'error',
            'message' => 'validasi gagal',
            'errors' => $validator->errors()
            ],422);
        }
        
        if (!Auth::attempt($request->only('email','password'))){
            return response()->json([
                'status' => 'error',
                'message' => 'email atau password salah'
            ],401);
        }
        // get user yang ter authentifikasi
        $user = User::where('email', $request->email)->firstOrFail();
        // hapus token
        $user->tokens()->delete();
        // buat token baru
        $token = $user->createToken('auth_token')->plainTextToken;
        // response success
        return response()->json([
            'status' => 'success',
            'message' => 'login berhasil',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'redirect_to' => '/'
        ]);
    }

    protected function getRedirectUrl($user)
    {
        // Custom logic untuk menentukan redirect URL
        if ($user->hasRole('admin')) {
            return url('/admin/dashboard');
        } elseif ($user->hasRole('user')) {
            return url('/user/dashboard');
        }
        
        return url('/dashboard'); // default
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
