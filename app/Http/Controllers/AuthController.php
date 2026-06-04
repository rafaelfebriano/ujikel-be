<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // login
    public function login(Request $request)
    {

        try {

            // validasssi
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ], [
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'password.required' => 'Password wajib diisi',
            ]);

            //input
            $credentials = $request->only('email', 'password');

            //login jwt
            if (! $token = auth('api')->attempt($credentials)) {

                return response()->json([

                    'success' => false,
                    'message' => 'Email atau password salah',
                    'data' => null,

                ], 401);

            }

            //ambil data user
            $user = auth('api')->user();

            //response brehasil
            return response()->json([

                'success' => true,
                'message' => 'Login berhasil',

                'data' => [

                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                    ],

                    'token' => $token,
                    'token_type' => 'bearer',

                ],

            ], 200);

        } catch (ValidationException $e) {

            // validasi error
            return response()->json([

                'success' => false,
                'message' => 'Validasi Error',
                'data' => $e->errors(),

            ], 422);

        } catch (\Exception $e) {
            return response()->json([

                'success' => false,
                'message' => 'Server Error',
                'data' => $e->getMessage(),

            ], 500);

        }

    }

    // logout
    public function logout()
    {

        try {

            auth('api')->logout();

            return response()->json([

                'success' => true,
                'message' => 'Logout berhasil',
                'data' => null,

            ], 200);

        } catch (\Exception $e) {

            return response()->json([

                'success' => false,
                'message' => 'Logout gagal',
                'data' => $e->getMessage(),

            ], 500);

        }

    }
}
