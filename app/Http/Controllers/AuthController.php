<?php

namespace App\Http\Controllers;
use App\Helpers\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'username' => 'required|string|alpha_num|unique:users,username',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|string',
            'position_id' => 'nullable|exists:positions,id',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error(
                'Validation error',
                422,
                $validator->errors()
            );
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'position_id' => $request->position_id,
        ]);

        return ResponseFormatter::success([
            'id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'role' => $user->role,
            'position_id' => $user->position_id,
        ], 'Register berhasil');
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error(
                'Validation error',
                422,
                $validator->errors()
            );
        }

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return ResponseFormatter::error('Username atau password salah', 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return ResponseFormatter::success([
           'user'=> $user,
            'token' => $token,
        ], 'Login berhasil');
    }


    
    /**
     * Logout user (hapus token saat ini)
     */
    public function logout(Request $request)
    {
      //  $request->user()->currentAccessToken()->delete();
         if ($request->user()?->currentAccessToken()) {
             $request->user()->currentAccessToken()->delete();
            }  
        return ResponseFormatter::success(null, 'Logout berhasil');
    }

    /**
     * Get authenticated user profile
     */
    public function me(Request $request)
    {
        return ResponseFormatter::success([
            'id' => $request->user()->id,
            'username' => $request->user()->username,
            'name' => $request->user()->name,
            'role' => $request->user()->role,
            'position_id' => $request->user()->position_id,
        ], 'User profile');
    }
}
